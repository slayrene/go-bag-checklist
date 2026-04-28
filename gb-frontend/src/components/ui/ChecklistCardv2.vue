<script setup> 
    import { useModalStore } from '@/stores/modal'
    import { useDateConverter } from '@/composables/dateConverter';
    const modal = useModalStore();

    defineProps({
        validatedGobags: {
            type: Array,
            default: () => []
        }
    })

    const { dateConverter }  = useDateConverter();
</script>
<template>
    <article v-for="(gobag, index) in validatedGobags"
            :key="`validated-checklist-${index}`"
            @click="modal.onOpen('validatedGobag', gobag)"
            class="cursor-pointer hover:scale-102 rounded-xl border border-stone-200 bg-white overflow-hidden shadow-sm">
        <header class="flex items-center justify-between gap-3 px-4 py-3 bg-stone-50 border-b border-stone-200">
            <div class="min-w-0">
                <p class="truncate text-[13px] font-semibold text-stone-900">
                    {{ gobag?.user?.name || 'Unknown User' }}
                </p>
                <p class="mt-0.5 text-[10px] text-stone-400">
                    {{ gobag?.semester?.name || 'N/A Semester' }} · {{ dateConverter(gobag?.created_at) }}
                </p>
            </div>
            <span class="shrink-0 rounded px-2 py-1 text-[10px] font-medium bg-green-50 text-green-700 border border-green-200">
                Validated
            </span>
        </header>

        <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-stone-200">
            <th class="px-4 py-2 text-[10px] font-medium uppercase tracking-wider text-stone-400">Item</th>
            <th class="px-3 py-2 text-[10px] font-medium uppercase tracking-wider text-stone-400 text-center">Init</th>
            <th class="px-3 py-2 text-[10px] font-medium uppercase tracking-wider text-stone-400 text-center">Curr</th>
            <th class="px-4 py-2 text-[10px] font-medium uppercase tracking-wider text-stone-400 text-right">Remarks</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="(item, itemIndex) in gobag?.items"
                :key="`validated-item-${index}-${itemIndex}`"
                class="border-b border-stone-100 last:border-b-0">
            <td class="px-4 py-2">
                <div class="flex items-center gap-2">
                    <span
                        class="shrink-0 w-1.5 h-1.5 rounded-full"
                        :class="item?.is_checked ? 'bg-green-500' : 'bg-red-400'"/>
                    <span class="text-[12px] text-stone-800 truncate max-w-30">{{ item?.name }}</span>
                </div>
            </td>
            <td class="px-3 py-2 text-center text-[11px] text-stone-400">
                {{ item?.initial ?? '—' }}
            </td>
            <td class="px-3 py-2 text-center text-[11px] text-stone-400">
                {{ item?.current ?? '—' }}
            </td>
            <td class="px-4 py-2 text-right text-[11px] text-stone-400 max-w-20 truncate">
                {{ item?.remarks || '—' }}
            </td>
            </tr>
        </tbody>
        </table>
    </article>
</template>