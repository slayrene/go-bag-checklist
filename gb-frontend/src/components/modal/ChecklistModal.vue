<script setup>
    import { useModalStore } from '@/stores/modal';
    import { useDateConverter } from '@/composables/dateConverter';

    defineProps({
        goBag: {
            type: Object,
            default: () => ({})
        }
    });

    const dateConverter = useDateConverter();
    const modal = useModalStore();
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="rounded-xl w-full max-w-md bg-white shadow-lg flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between px-5 py-4 border-b">
                <div>
                    <p class="font-semibold text-sm">{{ goBag?.user.name }}</p>
                    <p class="text-xs text-stone-400">Submitted at: {{ dateConverter(goBag?.created_at) }}</p>
                </div>
                <button @click="modal.onClose" class="cursor-pointer text-stone-400 hover:text-stone-600">✕</button>
            </div>

            <div class="px-5 py-4 flex flex-col gap-3">
                <div
                    v-for="item in goBag?.items"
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
                            type="text"
                            placeholder="Remarks..."
                            class="w-full text-xs border border-stone-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-stone-300"
                        />
                        <div class="flex gap-2">
                            <button class="w-8 h-8 rounded-lg border border-gray-300 cursor-pointer text-sm">
                                ✓
                            </button>
                            <button class="w-8 h-8 rounded-lg border border-gray-300 cursor-pointer text-sm">
                                ✕
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex justify-end gap-2 px-5 py-4 border-t">
                <button @click="modal.onClose" class="cursor-pointer px-4 py-2 text-sm rounded-lg border border-stone-200 text-stone-500">
                    Cancel
                </button>
                <button class="cursor-pointer px-4 py-2 text-sm rounded-lg bg-stone-900 text-white">
                    Submit validation
                </button>
            </div>
        </div>
    </div>
</template>