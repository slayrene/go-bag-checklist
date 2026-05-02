<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import Label from '../shareable/Label.vue';

    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);

    onMounted(() => {
        initializeForm();
    });

    const props = defineProps({
        position: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        name: '',
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'position',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return modal.data?.id ? 'Edit' : 'Create';
    });

    const initializeForm = () => {
        if (modal.data?.id) {
            form.value = {
                name: modal.data.name || '',
            };
        } else {
            resetForm();
        }
    };

    const savePosition = async () => {
        isSubmitting.value = true;

        try {
            const payload = {
                name: form.value.name,
            };

            if (dialogMode.value === 'Create') {
                await api.post('/v1/positions', payload);
                showToast('success', 'Position created successfully.');
            } else {
                await api.put(`/v1/positions/${modal.data.id}`, payload);
                showToast('success', 'Position updated successfully.');
            }
            modal.refetch++;    
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} position.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            name: '',
        };
    };
</script>

<template>
   <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ dialogMode === 'Create' ? 'Create New Position' : 'Edit Position' }}
                </h2>
                <p class="text-sm text-slate-500">
                    Fill in the details below to {{ dialogMode === 'Create' ? 'create' : 'update' }} a position.
                </p>
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="position_name" text="Position Name" :required="true"/>
                <InputText v-model="form.name" id="position_name" type="text"
                    class="w-full" placeholder="e.g. President" autofocus required/>
            </div>
        </div>
        <template #footer>
            <div class="w-full">
                <Button
                    :label="dialogMode === 'Create' ? 'Create Position' : 'Update Position'"
                    :loading="isSubmitting"
                    severity="primary"
                    class="w-full p-button-sm px-6 py-2"
                    @click="savePosition"
                />
            </div>
        </template>
    </Dialog>
</template>
