<script setup>
    import AppSidebar from '@/components/shareable/Sidebar.vue';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { useRoute } from 'vue-router';

    const route = useRoute();
    const sidebar  = useSidebarVisibleStore();
</script>

<template>
    <div class="app-page">
        <AppSidebar :active-nav="route.name" />
        <main
            class="transition-[margin,padding] duration-300"
            :class="{
                'lg:ml-20': sidebar.visible,
                'lg:ml-0': !sidebar.visible,
                'px-4 pb-6 pt-10 lg:px-6 lg:pb-8': sidebar.visible,
                'px-4 pb-6 pt-20 lg:px-8 lg:pb-8 lg:pt-16': !sidebar.visible,
            }"
        >
            <RouterView />
        </main>
    </div>
</template>