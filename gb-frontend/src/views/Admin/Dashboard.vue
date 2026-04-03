<script setup>
    import AppSidebar from '@/components/shareable/Sidebar.vue';
    import { ref } from 'vue';

    const sidebarVisible = ref(false);
</script>

<template> 
    <div class="min-h-screen bg-slate-100">
        <AppSidebar v-model:visible="sidebarVisible" active-nav="Dashboard"/>

        <main
            class="p-4 pt-16 transition-[margin] duration-300 lg:pt-4"
            :class="{
                'lg:ml-80': sidebarVisible,
                'lg:ml-16': !sidebarVisible,
            }"
        >
            <h1 class="mb-4 text-2xl font-bold">
                Hello, From Dashboard!
            </h1>
        </main>
    </div>
</template>