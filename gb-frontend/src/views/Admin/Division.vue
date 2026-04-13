<script setup>
    import { onMounted, ref, computed } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';

    import { useDivisions } from '@/composables/division';
    const { divisions, loading, fetchDivisions } = useDivisions();

    import { useShowToast } from '@/composables/toast';

    const showToast = useShowToast();

    onMounted(async () => {
        await fetchDivisions();
    });

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-6 flex items-center justify-between">
            <header class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Division Management</h1>
            </header>
            <Button v-if="!loading" label="Add Divisions" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
        </div>

        <LoadingSkeleton v-if="loading" :loading="loading" :rows="10" />
        <EmptyState v-else-if="divisions.length === 0"
                    title="No divisions yet."
                    description="Create your first division to organize your data."
        />
        
        <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
            <DataTable :value="divisions" stripedRows tableStyle="min-width: 50rem">
                <Column field="id"      header="ID"         :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
                <Column field="name"    header="Name"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                    <template #body="slotProps">
                        <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                    </template>
                </Column>

                <Column field="division_rep" header="Division Representative" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                    <template #body="slotProps">
                        <span class="font-semibold text-slate-700">{{ slotProps.data.representative?.name || 'N/A' }}</span>
                    </template>
                </Column>

                <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                    <template #body="slotProps">
                        <div class="flex items-center gap-3">
                            <button title="Edit Division">
                                <i class="pi pi-pencil text-sm"></i>
                            </button>
                            <button @click="" title="Delete Division">
                                <i class="pi pi-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </section>
</template>