<script setup>
    import { useModalStore } from '@/stores/modal'
    import { useDateConverter } from '@/composables/dateConverter';
    import { Button } from 'primevue';

    defineProps({
        gobags: {
            type: Array,
            default: () => []
        },
        openOnClick: {
            type: Boolean,
            default: false
        },
        withActions: {
            type: Boolean,
            default: false
        }
    })

    const emit = defineEmits(['edit', 'delete'])
    const modal = useModalStore();
    const { dateConverter } = useDateConverter();

    const getInitial = (name) => {
        if (!name) return '?'

        const parts = name.trim().split(' ')
        
        return parts.length >= 2
            ? (parts[0][0] + parts[1][0]).toUpperCase()
            : parts[0][0].toUpperCase()
    }
</script>

<template>
    <article
        v-for="(gobag, index) in gobags"
        :key="`pending-checklist-${index}`"
        @click="openOnClick && modal.onOpen('checklist', gobag)"
        class="rounded-2xl border border-stone-200 bg-stone-50 overflow-hidden transition duration-200"
        :class="openOnClick ? 'cursor-pointer hover:-translate-y-0.5 hover:shadow-lg' : 'cursor-default'"
    >
        <!-- Header -->
        <header class="flex items-start justify-between gap-3 px-5 py-4 border-b border-stone-200">
            <div class="flex items-center gap-3 min-w-0">
                <div class="h-11 w-11 shrink-0 rounded-full bg-green-50 border border-green-200 flex items-center justify-center text-xs font-medium text-green-800 tracking-wide">
                    {{ getInitial(gobag?.user?.name) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-[15px] font-semibold text-stone-900 tracking-tight" style="font-family: Georgia, serif;">
                        {{ gobag?.user?.name }}
                    </p>
                    <p class="mt-0.5 text-[10px] font-medium uppercase tracking-widest text-stone-400">
                        {{ dateConverter(gobag?.created_at) }}
                    </p>
                </div>
            </div>

            <div class="shrink-0 flex flex-col items-end gap-2 mt-0.5">
                <span
                    class="rounded px-2.5 py-1 text-[9px] font-semibold uppercase tracking-widest border"
                    :class="gobag?.semester?.name === 'First Semester'
                        ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                        : 'bg-amber-50 text-amber-800 border-amber-200'"
                >
                    {{ gobag?.semester?.name }}
                </span>

                <!-- Action Buttons (only shown when withActions is true) -->
                <div v-if="withActions" class="flex items-center gap-1.5" @click.stop>
                    <span :class="gobag?.status === 'validated' ? 'cursor-not-allowed' : ''">
                        <Button
                            @click="emit('edit', gobag)"
                            :disabled="gobag?.status === 'validated'"
                            :class="gobag?.status === 'validated' ? 'pointer-events-none' : ''"
                            class="p-button-rounded p-button-text p-button-sm"
                            icon="pi pi-pencil"
                        />
                    </span>
                    <span :class="gobag?.status === 'validated' ? 'cursor-not-allowed' : ''">
                        <Button
                            @click="emit('delete', gobag)"
                            :disabled="gobag?.status === 'validated'"
                            :class="gobag?.status === 'validated' ? 'pointer-events-none' : ''"
                            class="p-button-rounded p-button-text p-button-danger p-button-sm"
                            icon="pi pi-trash"
                        />
                    </span>
                </div>
            </div>
        </header>

        <!-- Body -->
        <div class="px-5 py-4 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-[9px] font-semibold uppercase tracking-[0.14em] text-stone-400">
                    {{ gobag?.status === 'submitted' ? 'Pending Items' : 'Validated Items' }}
                </span>
                <span class="rounded px-2 py-0.5 text-[10px] font-medium text-stone-500 bg-stone-100">
                    {{ gobag?.items?.length ?? 0 }} total
                </span>
            </div>

            <div class="grid grid-cols-[1fr_56px_56px_80px] pl-9 pr-3 text-[9px] font-semibold uppercase tracking-[0.12em] text-stone-400">
                <span>Item</span>
                <span class="text-center">Initial</span>
                <span class="text-center">Current</span>
                <span class="text-center">Remarks</span>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white overflow-hidden divide-y divide-stone-100">
                <div
                    v-for="(item, itemIndex) in gobag?.items"
                    :key="`pending-item-${index}-${itemIndex}`"
                    class="relative grid grid-cols-[1fr_56px_56px_56px] items-center pl-9 pr-3 py-3 transition-colors hover:bg-stone-50"
                >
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
</template>