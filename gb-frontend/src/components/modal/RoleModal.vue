<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import Label from '../shareable/Label.vue';
    import { useRolesPermission } from '@/composables/rolespermission';
    const { permissions, fetchPermissions } = useRolesPermission();

    onMounted(() => {
        fetchPermissions();
        initializeForm();
    });

    const props = defineProps({
        role: {
            type: Object,
            default: () => ({})
        }
    });

    const modal = useModalStore();
    const showToast = useShowToast();

    // State
    const isSubmitting = ref(false);

    const form = ref({
        name: '',
        permission_id: []
    });

    // Computed Properties
    const isDialogVisible = computed({
        get: () => modal.type === 'role',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.role?.id ? 'Edit' : 'Create';
    });

    // Methods
    const resetForm = () => {
        form.value = {
            name: '',
            permission_id: []
        };
    };

    const initializeForm = () => {
        if (props.role?.id) {
            form.value = {
                name: props.role.name || '',
                permission_id: props.role.permissions?.map((p) => p.id) || []
            };
        } else {
            resetForm();
        }
    };

    const saveRole = async () => {
        isSubmitting.value = true;
        const payload = {
            name: form.value.name.trim(),
            permission_id: form.value.permission_id
        };

        try {
            let response;

            if (dialogMode.value === 'Create') {
                response = await api.post('/v1/roles', payload);
            } else {
                response = await api.put(`/v1/roles/${props.role.id}`, payload);
            }

            validateResponse(response);
        } catch (error) {
            showToast('error', error.response?.data?.message || 'Failed to save role.');
        } finally {
            isSubmitting.value = false;
        }
    };

    const validateResponse = (response) => {
        if (response.data?.success) {
            showToast('success', response.data?.message || `Role "${form.value.name}" saved successfully.`);
            modal.refetch++;
            modal.onClose();
            return;
        }
        showToast('error', response.data?.message || 'Failed to save role.');
    };
</script>
<template>
    <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ dialogMode === 'Create' ? 'Create New Role' : 'Edit Role' }}
                </h2>
                <p class="text-sm text-slate-500">
                    Fill in the details below to {{ dialogMode === 'Create' ? 'create' : 'update' }} a role.
                </p>
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="role_name" text="Role Name" :required="true"/>
                <InputText v-model="form.name" id="role_name" type="text"
                            class="w-full" placeholder="e.g. Personnel" autofocus required/>
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between px-1">
                    <Label text="Assign Permissions" :required="true"/>
                    <span class="text-[11px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                        {{ form.permission_id.length }} selected
                    </span>
                </div>
                
                <div class="overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 p-1.5 shadow-inner dark:bg-slate-900">
                    <div class="grid grid-cols-1 gap-1">
                        <label v-for="permission in permissions" :key="permission.id"
                            class="group flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition-all hover:bg-slate-100 dark:hover:bg-slate-700">
                            <input v-model="form.permission_id" type="checkbox" :value="permission.id"
                                class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500 transition-all cursor-pointer"/>
                            <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">
                                {{ permission.name }}
                            </span>
                        </label>
                        <div v-if="!permissions.length" class="p-8 text-center">
                            <p class="text-xs text-slate-400">No permissions available to assign.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <template #footer>
            <div class="w-full">
                <Button
                    :label="dialogMode === 'Create' ? 'Create Role' : 'Update Role'"
                    :loading="isSubmitting"
                    severity="primary"
                    class="w-full p-button-sm px-6 py-2"
                    @click="saveRole"
                />
            </div>
        </template>
    </Dialog>
</template>