<script setup>
    import AppSidebar from '@/components/shareable/Sidebar.vue';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { useRoute } from 'vue-router';

    const route = useRoute();
    const sidebar  = useSidebarVisibleStore();
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <AppSidebar :active-nav="route.name" />
        <main
            class="p-4 transition-[margin,padding] duration-300"
            :class="{
                'lg:ml-80': sidebar.visible,
                'lg:ml-0': !sidebar.visible,
                'pt-16 lg:pt-4 lg:pl-4': sidebar.visible,
                'pt-20 lg:pt-16 lg:pl-16': !sidebar.visible,
            }"
        >
            <RouterView />
        </main>
    </div>
</template>