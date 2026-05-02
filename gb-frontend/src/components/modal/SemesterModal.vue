<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import { onMounted, ref, computed } from 'vue';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import InputNumber from 'primevue/inputnumber';
    import Button from 'primevue/button';
    import api from '@/axios/api';
    import { DatePicker } from 'primevue';
    import { useDateConverter } from '@/composables/dateConverter';
    import Label from '../shareable/Label.vue';

    const { formatDateForApi } = useDateConverter();
    const modal = useModalStore();
    const showToast = useShowToast();
    const isSubmitting = ref(false);

    onMounted(() => {
        initializeForm();
    });

    const props = defineProps({
        semester: {
            type: Object,
            default: () => ({})
        }
    });

    const form = ref({
        name: '',
        year: new Date().getFullYear(),
        start_date: null,
        end_date: null,
    });

    const isDialogVisible = computed({
        get: () => modal.type === 'semester',
        set: (value) => {
            if (!value) modal.onClose();
        }
    });

    const dialogMode = computed(() => {
        return props.semester?.id ? 'Edit' : 'Create';
    });

    const initializeForm = () => {
        if (props.semester?.id) {
            form.value = {
                name: props.semester.name || '',
                year: props.semester.year || new Date().getFullYear(),
                start_date: props.semester.start_date   ? new Date(props.semester.start_date)   : null,
                end_date: props.semester.end_date       ? new Date(props.semester.end_date)     : null,
            };
        } else {
            resetForm();
        }
    };
    const saveSemester = async () => {
        isSubmitting.value = true;

        try {
            const payload = {
                name: form.value.name,
                year: form.value.year,
                start_date: formatDateForApi(form.value.start_date),
                end_date: formatDateForApi(form.value.end_date),
            };

            if (dialogMode.value === 'Create') {
                await api.post('/v1/semesters', payload);
                showToast('success', 'Semester created successfully.');
            } else {
                await api.put(`/v1/semesters/${props.semester.id}`, payload);
                showToast('success', 'Semester updated successfully.');
            }
            modal.refetch++;
            modal.onClose();
        } catch (error) {
            showToast('error', error.response?.data?.message || `Failed to ${dialogMode.value.toLowerCase()} semester.`);
        } finally {
            isSubmitting.value = false;
        }
    };

    const resetForm = () => {
        form.value = {
            name: '',
            year: new Date().getFullYear(),
            start_date: null,
            end_date: null,
        };
    };


</script>
<template>
   <Dialog v-model:visible="isDialogVisible" modal :style="{ width: '32rem' }"
            contentClass="bg-white rounded-2xl" @hide="modal.onClose" @show="initializeForm">
        <template #header>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ dialogMode === 'Create' ? 'Create New Semester' : 'Edit Semester' }}
                </h2>
                <p class="text-sm text-slate-500">
                    Fill in the details below to {{ dialogMode === 'Create' ? 'create' : 'update' }} a semester.
                </p>
            </div>
        </template>
        <div class="flex flex-col gap-6 pt-2">
            <div class="flex flex-col gap-2">
                <Label for="semester_name" text="Semester Name" :required="true"/>
                <InputText v-model="form.name" id="semester_name" type="text"
                    class="w-full" placeholder="e.g. First Semester" autofocus required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="semester_year" text="Year" :required="true"/>
                <InputNumber v-model="form.year" id="semester_year" 
                            :min="2010" :max="2100" :use-grouping="false" class="w-full" required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="semester_start_date" text="Start Date" :required="true"/>
                <DatePicker v-model="form.start_date" id="semester_start_date" 
                         dateFormat="yy-mm-dd" class="w-full" :show-icon="true" required/>
            </div>
            <div class="flex flex-col gap-2">
                <Label for="semester_end_date" text="End Date" :required="true"/>
                <DatePicker v-model="form.end_date" id="semester_end_date" 
                         dateFormat="yy-mm-dd" class="w-full" :show-icon="true" required/>
            </div>
        </div>
        <template #footer>
            <div class="w-full">
                <Button
                    :label="dialogMode === 'Create' ? 'Create Semester' : 'Update Semester'"
                    :loading="isSubmitting"
                    severity="primary"
                    class="w-full p-button-sm px-6 py-2"
                    @click="saveSemester"
                />
            </div>
        </template>
    </Dialog>
</template>