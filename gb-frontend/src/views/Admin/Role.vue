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
    import { useModalStore } from '@/stores/modal';
    import { useRolesPermission } from '@/composables/rolespermission';
    import { useDelete } from '@/composables/useDelete';
import Badges from '@/components/shareable/Badges.vue';
import ContentHeader from '@/components/shareable/ContentHeader.vue';

    onMounted(async () => {
        await fetchRoles(1);
    });

    const modal = useModalStore();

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
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template> 
    <ContentHeader :title="'Roles'" :description="'Role Management'">
        <Button v-if="!loading" @click="modal.onOpen('role')" label
            ="Add Role" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
    </ContentHeader>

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
                        <Badges v-for="permission in slotProps.data.permissions" :key="permission" variant="slate" size="md">
                            {{ permission.name }}
                        </Badges>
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
            :first="first"
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"
        ></Paginator>
    </div>

    <ConfirmationDialog 
        ref="confirmationDialog"
        message="Are you sure you want to delete this role?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>