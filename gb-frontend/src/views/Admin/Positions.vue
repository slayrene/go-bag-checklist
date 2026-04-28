<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Button, Paginator } from 'primevue';
    import { usePositions } from '@/composables/positions';
    import { onMounted, ref, watch } from 'vue';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import PositionModal from '@/components/modal/PositionModal.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchPositions(1);
    });

    // MODAL STORE
    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, () => {
        fetchPositions();
    });

    // POSITIONS DATA
    const { positions, loading, fetchPositions, totalRecords, rows, currentPage } = usePositions();

    const confirmationDialog = ref(null);
    const first = ref(0);

    const handlePageChange = (event) => {
        fetchPositions(event.page + 1);
    };

    const { 
        currentItemToDelete: currentPositionToDelete, 
        deleteItem: deletePosition, 
        handleDeleteConfirm 
    } = useDelete('/v1/positions', fetchPositions, 'position');

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <ContentHeader :title="'Positions'" :description="'Position Management'">
        <AddButton button-text="Add Position" :disabled="!permission.can('add')" @click="modal.onOpen('position')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('position')" label="Add Position" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/> -->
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
                    <ActionButtons
                        :data="slotProps.data"
                        @edit="modal.onOpen('position', slotProps.data)"
                        @delete="deletePosition(slotProps.data, confirmationDialog)"
                    />
                </template>
            </Column>
        </DataTable>
        <Paginator
            v-model:first="first"
            :template="{
                '640px': 'PrevPageLink CurrentPageReport NextPageLink',
                '960px': 'FirstPageLink PrevPageLink CurrentPageReport NextPageLink LastPageLink',
                '1300px': 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink',
                default: 'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink JumpToPageDropdown JumpToPageInput'
            }"
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange">
        </Paginator>
    </div>
    <PositionModal />
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this position?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>