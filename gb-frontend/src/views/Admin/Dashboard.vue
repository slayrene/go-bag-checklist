<script setup>
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';

    const { visible } = useSidebarVisibleStore();
</script>

<template> 
    <section class="mx-auto w-full max-w-7xl space-y-6">
        <header class="space-y-1">
            <p class="section-caption uppercase tracking-[0.16em]">Admin Center</p>
            <h1 class="section-title font-extrabold">Dashboard Overview</h1>
        </header>
    </section>
</template>