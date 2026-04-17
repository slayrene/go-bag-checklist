<script setup>
    import api from '@/axios/api';
    import UserLayout from '@/components/layout/UserLayout.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue';
    import { Button } from 'primevue';
    import { useDateConverter } from '@/composables/dateConverter';
    import { useGetInitial } from '@/composables/getInitial';
    import { useShowToast } from '@/composables/toast';
    import { useModalStore } from '@/stores/modal';
    import { onMounted, ref, watch } from 'vue';

    onMounted(async () => {
        await fetchUser();
    });

    // COMPOSABLES
    const { dateConverter } = useDateConverter();
    const getInitial    = useGetInitial();
    const toast = useShowToast();
    const modal = useModalStore();

    // REACTIVE VARIABLES
    const gobags = ref([]);
    const user = ref([]);
    const isLoading = ref(true);
    const confirmationDialog = ref(null);
    const currentGobagToDelete = ref(null);
        
    /**
     * THIS LISTENS TO EVERY CHANGES
     * OF MODAL STATE/PROPERTY "refetch"
     * IF IT CHANGED, THEN CALL fetchGobag()
     * TO REFETCH THE DATA (REFRESH THE PAGE)
     **/
    watch(() => modal.refetch, () => {
        if (user.value?.id) {
            fetchGobag(user.value.id);
        }
    });
    
    const fetchUser = async () => {
        try {
            const response = await api.get('/v1/auth/me');
            processUserResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
    };

    const fetchGobag = async (id) => {
        try {
            const response = await api.get(`/v1/gobags/user/${id}`);
            processGobagResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
        finally {
            isLoading.value = false;
        }
    };

    const handleDelete = (gobag) => {
        currentGobagToDelete.value = gobag;
        confirmationDialog.value?.showConfirm('Are you sure you want to delete this go-bag?');
    };

    const handleDeleteConfirm = async () => {
        if (!currentGobagToDelete.value?.id) {
            return;
        }

        try {
            const response = await api.delete(`/v1/gobags/${currentGobagToDelete.value.id}`);
            processDeleteResponse(response);
        }
        catch (error) {
            toast('error', error.response?.data?.message || 'Failed to delete go-bag.');
        }
        finally {
            currentGobagToDelete.value = null;
        }
    };

    const processUserResponse = (response) => {
        if (response.data?.success) {
            user.value = response.data?.user;
            fetchGobag(user.value.id);
        }
    };

    const processGobagResponse = (response) => {
        if (response.data?.success) {
            gobags.value = Array.isArray(response.data?.gobags.data)
                ? response.data.gobags.data
                : [];
        }
    };

    const processDeleteResponse = (response) => {
        if (response.data?.success) {
            toast('success', response.data?.message);
            modal.refetch++;
        }
    };
</script>

<template>
    <PendingSkeleton v-if="isLoading"/>

    <UserLayout v-else>
        <EmptyState
            v-if="gobags.length === 0"
            title="No pending checklist yet."
            description="All go bags are currently up to date."
        />

        <div v-else class="grid gap-4 md:grid-cols-3">
            <article
                v-for="(gobag, index) in gobags"
                :key="`pending-checklist-${index}`"
                class="rounded-2xl border border-stone-200 bg-stone-50 overflow-hidden"
            >
                <!-- Header -->
                <header class="flex items-start justify-between gap-3 px-5 py-4 border-b border-stone-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-11 w-11 shrink-0 rounded-full bg-green-50 border border-green-200 flex items-center justify-center text-xs font-medium text-green-800 tracking-wide">
                            {{ getInitial(user?.name) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-[15px] font-semibold text-stone-900 tracking-tight" style="font-family: Georgia, serif;">
                                {{ user?.name }}
                            </p>
                            <p class="mt-0.5 text-[10px] font-medium uppercase tracking-widest text-stone-400">
                                {{ dateConverter(gobag?.created_at) }}
                            </p>
                        </div>
                    </div>

                    <!-- Right side: badge + action buttons -->
                    <div class="shrink-0 flex flex-col items-end gap-2 mt-0.5">
                        <span
                            class="rounded px-2.5 py-1 text-[9px] font-semibold uppercase tracking-widest border"
                            :class="gobag?.semester?.name === 'First Semester'
                                ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                                : 'bg-amber-50 text-amber-800 border-amber-200'"
                        >
                            {{ gobag?.semester?.name }}
                        </span>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-1.5">
                            <span :class="gobag?.status == 'validated' ? 'cursor-not-allowed' : ''">
                                <Button 
                                    @click="modal.onOpen('updateGobagHistory', gobag)"
                                    :disabled="gobag?.status == 'validated'"
                                    :class="gobag?.status == 'validated' ? 'pointer-events-none' : ''"
                                    class="p-button-rounded p-button-text p-button-sm"
                                    icon="pi pi-pencil" 
                                />
                            </span>
                            <span :class="gobag?.status == 'validated' ? 'cursor-not-allowed' : ''">
                                <Button 
                                    @click="handleDelete(gobag)"
                                    :disabled="gobag?.status == 'validated'"
                                    :class="gobag?.status == 'validated' ? 'pointer-events-none' : ''"
                                    class="p-button-rounded p-button-text p-button-danger p-button-sm"
                                    icon="pi pi-trash" 
                                />
                            </span>
                        </div>
                    </div>
                </header>

                <!-- Body -->
                <div class="px-5 py-4 space-y-3">
                    <!-- Section meta -->
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-semibold uppercase tracking-[0.14em] text-stone-400">
                            {{ gobag?.status == 'submitted' ? 'Pending Items' : 'Validated Items' }}
                        </span>
                        <span class="rounded px-2 py-0.5 text-[10px] font-medium text-stone-500 bg-stone-100">
                            {{ gobag?.items?.length ?? 0 }} total
                        </span>
                    </div>

                    <!-- Column labels -->
                    <div class="grid grid-cols-[1fr_56px_56px_80px] pl-9 pr-3 text-[9px] font-semibold uppercase tracking-[0.12em] text-stone-400">
                        <span>Item</span>
                        <span class="text-center">Initial</span>
                        <span class="text-center">Current</span>
                        <span class="text-center">Remarks</span>
                    </div>

                    <!-- Item rows -->
                    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden divide-y divide-stone-100">
                        <div
                            v-for="(item, itemIndex) in gobag?.items"
                            :key="`pending-item-${index}-${itemIndex}`"
                            class="relative grid grid-cols-[1fr_56px_56px_56px] items-center pl-9 pr-3 py-3 transition-colors hover:bg-stone-50"
                        >
                            <!-- Status dot -->
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 h-1.5 w-1.5 rounded-full bg-emerald-400"></span>

                            <span class="text-[13px] text-stone-800 leading-snug pr-2">{{ item?.name }}</span>
                            <span class="text-center text-[13px] font-medium text-stone-700">{{ item?.initial ?? '—' }}</span>
                            <span class="text-center text-[13px] font-medium text-stone-700">{{ item?.current ?? '—' }}</span>
                            <div class="flex justify-center">
                                <span :class="!item?.remarks ? 'italic' : ''" class="inline-flex items-center px-6 py-4 justify-center w-8 h-6 rounded border border-stone-200 bg-stone-50 text-[11px] font-medium text-stone-500">
                                    {{ item?.remarks ?? 'None' }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </article>
        </div>

        <ConfirmationDialog
            ref="confirmationDialog"
            message="Are you sure you want to delete this go-bag?"
            header="Confirm Delete"
            @accept="handleDeleteConfirm"
        />
    </UserLayout>
</template>