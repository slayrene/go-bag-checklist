<script setup>
    import { ref, watch } from 'vue'
    import { useModalStore } from '@/stores/modal'
    import { useDateConverter } from '@/composables/dateConverter';
    import { Button } from 'primevue';
    import Badges from '../shareable/Badges.vue';

    const props = defineProps({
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
    const expandedGobags = ref({});

    watch(
        () => props.gobags.length,
        (len) => {
            if (!len) return

            expandedGobags.value = Object.fromEntries(
                props.gobags.map((_, index) => [index, true])
            )
        },
        { immediate: true }
    )

    const getInitial = (name) => {
        if (!name) return '?'

        const parts = name.trim().split(' ')
        
        return parts.length >= 2
            ? (parts[0][0] + parts[1][0]).toUpperCase()
            : parts[0][0].toUpperCase()
    }

    const toggleExpand = (index) => {
        expandedGobags.value[index] = !expandedGobags.value[index]
    }

    const isExpanded = (index) => expandedGobags.value[index] ?? false
</script>

<template>
    <article
        v-for="(gobag, index) in gobags"
        :key="`pending-checklist-${index}`"
        @click="openOnClick && modal.onOpen('checklist', gobag)"
        class="rounded-xl border border-slate-200 bg-white shadow-sm flex flex-col h-full"
        :class="openOnClick ? 'cursor-pointer hover:-translate-y-0.5 hover:shadow-lg' : 'cursor-default'"
    >
        <div class="flex items-center justify-between gap-4 px-6 py-3 border-b border-slate-200">
            <div class="flex items-center gap-4 flex-1">
                <!-- <div class="h-12 w-12 shrink-0 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-sm font-bold text-white shadow-sm">
                    {{ getInitial(gobag?.user?.name) }}
                </div> -->
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-900 truncate">
                        {{ gobag?.user?.name }}
                    </p>
                    <p class="text-xs text-slate-500 truncate flex items-center gap-1">
                        <i class="pi pi-envelope text-xs!"></i>
                        {{ gobag?.user?.email || 'N/A' }}
                    </p>
                </div>
            </div>
            <div v-if="withActions" class="shrink-0">
                <Badges :variant=" gobag?.status === 'validated' ? 'green' : gobag?.status === 'submitted' ? 'yellow' : 'red' " size="md">
                    {{ gobag?.status === 'validated' ? 'Validated' : gobag?.status === 'submitted' ? 'Pending' : 'Rejected' }}
                </Badges>
            </div>
            <Badges v-if="!withActions" :variant=" gobag?.semester?.name === 'First Semester' ? 'blue' : 'yellow' " size="md">
                {{ gobag?.semester?.name }}
            </Badges>
        </div>

        <div class="px-6 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-xs">
            <div class="flex items-center gap-4">
                <span class="text-slate-600">
                    <strong>Division:</strong> {{ gobag?.user?.division?.code || 'N/A' }}
                </span>
                <span class="text-slate-600">
                    <strong>Created:</strong> {{ dateConverter(gobag?.created_at) }}
                </span>
            </div>
            <div class="flex items-center gap-2 text-slate-600">
                <span><strong>Items:</strong> {{ gobag?.items?.length ?? 0 }}</span>
            </div>
        </div>

        <!-- Items-->
        <div class="px-6 py-4 border-t border-slate-200">
            <div class="flex items-center justify-between mb-3">
                <div class="text-xs font-semibold text-slate-700">
                    Items Checklist
                </div>
                <button @click.stop="toggleExpand(index)"
                    class="inline-flex items-center cursor-pointer gap-2 px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                    <span>{{ isExpanded(index) ? 'Hide' : 'View Items' }}</span>
                    <i :class="isExpanded(index) ? 'pi pi-chevron-up' : 'pi pi-chevron-down'"></i>
                </button>
            </div>

            <!-- Items Table -->
            <div v-show="isExpanded(index)" class="space-y-2 animate-in fade-in duration-200">
                <div class="grid grid-cols-[2fr_1fr_1fr_1fr_auto] gap-3 px-3 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 rounded-lg border border-slate-200">
                    <span>Item Name</span>
                    <span class="text-center">Initial</span>
                    <span class="text-center">Current</span>
                    <span class="text-center">Remarks</span>
                    <span></span>
                </div>
                <div class="max-h-100 overflow-y-auto border border-slate-200 rounded-lg bg-white space-y-1.5 p-1.5">
                    <div v-for="(item, itemIndex) in gobag?.items"
                        :key="`pending-item-${index}-${itemIndex}`"
                        class="grid grid-cols-[2fr_1fr_1fr_1fr_auto] gap-3 px-3 py-2.5 items-center rounded-lg bg-white hover:bg-slate-50 transition-colors">
                        <span class="text-sm text-slate-800 font-medium">{{ item?.name }}</span>
                        <span class="text-center text-sm text-slate-600">{{ item?.initial ?? '—' }}</span>
                        <span class="text-center text-sm text-slate-600 font-medium">{{ item?.current ?? '—' }}</span>
                        <span class="text-center">
                            <span :class="!item?.remarks ? 'italic text-slate-400' : 'text-slate-700'" class="inline-block text-xs bg-slate-100 px-2 py-1 rounded">
                                {{ item?.remarks ?? 'None' }}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="withActions" class="mt-auto flex items-center justify-between gap-2 px-6 py-3 bg-slate-50 border-t border-slate-200 rounded-b-lg" @click.stop>
            <div>
                <Badges :variant=" gobag?.semester?.name === 'First Semester' ? 'blue' : 'yellow' " size="md">
                    {{ gobag?.semester?.name }}
                </Badges>
            </div>
            <div>
                <Button
                    @click="emit('edit', gobag)"
                    :disabled="gobag?.status === 'validated'"
                    class="p-button-rounded p-button-text p-button-sm"
                    icon="pi pi-pencil"
                    v-tooltip="'Edit Go-bag'"
                    :class="gobag?.status === 'validated' ? 'opacity-50 cursor-not-allowed' : ''"
                />
                <Button
                    @click="emit('delete', gobag)"
                    :disabled="gobag?.status === 'validated'"
                    class="p-button-rounded p-button-text p-button-danger p-button-sm"
                    icon="pi pi-trash"
                    v-tooltip="'Delete Go-bag'"
                    :class="gobag?.status === 'validated' ? 'opacity-50 cursor-not-allowed' : ''"
                />
            </div>
        </div>
    </article>
</template>