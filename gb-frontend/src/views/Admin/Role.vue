<script setup>
    import { onMounted, ref, watch } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Button, Paginator } from 'primevue';
    import Tag from 'primevue/tag';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import { useModalStore } from '@/stores/modal';
    import { useRolesPermission } from '@/composables/rolespermission';
    import { useDelete } from '@/composables/useDelete';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchRoles(1);
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, () => {
        fetchRoles();
    });

    const { roles, loading, fetchRoles, totalRecords, rows } = useRolesPermission();
    const confirmationDialog = ref(null);
    const first = ref(0);
    
    const handlePageChange = (event) => {
        fetchRoles(event.page + 1);
    };

    const { 
        currentItemToDelete: currentRoleToDelete, 
        deleteItem: deleteRole, 
        handleDeleteConfirm 
    } = useDelete('/v1/roles', fetchRoles, 'role');

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-8 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <header class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Role Management</h1>
                <p v-if="!loading" class="text-sm text-slate-600">
                    {{ roles.length }} role<span v-if="roles.length !== 1">s</span>
                </p>
            </header>
            <AddButton button-text="Add Role" :disabled="!permission.can('add')" @click="modal.onOpen('role', {})"/>
            <!-- <Button v-if="!loading" label="Add Role" icon="pi pi-plus" @click="modal.onOpen('role', {})" class="bg-black! text-white! p-button-sm"/> -->
        </div>

        <LoadingSkeleton v-if="loading" :loading="loading" :rows="5" />
        <EmptyState v-else-if="roles.length === 0"
                    title="No roles yet."
                    description="Create your first role to manage permissions."
        />

        <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
            <DataTable :value="roles"   stripedRows tableStyle="min-width: 50rem">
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
                        <ActionButtons
                            :data="slotProps.data"
                            @edit="modal.onOpen('role', slotProps.data)"
                            @delete="deleteRole(slotProps.data, confirmationDialog)"
                        />
                    </template>
                </Column>
            </DataTable>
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
        </div>

        <ConfirmationDialog 
            ref="confirmationDialog"
            message="Are you sure you want to delete this role?"
            header="Confirm Delete"
            @accept="handleDeleteConfirm"
        />
    </section>
</template>