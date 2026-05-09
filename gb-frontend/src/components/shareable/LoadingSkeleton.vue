<script setup>
    import Skeleton from 'primevue/skeleton';

    defineProps({
        loading: {
            type: Boolean,
            default: false
        },
        rows: {
            type: Number,
            default: 5
        }
    });
</script>

<template>
    <div v-if="loading" class="surface-card border border-slate-200 overflow-hidden rounded-2xl shadow-sm">
        <div class="space-y-0">
            <!-- Skeleton header row -->
            <div class="flex items-center border-b border-slate-200 bg-slate-50 px-3 py-3 md:px-4">
                <Skeleton height="1.5rem" width="5%" class="mr-4" />
                <Skeleton height="1.5rem" width="20%" class="mr-4" />
                <Skeleton height="1.5rem" width="40%" class="mr-4" />
                <Skeleton height="1.5rem" width="15%" />
            </div>
            <!-- Skeleton rows -->
            <div v-for="i in rows" :key="i" class="flex items-center border-b border-slate-100 dark:border-slate-900 px-3 py-4 md:px-4 hover:bg-slate-50/50">
                <Skeleton height="1rem" width="5%" class="mr-4" />
                <Skeleton height="1rem" width="20%" class="mr-4" />
                <Skeleton height="1rem" width="40%" class="mr-4" />
                <Skeleton height="1rem" width="15%" />
            </div>
        </div>
    </div>
</template>

