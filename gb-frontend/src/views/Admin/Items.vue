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
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import { useDelete } from '@/composables/useDelete';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';

    onMounted(async () => {
        await fetchCategoriesWithItems();
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    // Watch for refetch trigger from modal store
    watch(() => modal.refetch, async () => {
        await fetchCategoriesWithItems();
    });

    const { categories, fetchCategoriesWithItems, loading, totalRecords, rows } = useCategories();
    
    const handlePageChange = (event) => {
        fetchCategoriesWithItems(event.page + 1);
    }

    const { 
        currentItemToDelete, 
        deleteItem, 
    } = useDelete('/v1/items', fetchCategoriesWithItems, 'item');

    // Computed total items count
    const totalItems = computed(() => {
        return categories.value
                        .flatMap(cat => cat.items || [])
                        .length;
    });

    const handleFilterChange = ({ search, entries }) => {
        fetchCategoriesWithItems(1, search, entries);
    };
</script>

<template>
    <ContentHeader placeholder="Search Item" @filter-change="handleFilterChange" title="Categories & Items" description="Manage your items by category.">
        <AddButton v-if="!loading" button-text="Add Item" :disabled="!permission.can('add')" @click="modal.onOpen('item')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('item')" label="Add Item"  icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"  /> -->
    </ContentHeader>
    <LoadingSkeleton :loading="loading" />
    <EmptyState v-if="!loading && categories.length === 0"
                title="No items yet."
                description="Add items to get started."
    />
    <p v-if="!loading" class="text-sm text-slate-600 mb-3">
        {{ categories.length }} categories • {{ totalItems }} total items
    </p>
    <Tabs v-if="!loading && categories.length > 0" value="0" class="text-sm" scrollable>
        <TabList>
            <Tab v-for="(category, index) in categories" :key="category.id" :value="index.toString()">
                {{ category.name }} ({{ category.items?.length || 0 }})
            </Tab>
        </TabList>
        <TabPanels>
            <TabPanel v-for="(category, index) in categories" :key="category.id" :value="index.toString()">
                <div class="space-y-1">
                    <div v-for="item in category.items" :key="item.id"
                        class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-4 py-3 hover:bg-slate-50">
                    <div class="flex items-center gap-2 flex-1 text-sm">
                        <span class="text-slate-700 text-xs">
                            Quantity: <span class="font-bold text-cyan-800 text-md">{{ item.prescribe_quantity }}</span>
                        </span>
                        <span class="text-slate-400">|</span>
                        <span class="font-semibold text-slate-800 ml-1">
                            {{ item.name }}
                        </span>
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
        <Paginator
            v-model:first="first"
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"/>
    </Tabs>
</template>