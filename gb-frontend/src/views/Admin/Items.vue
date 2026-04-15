<script setup>
    import { onMounted, ref, computed, watch } from 'vue';
    import Button from 'primevue/button';
    import Tabs from 'primevue/tabs';
    import TabList from 'primevue/tablist';
    import Tab from 'primevue/tab';
    import TabPanels from 'primevue/tabpanels';
    import TabPanel from 'primevue/tabpanel';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import { useShowToast } from '@/composables/toast';
    import { useCategories } from '@/composables/categories';
    import { useModalStore } from '@/stores/modal';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import api from '@/axios/api';

    const { categories, fetchCategories, loading } = useCategories();
    const modal = useModalStore();
    const showToast = useShowToast();
    const confirmationDialog = ref(null);
    const currentItemToDelete = ref(null);

    // Computed total items count
    const totalItems = computed(() => {
        return categories.value
                        .flatMap(cat => cat.items || [])
                        .length;
    });

    onMounted(async () => {
        await fetchCategories();
    });

    // Watch for refetch trigger from modal store
    watch(() => modal.refetch, async () => {
        await fetchCategories();
    });

    const deleteItem = (item) => {
        currentItemToDelete.value = item;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the item "${item.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentItemToDelete.value) {
            showToast('error', 'No item selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/items/${currentItemToDelete.value.id}`);
            await fetchCategories();
            showToast('success', `Item "${currentItemToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting item:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete item.');
        } finally {
            currentItemToDelete.value = null;
        }
    };
</script>

<template>
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <header class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Item Management</h1>
                <p v-if="!loading" class="text-sm text-slate-600">
                    {{ categories.length }} categories • {{ totalItems }} total items
                </p>
            </header>
            <Button v-if="!loading" @click="modal.onOpen('item')" label="Add Item"  icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"  />
        </div>
        <LoadingSkeleton :loading="loading" />
        <EmptyState v-if="!loading && categories.length === 0"
                    title="No items yet."
                    description="Add items to get started."
        />

        <Tabs v-if="!loading && categories.length > 0" value="0" scrollable>
            <TabList>
                <Tab v-for="(category, index) in categories" :key="category.id" :value="index.toString()">
                    {{ category.name }} ({{ category.items?.length || 0 }})
                </Tab>
            </TabList>
            <TabPanels>
                <TabPanel v-for="(category, index) in categories" :key="category.id" :value="index.toString()">
                    <div class="space-y-3">
                        <div v-for="item in category.items" :key="item.id"
                            class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 hover:bg-slate-50">
                            <div class="flex-1">
                                <h4 class="font-medium text-slate-900">{{ item.name }}</h4>
                            </div>
                            <div class="flex gap-2 ml-4">
                                <Button @click="modal.onOpen('item', item)" icon="pi pi-pencil" class="p-button-rounded p-button-text p-button-sm" />
                                <Button @click="deleteItem(item)" icon="pi pi-trash" class="p-button-rounded p-button-text p-button-danger p-button-sm" />
                            </div>
                        </div>
                    </div>
                </TabPanel>
            </TabPanels>
        </Tabs>
    </section>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this item?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>