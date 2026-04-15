<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Button } from 'primevue';
    import { usePositions } from '@/composables/positions';
    import { onMounted, ref, watch } from 'vue';
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import PositionModal from '@/components/modal/PositionModal.vue';
    import api from '@/axios/api';

    const modal = useModalStore();
    const { positions, loading, fetchPositions } = usePositions();

    const showToast = useShowToast();
    const confirmationDialog = ref(null);
    const currentPositionToDelete = ref(null);

    onMounted(async () => {
        await fetchPositions();
    });

    watch(() => modal.refetch, () => {
        fetchPositions();
    });

    const deletePosition = (position) => {
        currentPositionToDelete.value = position;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the position "${position.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentPositionToDelete.value) {
            showToast('error', 'No position selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/positions/${currentPositionToDelete.value.id}`);
            await fetchPositions();
            showToast('success', `Position "${currentPositionToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting position:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete position.');
        } finally {
            currentPositionToDelete.value = null;
        }
    };

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <ContentHeader :title="'Positions'" :description="'Position Management'">
        <Button v-if="!loading" @click="modal.onOpen('position')" label="Add Position" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
    </ContentHeader>

    <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
    <EmptyState v-else-if="positions.length === 0"
                title="No positions yet."
                description="Create your first position to get started."
    />

    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="positions"   stripedRows tableStyle="min-width: 50rem">
            <Column field="id"      header="ID"             :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
            <Column field="name"    header="Position Name"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                </template>
            </Column>
            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <div class="flex items-center gap-3">
                        <button @click="modal.onOpen('position', slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                                title="Edit Position">
                            <i class="pi pi-pencil text-sm"></i>
                        </button>
                        <button @click="deletePosition(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                                title="Delete Position">
                            <i class="pi pi-trash text-sm"></i>
                        </button>
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
    <PositionModal />
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this position?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>