<script setup>
    import api from '@/axios/api';
    import { onMounted, ref, watch } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import Tag from 'primevue/tag';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    const confirmationDialog = ref(null);

    import { useModalStore } from '@/stores/modal';
    const modal = useModalStore();

    import { useRolesPermission } from '@/composables/rolespermission';
    const { roles, loading, fetchRoles } = useRolesPermission();

    import { useShowToast } from '@/composables/toast';
    const showToast = useShowToast();

    const currentRoleToDelete = ref(null);

    onMounted(async () => {
        await fetchRoles();
    });

    watch(() => modal.refetch, () => {
        fetchRoles();
    });

    const deleteRole = (role) => {
        currentRoleToDelete.value = role;
        confirmationDialog.value.showConfirm(`Are you sure you want to delete the role "${role.name}"?`);
    };

    const handleDeleteConfirm = async () => {
        if (!currentRoleToDelete.value) {
            showToast('error', 'No role selected for deletion.');
            return false; 
        }
        
        try {
            await api.delete(`/v1/roles/${currentRoleToDelete.value.id}`);
            await fetchRoles();
            showToast('success', `Role "${currentRoleToDelete.value.name}" deleted successfully.`);
        } catch (error) {
            console.error('Error deleting role:', error);
            showToast('error', error.response?.data?.message || 'Failed to delete role.');
        } finally {
            currentRoleToDelete.value = null;
        }
    };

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
            <Button v-if="!loading" label="Add Role" icon="pi pi-plus" @click="modal.onOpen('role', {})" class="bg-black! text-white! p-button-sm"/>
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
                        <div class="flex items-center gap-3">
                            <button @click="modal.onOpen('role', slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                                    title="Edit Role">
                                <i class="pi pi-pencil text-sm"></i>
                            </button>
                            <button @click="deleteRole(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                                    title="Delete Role">
                                <i class="pi pi-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>

        <ConfirmationDialog 
            ref="confirmationDialog"
            message="Are you sure you want to delete this role?"
            header="Confirm Delete"
            @accept="handleDeleteConfirm"
        />
    </section>
</template>