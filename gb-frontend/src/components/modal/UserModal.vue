<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { usePositions } from '@/composables/positions';
    import { useDivisions } from '@/composables/division';
    import { useRolesPermission } from '@/composables/rolespermission';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Button from 'primevue/button';
    import { Select } from 'primevue';
    import api from '@/axios/api';
    import Label from '../shareable/Label.vue';

    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);
    
    const { positions, fetchPositions } = usePositions();
    const { divisions, fetchDivisions } = useDivisions();
    const { roles, fetchRoles } = useRolesPermission();

    onMounted(async () => {
        await Promise.all([fetchPositions(), fetchDivisions(), fetchRoles()]);
        initializeForm();
    });

    const props = defineProps({
        user: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        name: '',
        email: '',
        password: '',
        position_id: null,
        division_id: null,
        roles: []
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'user',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.user?.id ? 'Edit' : 'Create';
    });

    const allowNullDivisionForAzureUser = computed(() => {
        return dialogMode.value === 'Edit' && !!props.user?.microsoft_id && !props.user?.division?.id;
    });

    const initializeForm = () => {
        if (props.user?.id) {
            form.value = {
                name: props.user.name || '',
                email: props.user.email || '',
                password: '',
                position_id: props.user.position?.id || null,
                division_id: props.user.division?.id || null,
                roles: props.user.roles || []
            };
        } else {
            resetForm();
        }
    };

    const validateForm = () => {
        const validations = [
            { condition: !form.value.name.trim(), message: 'User name is required.' },
            { condition: !form.value.email.trim(), message: 'Email is required.' },
            { condition: !form.value.email.includes('@'), message: 'Email must be valid.' },
            { condition: dialogMode.value === 'Create' && !form.value.password.trim(), message: 'Password is required for new users.' },
            { condition: form.value.password && form.value.password.length < 8, message: 'Password must be at least 8 characters.' },        ];

        for (const validation of validations) {
            if (validation.condition) {
                showToast('error', validation.message);
                return false;
            }
        }
        return true;
    };

    const saveUser = async () => {
        if (!validateForm()) return;

        isSubmitting.value = true;

        try {
            const payload = {
                name: form.value.name,
                email: form.value.email,
                position_id: form.value.position_id,
                division_id: form.value.division_id,
            };

            // Only include password if provided
            if (form.value.password) {
                payload.password = form.value.password;
            }

            // Only include roles if any are selected
            if (form.value.roles.length > 0) {
                payload.roles = form.value.roles;
            }

            if (dialogMode.value === 'Create') {
                await api.post('/v1/users', payload);
                showToast('success', 'User created successfully.');
            } else {
                await api.put(`/v1/users/${props.user.id}`, payload);
                showToast('success', 'User updated successfully.');
            }
            modal.refetch++;
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} user.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            name: '',
            email: '',
            password: '',
            position_id: null,
            division_id: null,
            roles: []
        };
    };
</script>

<template>
    <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '36rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="text-lg font-bold text-slate-900">
                {{ dialogMode === 'Create' ? 'Create New User' : 'Edit User' }}
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="user_name" text="Full Name" :required="true"/>
                <InputText v-model="form.name" id="user_name" type="text"
                    class="w-full" placeholder="e.g. John Doe" autofocus required/>
            </div>

            <div class="flex flex-col gap-2">
                <Label for="user_email" text="Email" :required="true"/>
                <InputText v-model="form.email" id="user_email" type="email"
                    class="w-full" placeholder="e.g. john@example.com" required/>
            </div>

            <div class="flex flex-col gap-2">
                <Label for="user_password" text="Password" :required="dialogMode === 'Create'"/>
                <InputText v-model="form.password" id="user_password" type="password"
                    class="w-full" placeholder="Min. 8 characters" :required="dialogMode === 'Create'"/>
            </div>

            <div class="flex flex-col gap-2">
                <Label for="user_position" text="Position"/>
                <Select v-model="form.position_id" id="user_position" :options="positions" 
                         optionLabel="name" optionValue="id" placeholder="Select Position" class="w-full" />
            </div>

            <div class="flex flex-col gap-2">
                <Label for="user_division" text="Division"/>
                <Select v-model="form.division_id" id="user_division" :options="divisions" 
                         optionLabel="code" optionValue="id" placeholder="Select Division" class="w-full" />
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between px-1">
                    <Label text="Assign Roles"/>
                    <span class="text-[11px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                        {{ form.roles.length }} selected
                    </span>
                </div>
                
                <div class="overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 p-1.5 shadow-inner max-h-40">
                    <div class="grid grid-cols-1 gap-1">
                        <label v-for="role in roles" :key="role.id"
                            class="group flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition-all hover:bg-slate-100">
                            <input v-model="form.roles" type="checkbox" :value="role.name"
                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500 transition-all cursor-pointer"/>
                            <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">
                                {{ role.name }}
                            </span>
                        </label>
                        <div v-if="!roles.length" class="p-8 text-center">
                            <p class="text-xs text-slate-400">No roles available to assign.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template #footer>
            <div class="flex justify-end gap-3">
                <Button label="Cancel" severity="secondary" outlined @click="modal.onClose"
                    class="p-button-sm px-6 py-2"/>
                <Button :label="dialogMode === 'Create' ? 'Create User' : 'Update User'"
                        :loading="isSubmitting" severity="primary" class="p-button-sm px-6 py-2"
                        @click="saveUser"
                />
            </div>
        </template>
    </Dialog>
</template>
