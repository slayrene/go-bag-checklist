<script setup>
    import api from '@/axios/api';
    import { onMounted, ref, computed } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import Dialog from 'primevue/dialog';
    import InputText from 'primevue/inputtext';
    import Tag from 'primevue/tag';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    const confirmationDialog = ref(null);

    import { useRolesPermission } from '@/composables/rolespermission';
    const { roles, permissions, loading, fetchRoles, fetchPermissions } = useRolesPermission();

    import { useShowToast } from '@/composables/toast';
    const showToast = useShowToast();

    const currentRoleToDelete = ref(null);
    const isSubmitting = ref(false);
    const formError = ref('');
    const isDialogVisible = ref(false);
    const dialogMode = ref('create');
    const editingRoleId = ref(null);

    const form = ref({
        name: '',
        permission_id: []
    });

    const resetForm = () => {
        form.value = {
            name: '',
            permission_id: []
        };
        formError.value = '';
    };

    const openCreateDialog = () => {
        dialogMode.value = 'create';
        editingRoleId.value = null;
        resetForm();
        isDialogVisible.value = true;
    };

    const openEditDialog = (role) => {
        dialogMode.value = 'edit';
        editingRoleId.value = role.id;
        form.value = {
            name: role.name,
            permission_id: role.permissions?.map((p) => p.id)
        };
        formError.value = '';
        isDialogVisible.value = true;
    };

    const closeDialog = () => {
        isDialogVisible.value = false;
        resetForm();
    };

    const saveRole = async () => {
        if (!form.value.name.trim()) {
            showToast('error', 'Role name is required.');
            return;
        }

        isSubmitting.value = true;
        formError.value = '';

        const payload = {
            name: form.value.name.trim(),
            permission_id: form.value.permission_id
        };

        try {
            if (dialogMode.value === 'create') {
                await api.post('/v1/roles', payload);
                showToast('success', `Role "${form.value.name}" created successfully.`);
            } else {
                await api.put(`/v1/roles/${editingRoleId.value}`, payload);
                showToast('success', `Role "${form.value.name}" updated successfully.`);
            }
            closeDialog();
            await fetchRoles();
        } catch (error) {
            formError.value = error.response?.data?.message || 'Failed to save role.';
            showToast('error', formError.value);

        } finally {
            isSubmitting.value = false;
        }
    };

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

    onMounted(async () => {
        await fetchRoles();
        await fetchPermissions();
    });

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
            <Button v-if="!loading" label="Add Role" icon="pi pi-plus" @click="openCreateDialog" class="bg-black! text-white! p-button-sm"/>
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
                            <button @click="openEditDialog(slotProps.data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" title="Edit Role">
                                <i class="pi pi-pencil text-sm"></i>
                            </button>
                            <button @click="deleteRole(slotProps.data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" title="Delete Role">
                                <i class="pi pi-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>

        <Dialog v-model:visible="isDialogVisible" modal
                :style="{ width: '32rem' }"
                contentClass="bg-white rounded-2xl"
                @hide="closeDialog">
            <template #header>
                <div class="text-lg font-bold text-slate-900">
                    {{ dialogMode === 'create' ? 'Create New Role' : 'Edit Role' }}
                </div>
            </template>
            <div class="flex flex-col gap-6 pt-2">
                <div class="flex flex-col gap-2">
                    <label for="role_name" class="text-sm font-bold text-slate-700">Role Name</label>
                    <InputText id="role_name" type="text"
                                v-model="form.name"
                                class="w-full"
                                placeholder="e.g. Personnel"
                                autofocus/>
                </div>

                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between px-1">
                        <label class="text-sm font-bold text-slate-700">Assign Permissions</label>
                        <span class="text-[11px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                            {{ form.permission_id.length }} selected
                        </span>
                    </div>
                   
                    <div class="overflow-y-auto rounded-xl border border-slate-200 bg-slate-50/50 p-1.5 shadow-inner">
                        <div class="grid grid-cols-1 gap-1">
                            <label v-for="permission in permissions" :key="permission.id"
                                class="group flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition-all">
                                <input v-model="form.permission_id" type="checkbox" :value="permission.id"
                                    class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500 transition-all cursor-pointer"/>
                                <span class="text-sm text-slate-600 group-hover:text-slate-900 transition-colors">
                                    {{ permission.name }}
                                </span>
                            </label>
                            <div v-if="!permissions.length" class="p-8 text-center">
                                <p class="text-xs text-slate-400">No permissions available to assign.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 -translate-y-2">
                    <div v-if="formError" class="flex items-start gap-3 rounded-lg bg-red-50 p-3 text-xs text-red-700 border border-red-100">
                        <i class="pi pi-exclamation-circle mt-0.5"></i>
                        <span>{{ formError }}</span>
                    </div>
                </transition>
            </div>

            <template #footer>
                <div class="flex justify-end gap-3">
                    <Button label="Cancel" severity="secondary" outlined @click="closeDialog"
                        class="p-button-sm px-6 py-2"/>
                    <Button :label="dialogMode === 'create' ? 'Create Role' : 'Update Role'"
                        :loading="isSubmitting"
                        @click="saveRole"
                        severity="primary"
                        class="p-button-sm px-6 py-2"/>
                </div>
            </template>
        </Dialog>

        <ConfirmationDialog 
            ref="confirmationDialog"
            message="Are you sure you want to delete this role?"
            header="Confirm Delete"
            @accept="handleDeleteConfirm"
        />
    </section>
</template>