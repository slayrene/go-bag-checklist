<script setup>
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';

    const { visible } = useSidebarVisibleStore();
</script>

<template> 
    <div class="min-h-screen bg-slate-100">
        <main
            class="p-4 pt-16 transition-[margin] duration-300 lg:pt-4"
            :class="{
                'lg:ml-80': visible,
                'lg:ml-16': !visible,
            }"
        >
            <h1 class="mb-4 text-2xl font-bold">
                Hello, From Dashboard!
            </h1>
        </main>
    </div>
</template>