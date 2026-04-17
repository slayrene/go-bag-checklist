<script setup>
    import { computed } from 'vue'
    import { useModalStore } from '@/stores/modal'
    import { useDateConverter } from '@/composables/dateConverter'

    const props = defineProps({
        gobag: {
            type: Object,
            default: () => ({})
        }
    })

    const modal = useModalStore()
    const { dateConverter } = useDateConverter()

    const items = computed(() => {
        return Array.isArray(props.gobag?.items) 
                ? props.gobag.items 
                : []
    })
</script>

<template>
    <div class="fixed inset-0 z-100 bg-black/45 p-4 sm:p-6" @click.self="modal.onClose">
        <div class="mx-auto flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl">
            <header class="flex items-start justify-between gap-4 border-b border-stone-200 bg-stone-50 px-6 py-5">
                <div class="space-y-1">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">Validated Go Bag</p>
                    <h2 class="text-lg font-bold text-stone-900">Submission Details</h2>
                    <p class="text-xs text-stone-500">Full information for this specific go bag.</p>
                </div>
                <button type="button" aria-label="Close"
                    class="h-9 w-9 cursor-pointer rounded-full border border-stone-300 text-stone-500 transition hover:bg-stone-100 hover:text-stone-700"
                    @click="modal.onClose">
                    <i class="pi pi-times" style="font-size: 14px"></i>
                </button>
            </header>

            <section class="grid gap-3 border-b border-stone-200 bg-white px-6 py-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">Submitted By</p>
                    <p class="mt-1 truncate text-sm font-semibold text-stone-900">{{ props.gobag?.user?.name || 'Unknown User' }}</p>
                </div>
                <div class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">Division</p>
                    <p class="mt-1 truncate text-sm font-semibold text-stone-900">{{ props.gobag?.division?.name || props.gobag?.user?.division?.name || 'N/A' }}</p>
                </div>
                <div class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">Semester</p>
                    <p class="mt-1 truncate text-sm font-semibold text-stone-900">{{ props.gobag?.semester?.name || 'N/A' }}</p>
                </div>
                <div class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-stone-500">Submitted At</p>
                    <p class="mt-1 truncate text-sm font-semibold text-stone-900">{{ dateConverter(props.gobag?.created_at) }}</p>
                </div>
            </section>
            <section class="overflow-auto px-6 py-5">
                <table class="w-full min-w-190 border-collapse text-left">
                    <thead>
                        <tr class="border-b border-stone-300">
                            <th class="px-2 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-stone-500">Item</th>
                            <th class="px-2 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-stone-500">Initial</th>
                            <th class="px-2 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-stone-500">Current</th>
                            <th class="px-2 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-stone-500">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in items" :key="`validated-item-${index}`" class="border-b border-stone-100 align-top last:border-b-0">
                            <td class="px-2 py-3 text-sm font-medium text-stone-800">{{ item?.name || 'Unnamed Item' }}</td>
                            <td class="px-2 py-3 text-sm text-stone-600">{{ item?.initial ?? '-' }}</td>
                            <td class="px-2 py-3 text-sm text-stone-600">{{ item?.current ?? '-' }}</td>
                            <td class="max-w-70 px-2 py-3 text-sm text-stone-600">
                                <span class="line-clamp-2">{{ item?.remarks || 'No remarks' }}</span>
                            </td>
                        </tr>
                        <tr v-if="items.length === 0">
                            <td colspan="5" class="px-2 py-10 text-center text-sm text-stone-500">No checklist items found for this go bag.</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <footer class="flex justify-end border-t border-stone-200 bg-white px-6 py-4">
                <button type="button" @click="modal.onClose"
                    class="cursor-pointer rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-100">
                    Close
                </button>
            </footer>
        </div>
    </div>
</template>