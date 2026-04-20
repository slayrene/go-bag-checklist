<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useDateConverter } from '@/composables/dateConverter';
    import { useShowToast } from '@/composables/toast'
    import api from '@/axios/api';
    import { computed } from 'vue';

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

    // MODAL STORE
    const modal = useModalStore();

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

    /**
     * SEND PUT REQUEST TO BACKEND 
     * TO VALIDATE THE GOBAG 
     **/ 
    const handleValidation = async() => {
        try {
            const payload = processPayload();
            const response = await api.put(`/v1/gobags/validate/${props.gobag?.id}`, payload);

            validateResponse(response);
        }
        catch (error) {
            const err = error.response?.data;

            showToast('error', err?.message || error.message || 'Request failed.');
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
        <div class="rounded-xl w-full max-w-md bg-white shadow-lg flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between px-5 py-4 border-b">
                <div>
                    <p class="font-semibold text-sm">{{ gobag?.user.name }}</p>
                    <p class="text-xs text-stone-400">Submitted at: {{ dateConverter(gobag?.created_at) }}</p>
                </div>
                <button @click="modal.onClose" class="cursor-pointer text-stone-400 hover:text-stone-600">✕</button>
            </div>

            <div class="px-5 py-4 flex flex-col gap-3">
                <div class="flex gap-2 justify-end">
                    <button @click="checkAll"
                            class="px-3 py-1.5 text-xs rounded-lg border border-green-400 text-green-500 cursor-pointer hover:bg-green-50">
                        ✓ All
                    </button>
                    <button 
                            @click="xAll"
                            class="px-3 py-1.5 text-xs rounded-lg border border-red-400 text-red-500 cursor-pointer hover:bg-red-50">
                        X All
                    </button>
                </div>

                <div
                    v-for="(item, index) in gobag?.items"
                    :key="item.id"
                    class="bg-stone-50 rounded-lg p-3"
                >
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <p class="text-sm font-medium">{{ item?.name }}</p>
                            <div class="flex gap-2 text-xs text-stone-400">
                                <p>Initial: {{ item?.initial }}</p>
                                <p>Current: {{ item?.current }}</p>
                                <p>Remarks: <span :class="{ 'italic': !item?.remarks }">{{ item?.remarks ?? 'None' }}</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <input
                            v-model="item.div_rep_remarks"
                            type="text"
                            placeholder="Remarks..."
                            class="w-full text-xs border border-stone-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-stone-300"
                        />
                        <div class="flex gap-2">
                            <button @click="checkItem(index)" 
                                    :class="item?.is_checked === true ? 'border-green-400': ''"
                                    class="w-8 h-8 rounded-lg border-2 border-gray-300 cursor-pointer text-sm">
                                ✓
                            </button>
                            <button @click="xItem(index)" 
                                    :class="item?.is_checked === false ? 'border-red-400': ''"
                                    class="w-8 h-8 rounded-lg border-2 border-gray-300 cursor-pointer text-sm">
                                ✕
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex justify-end gap-2 px-5 py-4 border-t">
                <p v-if="!isAllValidated" class="text-xs text-red-400 self-center">
                    Please check or x all items before submitting.
                </p>
                <button @click="modal.onClose" class="cursor-pointer px-4 py-2 text-sm rounded-lg border border-stone-200 text-stone-500">
                    Cancel
                </button>
                <button 
                    @click="handleValidation" 
                    :disabled="!isAllValidated"
                    :class="!isAllValidated ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                    class="px-4 py-2 text-sm rounded-lg bg-stone-900 text-white">
                    Submit
                </button>
            </div>
        </div>
    </div>
</template>