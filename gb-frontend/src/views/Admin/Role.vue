<script setup>
    import { onMounted, ref, watch } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Paginator } from 'primevue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import { useModalStore } from '@/stores/modal';
    import { useRolesPermission } from '@/composables/rolespermission';
    import { useDelete } from '@/composables/useDelete';
    import { useValidatePermissionStore } from '@/stores/validatePermission';
    import { useInputControl } from '@/composables/inputControl';
    import Badges from '@/components/shareable/Badges.vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';

    onMounted(async () => {
        await fetchRoles(1);
    });

    const modal = useModalStore();
    const permission = useValidatePermissionStore();

    watch(() => modal.refetch, () => {
        fetchRoles();
    });

    const { roles, loading, fetchRoles, totalRecords, rows } = useRolesPermission();
    const { handlePageChange, handleFilterChange } = useInputControl(fetchRoles);

    const { 
        currentItemToDelete: currentRoleToDelete, 
        deleteItem: deleteRole, 
    } = useDelete('/v1/roles', fetchRoles, 'role');

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template> 
    <ContentHeader placeholder="Search Role" @filter-change="handleFilterChange" :title="'Admin'" :description="'Role Management'">
        <AddButton v-if="!loading" button-text="Add Category" :disabled="!permission.can('add')" @click="modal.onOpen('category')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('category')" label="Add Category" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/> -->
    </ContentHeader>
    <p v-if="!loading" class="mb-6 text-sm text-slate-600">
        {{ roles.length }} role<span v-if="roles.length !== 1">s</span>
    </p>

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
                    <div class="flex flex-wrap gap-1.5 w-1/2">
                        <Badges v-for="permission in slotProps.data.permissions" 
                                :key="permission" 
                                variant="gray" 
                                size="md">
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
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"
            template="CurrentPageReport FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink"
            currentPageReportTemplate="Showing {first}–{last} of {totalRecords} entries"
        />
    </div>
</template>