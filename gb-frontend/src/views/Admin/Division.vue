<script setup>
    import { onMounted, ref, watch } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Button, Paginator } from 'primevue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import EmptyField from '@/components/shareable/EmptyField.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import { useDivisions } from '@/composables/division';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchDivisions(1);
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, async () => {
        await fetchDivisions();
    });

    const confirmationDialog = ref(null);
    const { divisions, loading, fetchDivisions, totalRecords, rows } = useDivisions();
    const first = ref(0);

    const handlePageChange = (event) => {
        fetchDivisions(event.page + 1);
    };

    const { 
        currentItemToDelete: currentDivisionToDelete, 
        deleteItem: deleteDivision, 
        handleDeleteConfirm 
    } = useDelete('/v1/divisions', fetchDivisions, 'division');
    
    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <ContentHeader :title="'Division'" :description="'Division Management'">
        <AddButton button-text="Add Division" :disabled="!permission.can('add')" @click="modal.onOpen('division')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('division')" label="Add Division" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/> -->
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
                    <ActionButtons
                        :data="slotProps.data"
                        @edit="modal.onOpen('division', slotProps.data)"
                        @delete="deleteDivision(slotProps.data, confirmationDialog)"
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
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this division?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>