<script setup>
    import { onMounted, ref } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { useRolesPermission } from '@/composables/rolespermission';
    import { useInputControl } from '@/composables/inputControl';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    
    const { permissions, loading, fetchPermissions } = useRolesPermission();
    const { handlePageChange, handleFilterChange } = useInputControl(fetchPermissions);

    onMounted(async () => {
        await fetchPermissions();
    });


    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
    <ContentHeader @filter-change="handleFilterChange" placeholder="Search Pemission" title="Admin" description="Permissions" />
    <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
    <EmptyState v-else-if="permissions.length === 0"
                title="No permissions yet."
                description="Create your first permission to manage access."
    />

    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="permissions" stripedRows tableStyle="min-width: 50rem">
            <Column field="id" header="ID" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass"/>
            <Column field="name" header="Permission Name" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                <template #body="slotProps">
                    <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                </template>
            </Column>
            <Column field="description" header="Description" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                <template #body="slotProps">
                    <span class="text-slate-600 font-medium">{{ slotProps.data.description }}</span>
                </template>
            </Column>
        </DataTable>
    </div>
</template>