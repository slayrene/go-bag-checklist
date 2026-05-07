<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Paginator } from 'primevue';
    import { usePositions } from '@/composables/positions';
    import { useInputControl } from '@/composables/inputControl';
    import { onMounted, watch } from 'vue';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import PositionModal from '@/components/modal/PositionModal.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchPositions(1);
    });

    // MODAL STORE
    const modal = useModalStore();

    // COMPOSABLES
    const { currentSearch, currentEntries } = useInputControl();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, () => {
        fetchPositions();
    });

    // POSITIONS DATA
    const { positions, loading, fetchPositions, totalRecords, rows, currentPage } = usePositions();

    const handlePageChange = (event) => {
        currentPage.value = event.page + 1;

        fetchPositions(currentPage.value, currentSearch.value, currentEntries.value);
    };

    const { 
        currentItemToDelete: currentPositionToDelete, 
        deleteItem: deletePosition,  
    } = useDelete('/v1/positions', fetchPositions, 'position');

    const handleFilterChange = ({ search, entries }) => {
        currentSearch.value = search;
        currentEntries.value = entries;

        fetchPositions(1, currentSearch.value, currentEntries.value);
    };

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
    <ContentHeader placeholder="Search Position" @filter-change="handleFilterChange" :title="'Positions'" :description="'Position Management'">
        <AddButton v-if="!loading" button-text="Add Position" :disabled="!permission.can('add')" @click="modal.onOpen('position')"/>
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
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"
            template="CurrentPageReport FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink"
            currentPageReportTemplate="Showing {first}–{last} of {totalRecords} entries"
        />
    </div>
    <PositionModal />
</template>