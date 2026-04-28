<script setup>
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
    import AddButton from '@/components/shareable/AddButton.vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import { Button, Paginator } from 'primevue';
    import api from '@/axios/api';
    import { watch, onMounted, ref } from 'vue';
    import { useUser } from '@/composables/user';
    import { useModalStore } from '@/stores/modal';
    import { useDelete } from '@/composables/useDelete';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import EmptyField from '@/components/shareable/EmptyField.vue';
    import ActionButtons from '@/components/shareable/ActionButtons.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';
    import Badges from '@/components/shareable/Badges.vue';

    onMounted(async () => {
        await fetchUsers(1);
        console.log(users.value)
    });

    const { users, loading, fetchUsers, totalRecords, rows } = useUser();
    const modal = useModalStore();
    const permission = useValidatePermissionStore();
    const userGobags = ref({});
    const confirmationDialog = ref(null);
    const first = ref(0);

    const handlePageChange = (event) => {
        fetchUsers(event.page + 1);
    };

    const { 
        currentItemToDelete: currentUserToDelete, 
        deleteItem: deleteUser, 
        handleDeleteConfirm 
    } = useDelete('/v1/users', fetchUsers, 'user');

    // Watch for refetch trigger from modal
    watch(() => modal.refetch, async () => {
        await fetchUsers();
    });

    // FETCH USER'S GO BAG
    const showUserGobags = async (userId) => {
        try {
            const response = await api.get(`/v1/users/gobags/${userId}`);
            validateResponse(response);
        }
        catch (error) {
            console.log('Error fetching gobags');
        }
    }

    const validateResponse = (response) => {
        if (response.data?.success) {
            userGobags.value = response.data?.gobags;
            modal.onOpen('userGobags', response.data?.gobags);
        }
    }

    const tableHeaderClass  = 'bg-slate-50 px-3 py-3 text-xs font-bold tracking-[0.01em] text-slate-600 md:px-4';
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4 text-[13px]';
</script>

<template>
    <ContentHeader :title="'Admin'" :description="'Users Management'">
        <AddButton v-if="!loading" button-text="Add User" :disabled="!permission.can('add')" @click="modal.onOpen('user')"/>
        <!-- <Button v-if="!loading" @click="modal.onOpen('user')" label="Add User" icon="pi pi-plus" class="bg-black! text-white! p-button-sm"/> -->
    </ContentHeader>
    <LoadingSkeleton v-if="loading" :loading="loading" :rows="10" />
    <EmptyState v-else-if="users.length === 0"
                title="No users yet."
                description="Create your first user to get started."
    />

    <div v-else class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <DataTable :value="users" stripedRows tableStyle="min-width: 50rem">
            <Column field="id" header="ID" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 3rem"/>
            <Column field="name" header="Name" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                <template #body="slotProps">
                    <div>
                        <span class="font-semibold text-slate-700 block">{{ slotProps.data.name }}</span>
                        <span class="text-xs text-slate-500">{{ slotProps.data.position?.name || 'No position' }}</span>
                    </div>
                </template>
            </Column>

            <Column field="email" header="Email" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <span class="text-slate-600">{{ slotProps.data.email }}</span>
                </template>
            </Column>

            <Column header="Division" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <div class="flex flex-wrap gap-1.5">
                        <Badges v-if="slotProps.data.division" variant="blue" size="md">
                            {{ slotProps.data.division.code }}
                        </Badges>
                        <EmptyField v-else>No division assigned</EmptyField>
                    </div>
                </template>
            </Column>
            <Column header="Roles"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                <template #body="slotProps">
                    <div class="flex flex-wrap gap-1.5">
                        <Badges v-for="role in slotProps.data.roles" :key="role" variant="emerald" size="md">
                            {{ role }}
                        </Badges>
                        <EmptyField v-if="!slotProps.data.roles?.length">No roles assigned</EmptyField>
                    </div>
                </template>
            </Column>
            <Column field="history" header="Gobag History" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                <template #body="slotProps">    
                    <Badges v-if="slotProps.data.gobags" variant="blue" size="md" shape="minimal"
                            @click="showUserGobags(slotProps.data?.id)" class="cursor-pointer hover:scale-101 transition-transform flex items-center">
                        <i class="pi pi-history text-xs! mr-1 leading-none"></i>
                        View History
                    </Badges>
                    <EmptyField v-else>No gobag submitted</EmptyField>
                </template>
            </Column>

            <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                <template #body="slotProps">
                    <ActionButtons
                        :data="slotProps.data"
                        @edit="modal.onOpen('user', slotProps.data)"
                        @delete="deleteUser(slotProps.data, confirmationDialog)"
                    />
                </template>
            </Column>
        </DataTable>
        <Paginator
            v-model:first="first"
            :first="first"
            :rows="rows"
            :totalRecords="totalRecords"
            @page="handlePageChange"></Paginator>
    </div>

    <ConfirmationDialog
        ref="confirmationDialog"
        message="Are you sure you want to delete this user?"
        header="Confirm Delete"
        @accept="handleDeleteConfirm"
    />
</template>