<script setup>
    defineProps({
        goBags: {
            type: Array,
            default: () => []
        }
    })

    const getInitial = (name) => {
        if (!name) return '?';
        
        const parts = name.trim().split(' ');
        
        return parts.length >= 2
            ? (parts[0][0] + parts[1][0]).toUpperCase()
            : parts[0][0].toUpperCase();
    }

    // CONVERT MYSQL FORMAT OF DATE INTO HUMAN READABLE
    const formatDate = (date) => {
        if (!date) return 'N/A';

        return new Intl.DateTimeFormat('en-US', {
            year:  'numeric',
            month: 'short',
            day:   'numeric',
        }).format(new Date(date));
    }
</script>

<template>
    <article
        v-for="(goBag, index) in goBags"
        :key="`pending-checklist-${index}`"
        class="cursor-pointer group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md"
    >
        <header class="border-b border-slate-100 px-5 py-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700">
                        {{ getInitial(goBag?.user?.name) }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">
                            {{ goBag?.user?.name }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                             {{ formatDate(goBag?.created_at) }}
                        </p>
                    </div>
                </div>

                <span
                    class="shrink-0 rounded-md px-2 py-1 text-xs font-semibold uppercase tracking-[0.08em]"
                    :class="goBag?.semester?.name === 'First Semester'
                        ? 'bg-emerald-100 text-emerald-800'
                        : 'bg-amber-100 text-amber-800'"
                >
                    {{ goBag?.semester?.name }}
                </span>
            </div>
        </header>

        <div class="space-y-3 px-5 py-4">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Pending Items</p>
                <span class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-700">
                    {{ goBag?.items?.length ?? 0 }} total
                </span>
            </div>

            <div class="space-y-2">
                <div
                    v-for="(item, itemIndex) in goBag?.items"
                    :key="`pending-item-${index}-${itemIndex}`"
                    class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2"
                >
                    <div class="flex items-center gap-2">
                        <div class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"></div>
                        <span class="text-sm font-medium text-slate-700">{{ item?.name }}</span>
                    </div>

                    <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-xs font-semibold text-slate-600">
                        Qty {{ item?.quantity }}
                    </span>
                </div>
            </div>
        </div>
    </article>
</template>