<script setup>
    import { useModalStore } from '@/stores/modal';
    import { onMounted, ref, computed } from 'vue';
    import DataTable from 'primevue/datatable';
    import Column from 'primevue/column';
    import Button from 'primevue/button';
    import Tag from 'primevue/tag';
    import api from '@/axios/api';

    import { useUser } from '@/composables/user';
    const { users, loading, fetchUsers } = useUser();

    import { useShowToast } from '@/composables/toast';
import LoadingSkeleton from '@/components/shareable/LoadingSkeleton.vue';
import EmptyState from '@/components/shareable/EmptyState.vue';
    const showToast = useShowToast();

    onMounted(async () => {
        await fetchUsers();
        console.log(users.value)
    });

    const userGobags = ref({});
    const modal = useModalStore();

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
    const tableBodyClass    = 'px-3 py-3 align-middle text-slate-800 md:px-4';
</script>

<template> 
    <section class="app-page mx-auto w-full max-w-7xl px-8 py-8">
        <div class="mb-6 flex items-center justify-between">
            <header class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">Admin</p>
                <h1 class="text-2xl font-extrabold text-slate-900">Users Management</h1>
            </header>
            <Button v-if="!loading" label="Add Users" icon="pi pi-plus"  class="bg-black! text-white! p-button-sm"/>
        </div>

        <LoadingSkeleton v-if="loading" :loading="loading" :rows="10" />
        <EmptyState v-else-if="users.length === 0"
                    title="No users yet."
                    description="Create your first user to get started."
        />
        
        <div v-else  class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
            <DataTable :value="users" stripedRows tableStyle="min-width: 50rem">
                <Column field="id"      header="ID"         :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 5rem"/>
                <Column field="name"    header="Name"       :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                    <template #body="slotProps">
                        <div>
                            <span class="font-semibold text-slate-700 block">{{ slotProps.data.name }}</span>
                            <span class="text-xs text-slate-500">{{ slotProps.data.position?.name || 'No position' }}</span>
                        </div>
                    </template>
                </Column>

                <Column field="email"   header="Email"      :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 15rem">
                    <template #body="slotProps">
                        <span class="text-slate-600">{{ slotProps.data.email }}</span>
                    </template>
                </Column>   

                <Column field="history" header="Gobag History" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                    <template #body="slotProps">
                        <button
                            v-if="slotProps.data.gobags"
                            @click="showUserGobags(slotProps.data?.id)"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-medium bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors cursor-pointer"
                        >
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                            View History
                        </button>
                        <span v-else class="inline-flex items-center gap-1 text-[11px] text-slate-400 italic">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/>
                            </svg>
                            No gobag submitted
                        </span>
                    </template>
                </Column>

                <Column header="Roles"  :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 12rem">
                    <template #body="slotProps">
                        <div class="flex flex-wrap gap-1.5">
                            <Tag v-for="role in slotProps.data.roles" 
                                :key="role" 
                                :value="role" 
                                severity="secondary" 
                                class="bg-slate-100 text-slate-600 font-medium px-2 py-0.5 text-xs"
                            />
                            <span v-if="!slotProps.data.roles?.length" class="text-xs text-slate-400 italic">No roles assigned</span>
                        </div>
                    </template>
                </Column>

                <Column header="Actions" :headerClass="tableHeaderClass" :bodyClass="tableBodyClass" style="width: 8rem">
                    <template #body="slotProps">
                        <div class="flex items-center gap-3">
                            <button title="Edit User">
                                <i class="pi pi-pencil text-sm"></i>
                            </button>
                            <button @click="" title="Delete User">
                                <i class="pi pi-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </section>
</template>