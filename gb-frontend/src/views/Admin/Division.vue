<script setup>
    import { onMounted, ref, watch } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import EmptyField from '@/components/shareable/EmptyField.vue';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import { useDivisions } from '@/composables/division';
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import api from '@/axios/api';

    const { divisions, loading, fetchDivisions } = useDivisions();
    const modal = useModalStore();
    const showToast = useShowToast();
    const confirmationDialog = ref(null);
    const currentDivisionToDelete = ref(null);
    
    onMounted(async () => {
        await fetchDivisions();
    });

    watch(() => modal.refetch, async () => {
        await fetchDivisions();
    });

    const deleteDivision = (division) => {
        currentDivisionToDelete.value = division;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the division "${division.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentDivisionToDelete.value) {
            showToast('error', 'No division selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/divisions/${currentDivisionToDelete.value.id}`);
            await fetchDivisions();
            showToast('success', `Division "${currentDivisionToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting division:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete division.');
        } finally {
            currentDivisionToDelete.value = null;
        }
    };
    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <ContentHeader :title="'Division'" :description="'Division Management'">
        <Button v-if="!loading" @click="modal.onOpen('division')" label="Add Division" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
    </ContentHeader>

    <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
    <EmptyState v-else-if="divisions.length === 0"
                title="No divisions yet."
                description="Create your first division to organize your data."
    />
    
    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="divisions" stripedRows tableStyle="min-width: 50rem">
            <Column field="code"    header="Code"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem"/>
            <Column field="name"    header="Name"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                <template #body="slotProps">
                    <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                </template>
            </Column>

            <Column field="representative" header="Division Representative" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                <template #body="slotProps">
                    <span v-if="slotProps.data.representative?.name" class="font-semibold text-slate-700">{{ slotProps.data.representative.name }}</span>
                    <EmptyField v-else> No representative assigned</EmptyField>
                </template>
            </Column>

            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <div class="flex items-center gap-3">
                        <button @click="modal.onOpen('division', slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                                title="Edit Division">
                            <i class="pi pi-pencil text-sm"></i>
                        </button>
                        <button @click="deleteDivision(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                                title="Delete Division">
                            <i class="pi pi-trash text-sm"></i>
                        </button>
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this division?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>