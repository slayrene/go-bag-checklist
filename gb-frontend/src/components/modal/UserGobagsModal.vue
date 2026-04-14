<script setup>
    import { computed } from 'vue';
    import { useModalStore } from '@/stores/modal';

    const props = defineProps({
        gobags: {
            type: Array,
            default: () => []
        }
    });

    const modal = useModalStore();
    const bagCount = computed(() => props.gobags.length);
</script>

<template>
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
        @click="modal.onClose"
    >
        <div class="rounded-xl w-full max-w-md bg-white shadow-lg flex flex-col max-h-[90vh]">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h2 class="text-[17px] font-medium text-gray-900 leading-none">Gobags History</h2>
                    <p class="text-[13px] text-gray-400 mt-1">Total Submitted {{ bagCount }}</p>
                </div>
                <button
                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:text-gray-600 hover:border-gray-300 transition-colors"
                    @click="modal.onClose"
                >
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <!-- List -->
            <div class="overflow-y-auto flex-1 p-4 flex flex-col gap-2.5">

                <!-- Empty state -->
                <div v-if="!gobags.length" class="flex flex-col items-center justify-center py-12 text-center">
                    <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center mb-3">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>
                    <p class="text-[14px] font-medium text-gray-700">No gobags yet</p>
                    <p class="text-[13px] text-gray-400 mt-1">Create your first bag to get started.</p>
                </div>

                <!-- Gobag row -->
                <div
                    v-for="gobag in gobags"
                    :key="gobag.id"
                    class="flex items-center gap-3 rounded-xl border border-gray-100 px-4 py-3.5 hover:border-gray-200 transition-colors cursor-pointer"
                >
                    <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p v-for="item in gobag.items" :key="item.id" class="text-[14px] font-medium text-gray-900 truncate">
                            {{ item.name }}
                        </p>
                        <p class="text-[12px] text-gray-400 mt-0.5">
                            {{ gobag.item_count ?? 0 }} item{{ (gobag.item_count ?? 0) !== 1 ? 's' : '' }}
                        </p>
                    </div>

                    <span
                        class="shrink-0 mt-0.5 rounded px-2.5 py-1 text-[9px] font-semibold uppercase tracking-widest border"
                        :class="gobag.semester === 'First Semester'
                            ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                            : 'bg-amber-50 text-amber-800 border-amber-200'">
                        {{ gobag.semester }}
                    </span>
                </div>

            </div>
        </div>
    </div>
</template>