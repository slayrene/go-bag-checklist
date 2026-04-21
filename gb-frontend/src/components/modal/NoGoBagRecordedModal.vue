<script setup>
    import { computed } from 'vue';
    import { useModalStore } from '@/stores/modal';
    import Dialog from 'primevue/dialog';

    const props = defineProps({
        payload: {
            type: Object,
            default: () => ({ users: [], year: new Date().getFullYear() })
        }
    });

    const modal = useModalStore();

    const users = computed(() => Array.isArray(props.payload?.users) ? props.payload.users : []);
    const year  = computed(() => props.payload?.year || new Date().getFullYear());
    const total = computed(() => users.value.length);

    const visible = computed({
        get: () => modal.type === 'noGoBagRecorded',
        set: (val) => { if (!val) modal.onClose(); }
    });
</script>

<template>
    <Dialog
        v-model:visible="visible"
        modal
        :draggable="false"
        :style="{ width: '42rem', maxHeight: '92vh' }"
        :pt="{
            root: 'rounded-2xl border border-stone-200/80 dark:border-stone-700/60 dark:bg-stone-900 shadow-xl dark:shadow-black/40',
            header: 'border-b border-stone-100 dark:border-stone-800 px-7 py-6',
            content: 'px-0 py-0',
            footer: 'border-t border-stone-100 dark:border-stone-800 px-7 py-4',
        }"
    >
        <template #header>
            <div class="space-y-1">
                <p class="text-[11px] font-medium uppercase tracking-widest text-stone-400 dark:text-stone-500">Go-Bag Records</p>
                <h2 class="text-lg font-medium text-stone-900 dark:text-stone-100">Users Without {{ year }} Submission</h2>
                <p class="text-[13px] text-stone-500 dark:text-stone-400">No go-bag entry found for the current semester year.</p>
            </div>
        </template>

        <!-- Count badge -->
        <div class="border-b border-stone-100 px-7 py-3.5 dark:border-stone-800">
            <div class="inline-flex items-center gap-2 rounded-lg bg-stone-50 px-3.5 py-2 dark:bg-stone-800">
                <span class="text-[13px] text-stone-500 dark:text-stone-400">Without {{ year }} record</span>
                <span class="text-sm font-medium text-stone-900 dark:text-stone-100">{{ total }}</span>
            </div>
        </div>

        <!-- Table -->
        <div class="max-h-[50vh] overflow-auto px-7">
            <table class="w-full border-collapse text-left text-[13px]">
                <thead>
                    <tr>
                        <th class="w-[34%] border-b border-stone-100 py-3 pr-3 text-[11px] font-medium uppercase tracking-wider text-stone-400 dark:border-stone-800 dark:text-stone-500">Name</th>
                        <th class="w-[38%] border-b border-stone-100 py-3 pr-3 text-[11px] font-medium uppercase tracking-wider text-stone-400 dark:border-stone-800 dark:text-stone-500">Email</th>
                        <th class="w-[28%] border-b border-stone-100 py-3 text-[11px] font-medium uppercase tracking-wider text-stone-400 dark:border-stone-800 dark:text-stone-500">Division</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="user in users"
                        :key="user.id"
                        class="border-b border-stone-100 last:border-0 dark:border-stone-800"
                    >
                        <td class="py-3 pr-3 font-medium text-stone-800 dark:text-stone-200">{{ user.name }}</td>
                        <td class="py-3 pr-3 text-stone-500 dark:text-stone-400">{{ user.email }}</td>
                        <td class="py-3 text-stone-500 dark:text-stone-400">{{ user.division?.name ?? '—' }}</td>
                    </tr>
                    <tr v-if="users.length === 0">
                        <td colspan="3" class="py-12 text-center text-stone-400 dark:text-stone-600">
                            All users have a go-bag record for {{ year }}.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <template #footer>
            <div class="flex justify-end">
                <button
                    type="button"
                    class="cursor-pointer rounded-lg border border-stone-200 px-4 py-2 text-[13px] font-medium text-stone-700 transition hover:border-stone-300 hover:bg-stone-50 dark:border-stone-700 dark:text-stone-300 dark:hover:border-stone-600 dark:hover:bg-stone-800"
                    @click="modal.onClose"
                >
                    Close
                </button>
            </div>
        </template>
    </Dialog>
</template>