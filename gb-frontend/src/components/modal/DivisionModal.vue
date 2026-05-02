<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import { useDivisions } from '@/composables/division';
    import { Select } from 'primevue';
    import Label from '../shareable/Label.vue';

    const { fetchDivisions, fetchDivisionReps, divisionReps } = useDivisions();
    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);

    onMounted(async () => {
        await fetchDivisions();
    });

    const loadDivisionReps = async () => {
        await fetchDivisionReps();
        // Filter division reps to only show those in the selected division
        const filteredReps = divisionReps.value.filter(rep => 
            rep.division?.id === props.division?.id
        );
        divisionReps.value = filteredReps;
        initializeForm();
    };

    const props = defineProps({
        division: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        code: '',
        name: '',
        user_id: null,
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'division',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.division?.id ? 'Edit' : 'Create';
    });

    const initializeForm = () => {
        if (props.division?.id) {
            form.value = {
                code: props.division.code || '',
                name: props.division.name || '',
                user_id: props.division.user_id || null,
            };
        } else {
            resetForm();
        }
    };

    const saveDivision = async () => {
        isSubmitting.value = true;
        try {
            const payload = {
                code: form.value.code,
                name: form.value.name,
                user_id: form.value.user_id,
            };

            if (dialogMode.value === 'Create') {
                await api.post('/v1/divisions', payload);
                showToast('success', 'Division created successfully.');
            } else {
                await api.put(`/v1/divisions/${props.division.id}`, payload);
                showToast('success', 'Division updated successfully.');
            }
            // Refetch divisions to get updated representative data
            await fetchDivisions();
            modal.refetch++;
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} division.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            code: '',
            name: '',
            user_id: null,
        };
    };
</script>

<template>
   <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="loadDivisionReps">
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ dialogMode === 'Create' ? 'Create New Division' : 'Edit Division' }}
                </h2>
                <p class="text-sm text-slate-500">
                    Fill in the details below to {{ dialogMode === 'Create' ? 'create' : 'update' }} a division.
                </p>
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="division_code" text="Division Code" :required="true"/>
                <InputText v-model="form.code" id="division_code" type="text"
                    class="w-full" placeholder="e.g. ITMU" autofocus required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="division_name" text="Division Name" :required="true"/>
                <InputText v-model="form.name" id="division_name" type="text"
                    class="w-full" placeholder="e.g. Information Technology Management Unit" required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="division_rep" text="Division Representative"/>
                <Select v-model="form.user_id" 
                         id="division_rep"
                         :options="divisionReps" 
                         optionLabel="name" 
                         optionValue="id"
                         placeholder="Select a representative from this division"
                         class="w-full"/>
            </div>
        </div>
        <template #footer>
            <div class="w-full">
                <Button
                    :label="dialogMode === 'Create' ? 'Create Division' : 'Update Division'"
                    :loading="isSubmitting"
                    severity="primary"
                    class="w-full p-button-sm px-6 py-2"
                    @click="saveDivision"
                />
            </div>
        </template>
    </Dialog>
</template>
