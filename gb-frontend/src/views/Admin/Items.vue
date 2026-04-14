<script setup>
    import { onMounted, ref, computed } from 'vue';
    import Button from 'primevue/button';
    import Tabs from 'primevue/tabs';
    import TabList from 'primevue/tablist';
    import Tab from 'primevue/tab';
    import TabPanels from 'primevue/tabpanels';
    import TabPanel from 'primevue/tabpanel';
    import Skeleton from 'primevue/skeleton';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import api from '@/axios/api';
    import { useShowToast } from '@/composables/toast';
    import { useCategories } from '@/composables/categories';

    const { categories, fetchCategories } = useCategories();
    const showToast = useShowToast();

    // Computed total items count
    const totalItems = computed(() => {
        return categories.value
                        .flatMap(cat => cat.items || [])
                        .length;
    });

    onMounted(async () => {
        await fetchCategories();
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
            <Button label="Add Item"  icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"  />
        </div>

        <div v-if="loading" class="space-y-4">
            <Skeleton height="2rem" class="mb-4" />
            <Skeleton height="14rem" count="3" />
        </div>

        <EmptyState v-else-if="categories.length === 0"
                    title="No items yet."
                    description="Add items to get started."
        />

        <Tabs v-else value="0" scrollable>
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
                                <Button icon="pi pi-pencil" class="p-button-rounded p-button-text p-button-sm" />
                                <Button icon="pi pi-trash" class="p-button-rounded p-button-text p-button-danger p-button-sm" />
                            </div>
                        </div>
                    </div>
                </TabPanel>
            </TabPanels>
        </Tabs>
    </section>
</template>