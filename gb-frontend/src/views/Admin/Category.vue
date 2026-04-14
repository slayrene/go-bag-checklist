<script setup>
    import { onMounted, ref, computed, watch } from 'vue';
    import { storeToRefs } from 'pinia';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import DataTable from 'primevue/datatable';
    import { Button } from 'primevue';
    import Column from 'primevue/column';
    import { useCategories } from '@/composables/categories';
    import { useModalStore } from '@/stores/modal';
    import { useShowToast } from '@/composables/toast';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import api from '@/axios/api';

    const { categories, fetchCategories, loading } = useCategories();
    const modal = useModalStore();
    const { refetch } = storeToRefs(modal);
    const showToast = useShowToast();
    const confirmationDialog = ref(null);
    const currentCategoryToDelete = ref(null);

    onMounted(async () => {
        await fetchCategories();
    });

    watch(refetch, async () => {
        await fetchCategories();
    });

    const deleteCategory = (category) => {
        currentCategoryToDelete.value = category;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the category "${category.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentCategoryToDelete.value) {
            showToast('error', 'No category selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/categories/${currentCategoryToDelete.value.id}`);
            await fetchCategories();
            showToast('success', `Category "${currentCategoryToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting category:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete category.');
        } finally {
            currentCategoryToDelete.value = null;
        }
    };

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <!-- <section class="app-page mx-auto w-full max-w-7xl px-8 py-8"> </section> -->
    <ContentHeader :title="'Category'" :description="'Category Management'">
        <Button v-if="!loading" @click="modal.onOpen('category')" label="Add Category" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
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
                    <div class="flex items-center gap-3">
                        <button @click="modal.onOpen('category', slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                                title="Edit Category">
                            <i class="pi pi-pencil text-sm"></i>
                        </button>
                        <button @click="deleteCategory(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                                title="Delete Category">
                            <i class="pi pi-trash text-sm"></i>
                        </button>
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this category?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>