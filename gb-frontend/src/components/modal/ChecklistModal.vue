<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useDateConverter } from '@/composables/dateConverter';
    import { useShowToast } from '@/composables/toast'
    import api from '@/axios/api';
    import { computed, ref } from 'vue';
    import { useConfirmDialog } from '@/composables/confirmation';

    const props = defineProps({
        gobag: {
            type: Object,
            default: () => ({})
        }
    });

    // CHECKS IF ALL ITEMS HAVE BEEN CHECKED OR X
    const isAllValidated = computed(() => {
        const items = props.gobag?.items;

        if (!Array.isArray(items) || items.length === 0) {
            return false;
        }

        return items.every(item => item?.is_checked === true || item?.is_checked === false);
    });

    // COMPOSABLE
    const { dateConverter } = useDateConverter();
    const showToast = useShowToast();
    const { showConfirm } = useConfirmDialog();

    // MODAL STORE
    const modal = useModalStore();

    // STATE
    const isValidating = ref(false);

    // CHECKS ALL THE ITEM
    const checkAll = () => {
        props.gobag.items.forEach((item, index) => {
          checkItem(index);
        });
    }

    // HANDLE CHECK BUTTON
    const checkItem = (index) => {
        if (! props.gobag.items[index]) return;

        props.gobag.items[index].is_checked = true;
    }

    // X ALL THE ITEM
    const xAll = () => {
        props.gobag.items.forEach((item, index) => {
           xItem(index);
        });
    }

    // HANDLE X BUTTON
    const xItem = (index) => {
        if (! props.gobag.items[index]) return;

        props.gobag.items[index].is_checked = false;
    }

    // CLEAR ALL THE ITEM
    const clearAll = () => {
        props.gobag.items.forEach((item, index) => {
            clearItem(index);
        });
    }

    // HANDLE CLEAR BUTTON
    const clearItem = (index) => {
        if (! props.gobag.items[index]) return;

        props.gobag.items[index].is_checked = '';
    }

    /**
     * SEND PUT REQUEST TO BACKEND 
     * TO VALIDATE THE GOBAG 
     **/ 
    const handleValidation = async () => {
        if (isValidating.value) return;
        
        await showConfirm({
            message: 'Are you sure you want to validate this go bag?',
            acceptLabel: 'Validate Gobag',
            acceptSeverity: 'success',
            onAccept: async () => {
                await performValidation();
            },
            onReject: () => {
                showToast('info', 'Validation cancelled.');
            }
        });
    }

    const performValidation = async() => {
        isValidating.value = true;
        try {
            const payload = processPayload();
            const response = await api.put(`/v1/gobags/validate/${props.gobag?.id}`, payload);

            validateResponse(response);
        }
        catch (error) {
            const err = error.response?.data;

            showToast('error', err?.message || error.message || 'Request failed.');
        }
        finally {
            isValidating.value = false;
        }
    }

    /**
     * ITERATATES THROUGH ITEMS 
     * THEN RETURN A FINAL PAYLOAD
     **/ 
    const processPayload = () => {
        const payload = {
            is_checked: [],
            div_rep_remarks: []
        };
        
        props.gobag.items.forEach((item, index) => {
            payload.is_checked[index] = item.is_checked;
            payload.div_rep_remarks[index] = item.div_rep_remarks ?? null;
        });

        return payload;
    }

    const validateResponse = (response) => {
        if (response.data?.success) {
            showToast('success', response.data?.message);
            modal.refetch++;
            modal.onClose();
        }
    }
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="rounded-xl w-full max-w-3xl bg-white shadow-2xl flex flex-col max-h-[95vh] dark:bg-slate-900 dark:text-slate-100">
            <div class="flex items-start justify-between px-6 py-4 border-b border-slate-200 bg-linear-to-r from-slate-50 to-white dark:border-slate-700 dark:from-slate-900 dark:to-slate-900">
                <div class="flex-1">
                    <p class="font-bold text-lg text-slate-900 dark:text-slate-100">{{ gobag?.user.name }}</p>
                    <p class="text-sm text-slate-500 mt-1 dark:text-slate-400">
                        <i class="pi pi-calendar text-xs mr-1"></i>
                        Submitted: {{ dateConverter(gobag?.created_at) }}
                    </p>
                    <p class="text-sm text-slate-500 mt-0.5 dark:text-slate-400">
                        <i class="pi pi-briefcase text-xs mr-1"></i>
                        {{ gobag?.user?.division?.code }} • {{ gobag?.items?.length || 0 }} items
                    </p>
                </div>
                <button @click="modal.onClose" class="cursor-pointer text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800 w-8 h-8 flex items-center justify-center rounded-lg">
                    <i class="pi pi-times text-lg"></i>
                </button>
            </div>

            <div class="flex gap-2 px-6 py-1.5 border-b border-slate-200 bg-slate-50 justify-end">
                <button @click="clearAll"
                        class="px-4 py-1 text-xs flex items-center font-medium rounded-lg border border-gray-300 text-gray-700 bg-gray-50 hover:bg-gray-100 cursor-pointer transition-colors">
                    <i class="pi pi-trash text-xs mr-1.5"></i>Clear All
                </button>
                <button @click="checkAll"
                        class="px-4 py-1 text-xs flex items-center font-medium rounded-lg border border-green-300 text-green-700 bg-green-50 hover:bg-green-100 cursor-pointer">
                    <i class="pi pi-check text-xs mr-1.5"></i>Check All
                </button>
                <button @click="xAll"
                        class="px-4 py-1 text-xs font-medium flex items-center rounded-lg border border-red-300 text-red-700 bg-red-50 hover:bg-red-100 cursor-pointer">
                    <i class="pi pi-times text-xs mr-1.5"></i>Reject All
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-4 space-y-3">
                <div v-for="(item, index) in gobag?.items" :key="item.id"
                    class="border border-slate-200 rounded-xl p-4 bg-white hover:bg-slate-50 hover:border-slate-300 transition-all">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ item?.name }}</p>
                            <div class="flex items-center gap-3 mt-2 text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1">
                                    <span class="text-slate-500">Initial:</span>
                                    <span class="font-semibold text-slate-800">{{ item?.initial }}</span>
                                </span>
                                <span class="text-slate-300">•</span>
                                <span class="inline-flex items-center gap-1">
                                    <span class="text-slate-500">Current:</span>
                                    <span class="font-semibold" :class="
                                        item?.current < item?.initial ? 'text-amber-600' :
                                        item?.current == 0 ? 'text-red-600' :
                                        'text-green-600'
                                    ">{{ item?.current }}</span>
                                </span>
                            </div>
                        </div>
                        <div class="shrink-0">
                            <span v-if="item?.is_checked === true" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 border border-green-200">
                                <i class="pi pi-check-circle text-sm"></i>Approved
                            </span>
                            <span v-else-if="item?.is_checked === false" class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700 border border-red-200">
                                <i class="pi pi-times-circle text-sm"></i>Rejected
                            </span>
                            <span v-else class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                <i class="pi pi-ellipsis-h text-sm"></i>Pending
                            </span>
                        </div>
                    </div>


                    <div class="mb-4 pt-3 border-t border-slate-200 flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2 flex items-center">
                                <i class="pi pi-comment text-sm mr-1.5"></i>Personnel Remarks
                            </p>
                            <p v-if="item?.remarks" class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed bg-blue-50 dark:bg-blue-900 dark:border-l-4 border-blue-400 px-3 py-2.5 rounded-r-lg italic">
                                "{{ item?.remarks }}"
                            </p>
                            <p v-else class="text-xs text-slate-500 italic ml-2">No remarks provided</p>
                        </div>
                        <div class="flex gap-2 justify-end">
                            <button @click="checkItem(index)"
                                    :class="item?.is_checked === true ? 'ring-2 ring-green-400 bg-green-50' : 'hover:bg-slate-100'"
                                    class="flex items-center justify-center w-10 h-10 rounded-lg border-2 border-slate-300 cursor-pointer text-lg font-bold text-green-600 transition-all">
                                <i class="pi pi-check text-lg"></i>
                            </button>
                            <button @click="xItem(index)"
                                    :class="item?.is_checked === false ? 'ring-2 ring-red-400 bg-red-50' : 'hover:bg-slate-100'"
                                    class="flex items-center justify-center w-10 h-10 rounded-lg border-2 border-slate-300 cursor-pointer text-lg font-bold text-red-600 transition-all">
                                <i class="pi pi-times text-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-2">
                            <i class="pi pi-edit text-sm mr-1.5"></i>Your Remarks
                        </p>
                        <input 
                            v-model="item.div_rep_remarks"
                            type="text"
                            placeholder="Add your remarks..."
                            class="w-full text-xs border border-slate-300 rounded-lg px-3 py-2.5 bg-slate-50"
                        />
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50 rounded-b-xl">
                <p v-if="!isAllValidated" class="text-xs text-red-600 font-medium flex items-center">
                    <i class="pi pi-exclamation-circle text-xs mr-1"></i>
                    Please check or reject all items before submitting.
                </p>
                <div class="flex gap-2 ml-auto">
                    <button @click="modal.onClose" class="cursor-pointer px-4 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition-colors">
                        Cancel
                    </button>
                    <button
                        @click="handleValidation"
                        :disabled="!isAllValidated"
                        :class="!isAllValidated ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:bg-slate-800'"
                        class="px-6 py-2 text-sm font-medium rounded-lg bg-slate-900 text-white transition-colors">
                        <i class="pi pi-check text-sm mr-1.5"></i>
                        Submit Validation
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>