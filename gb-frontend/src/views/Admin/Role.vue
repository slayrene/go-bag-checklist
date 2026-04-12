<script setup>
    import { onMounted, ref } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import Tag from 'primevue/tag';

    import { useRolesPermission } from '@/composables/rolespermission';
    const { roles, permissions, loading, fetchRoles, fetchPermissions } = useRolesPermission();

    const isDialogVisible = ref(false);

    const closeDialog = () => {
        isDialogVisible.value = false;
    };

    onMounted(async () => {
        await fetchRoles();
        await fetchPermissions();
    });

    const tableHeaderClass = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-6 flex items-center justify-between">
            <header class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Role Management</h1>
            </header>
            <Button label="Add Role" icon="pi pi-plus" @click="openCreateDialog" raised/>
        </div>

        <div class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
            <DataTable :value="roles" :loading="loading" stripedRows tableStyle="min-width: 50rem">
                <Column field="id"      header="ID"         :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
                <Column field="name"    header="Role Name"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                    <template #body="slotProps">
                        <span class="font-semibold text-slate-700">{{ slotProps.data.name }}</span>
                    </template>
                </Column>
                
                <Column header="Permissions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass">
                    <template #body="slotProps">
                        <div class="flex flex-wrap gap-1.5">
                            <Tag v-for="permission in slotProps.data.permissions" 
                                :key="permission.id" 
                                :value="permission.name" 
                                severity="secondary" 
                                class="bg-slate-100 text-slate-600 font-medium px-2 py-0.5 text-xs"
                            />
                            <span v-if="!slotProps.data.permissions?.length" class="text-xs text-slate-400 italic">No permissions assigned</span>
                        </div>
                    </template>
                </Column>

                <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                    <template #body="slotProps">
                        <div class="flex items-center gap-3">
                            <button  class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" title="Edit Role">
                                <i class="pi pi-pencil text-sm"></i>
                            </button>
                            <button  class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" title="Delete Role">
                                <i class="pi pi-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </section>
</template>