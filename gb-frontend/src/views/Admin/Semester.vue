<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import DataTable from 'primevue/datatable';
    import { Button, Paginator } from 'primevue';
    import Column from 'primevue/column';
    import { useSemester } from '@/composables/semester';
    import { onMounted, ref, watch } from 'vue';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchSemesters(1);
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, async () => {
        await fetchSemesters();
    });

    const { semesters, loading, fetchSemesters, totalRecords, rows } = useSemester();
    const confirmationDialog = ref(null);
    const first = ref(0);
    
    const handlePageChange = (event) => {
        fetchSemesters(event.page + 1);
    };

    const { 
        currentItemToDelete: currentSemesterToDelete, 
        deleteItem: deleteSemester, 
        handleDeleteConfirm 
    } = useDelete('/v1/semesters', fetchSemesters, 'semester');

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
    <ContentHeader :title="'Semester'" :description="'Semester Management'">
        <AddButton v-if="!loading" button-text="Add Semester" :disabled="!permission.can('add')" @click="modal.onOpen('semester')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('semester')" label="Add Semester" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/> -->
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
            <Column field="year"    header="Year"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 10rem">
                <template #body="slotProps">
                    <span class="font-medium text-slate-700">{{ slotProps.data.year }}</span>   
                </template>
            </Column>
            <Column field="start_date"    header="Start Date"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                <template #body="slotProps">
                    <span class="text-slate-600">{{ slotProps.data.start_date }}</span>
                </template>
            </Column>
            <Column field="end_date"    header="End Date"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                <template #body="slotProps">
                    <span class="text-slate-600">{{ slotProps.data.end_date }}</span>
                </template>
            </Column>
            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <ActionButtons
                        :data="slotProps.data"
                        @edit="modal.onOpen('semester', slotProps.data)"
                        @delete="deleteSemester(slotProps.data, confirmationDialog)"
                    />
                </template>
            </Column>
        </DataTable>
        <Paginator
            :first="first"
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"></Paginator>
    </div>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this semester?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>