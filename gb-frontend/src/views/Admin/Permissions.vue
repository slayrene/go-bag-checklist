<script setup>
    import { onMounted, ref } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { useRolesPermission } from '@/composables/rolespermission';
    const { permissions, loading, fetchPermissions } = useRolesPermission();

    onMounted(async () => {
        await fetchPermissions();
    });

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template>
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-6">
            <header class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Permissions</h1>
            </header>
        </div>

        <div class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
            <DataTable :value="permissions" :loading="loading" stripedRows tableStyle="min-width: 50rem">
                <Column field="id" header="ID" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" :style="{ width: '5rem' }"/>
                <Column field="name" header="Permission Name" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                    <template #body="slotProps">
                        <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                    </template>
                </Column>
            </DataTable>
        </div>
    </section>
</template>