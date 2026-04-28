<script setup>
</script>

<template>
    <div class="relative min-h-screen overflow-hidden bg-slate-100 px-4 py-30">
        <div class="grid gap-4 md:grid-cols-3 w-full max-w-5xl mx-auto">
            <div v-for="index in 6"
                :key="index"
                class="animate-pulse overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="h-11 w-11 shrink-0 rounded-xl border border-slate-200 bg-slate-100"></div>
                            <div class="min-w-0 space-y-2">
                                <div class="h-4 w-28 rounded bg-slate-200"></div>
                                <div class="h-3 w-20 rounded bg-slate-200"></div>
                            </div>
                        </div>
                        <div class="h-7 w-32 shrink-0 rounded-md bg-slate-100"></div>
                    </div>
                </div>


                <div class="space-y-3 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <div class="h-3 w-28 rounded bg-slate-200"></div>
                        <div class="h-7 w-16 rounded-md bg-slate-100"></div>
                    </div>


                    <div class="space-y-2">
                        <div
                            v-for="row in 3"
                            :key="`skeleton-item-${index}-${row}`"
                            class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2"
                        >
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-2 rounded-full bg-slate-200"></div>
                                <div class="h-5 w-40 rounded bg-slate-200"></div>
                            </div>
                            <div class="h-8 w-16 rounded-md border border-slate-200 bg-slate-200"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>