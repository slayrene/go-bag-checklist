<script setup>
    import { onMounted, ref, computed, watch } from 'vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import DataTable from 'primevue/datatable';
    import { Button, Paginator } from 'primevue';
    import Column from 'primevue/column';
    import { useCategories } from '@/composables/categories';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchCategories(1);
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, async () => {
        await fetchCategories();
    });

    const { categories, fetchCategories, loading, totalRecords, rows } = useCategories();
    const confirmationDialog = ref(null);
    const first = ref(0);

    const handlePageChange = (event) => {
        fetchCategories(event.page + 1);
    };

    const { 
        currentItemToDelete: currentCategoryToDelete, 
        deleteItem: deleteCategory, 
        handleDeleteConfirm 
    } = useDelete('/v1/categories', fetchCategories, 'category');

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <!-- <section class="app-page mx-auto w-full max-w-7xl px-8 py-8"> </section> -->
    <ContentHeader :title="'Category'" :description="'Category Management'">
        <AddButton button-text="Add Category" :disabled="!permission.can('add')" @click="modal.onOpen('category')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('category')" label="Add Category" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/> -->
    </ContentHeader>

    <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
    <EmptyState v-else-if="categories.length === 0"
                title="No categories yet."
                description="Create your first category to get started."
    />

    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="categories" stripedRows tableStyle="min-width: 50rem">
            <Column field="id"      header="ID"             :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
            <Column field="name"    header="Category Name"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                </template>
            </Column>
            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <ActionButtons
                        :data="slotProps.data"
                        @edit="modal.onOpen('category', slotProps.data)"
                        @delete="deleteCategory(slotProps.data, confirmationDialog)"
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
        message="Are you sure you want to delete this category?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>