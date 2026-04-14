<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import DataTable from 'primevue/datatable';
    import { Button } from 'primevue';
    import Column from 'primevue/column';
    import { useSemester } from '@/composables/semester';
    import { onMounted, ref } from 'vue';
    const { semesters, loading, fetchSemesters } = useSemester();
    import { useModalStore } from '@/stores/modal';
    const modal = useModalStore();
    import { useShowToast } from '@/composables/toast';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import api from '@/axios/api';

    const showToast = useShowToast();
    const confirmationDialog = ref(null);
    const currentSemesterToDelete = ref(null);

    onMounted(async () => {
        await fetchSemesters();
    });

    const deleteSemester = (semester) => {
        currentSemesterToDelete.value = semester;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the semester "${semester.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentSemesterToDelete.value) {
            showToast('error', 'No semester selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/semesters/${currentSemesterToDelete.value.id}`);
            await fetchSemesters();
            showToast('success', `Semester "${currentSemesterToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting semester:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete semester.');
        } finally {
            currentSemesterToDelete.value = null;
        }
    };

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <ContentHeader :title="'Semester'" :description="'Semester Management'">
        <Button v-if="!loading" @click="modal.onOpen('semester')" label="Add Semester" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
    </ContentHeader>

    <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
    <EmptyState v-else-if="semesters.length === 0"
                title="No semesters yet."
                description="Create your first semester to get started."
    />

    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="semesters"   stripedRows tableStyle="min-width: 50rem">
            <Column field="id"      header="ID"             :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
            <Column field="name"    header="Semester Name"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                </template>
            </Column>
            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <div class="flex items-center gap-3">
                        <button @click="modal.onOpen('semester', slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                                title="Edit Semester">
                            <i class="pi pi-pencil text-sm"></i>
                        </button>
                        <button @click="deleteSemester(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                                title="Delete Semester">
                            <i class="pi pi-trash text-sm"></i>
                        </button>
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this semester?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>