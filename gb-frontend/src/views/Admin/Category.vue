<script setup>
    import { onMounted, ref, computed } from 'vue';
    import Button from 'primevue/button';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import { useShowToast } from '@/composables/toast';
    import { useCategories } from '@/composables/categories';
    const { categories, fetchCategories, loading} = useCategories();
    const showToast = useShowToast();

    onMounted(async () => {
        await fetchCategories();
    });
</script>

<template>
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <header class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Category Management</h1>
                <p v-if="!loading" class="text-sm text-slate-600">
                    {{ categories.length }} categories
                </p>
            </header>
            <Button v-if="!loading" label="Add Category" icon="pi pi-plus" class="bg-black! text-white! p-button-sm" />
        </div>

        <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
        <EmptyState v-else-if="categories.length === 0"
                    title="No categories yet."
                    description="Create categories to organize items."
        />

        <div v-else class="surface-card rounded-lg border border-slate-200">
            <DataTable :value="categories" responsiveLayout="scroll" stripedRows>
                <Column field="id" header="ID" style="width: 80px" />
                <Column field="name" header="Name" />
                <Column header="Actions" style="width: 120px" class="text-center">
                    <template #body>
                        <div class="flex gap-2 justify-center">
                            <Button 
                                icon="pi pi-pencil" 
                                class="p-button-rounded p-button-text p-button-sm"
                            />
                            <Button 
                                icon="pi pi-trash" 
                                class="p-button-rounded p-button-text p-button-danger p-button-sm"
                            />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </section>
</template>