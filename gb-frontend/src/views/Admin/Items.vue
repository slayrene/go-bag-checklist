<script setup>
    import { onMounted, ref, computed, watch } from 'vue';
    import { Button, Paginator } from 'primevue';
    import Tabs from 'primevue/tabs';
    import TabList from 'primevue/tablist';
    import Tab from 'primevue/tab';
    import TabPanels from 'primevue/tabpanels';
    import TabPanel from 'primevue/tabpanel';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import { useCategories } from '@/composables/categories';
    import { useModalStore } from '@/stores/modal';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import { useDelete } from '@/composables/useDelete';

    onMounted(async () => {
        await fetchCategories();
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    // Watch for refetch trigger from modal store
    watch(() => modal.refetch, async () => {
        await fetchCategories();
    });

    const { categories, fetchCategories, loading, totalRecords, rows } = useCategories();
    const confirmationDialog = ref(null);
    const first = ref(0);
    
    const handlePageChange = (event) => {
        fetchCategories(event.page + 1);
    }

    const { 
        currentItemToDelete, 
        deleteItem, 
        handleDeleteConfirm 
    } = useDelete('/v1/items', fetchCategories, 'item');

    // Computed total items count
    const totalItems = computed(() => {
        return categories.value
                        .flatMap(cat => cat.items || [])
                        .length;
    });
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
            <AddButton button-text="Add Item" :disabled="!permission.can('add')" @click="modal.onOpen('item')"/>
            <!-- <Button v-if="!loading" @click="modal.onOpen('item')" label="Add Item"  icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"  /> -->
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
                            <ActionButtons
                                :data="item"
                                @edit="modal.onOpen('item', item)"
                                @delete="deleteItem(item, confirmationDialog)"
                            />
                        </div>
                    </div>
                </TabPanel>
            </TabPanels>
        </Tabs>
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
    </section>
    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this item?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>