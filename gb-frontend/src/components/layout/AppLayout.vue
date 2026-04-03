<script setup>
    import AppSidebar from '@/components/shareable/Sidebar.vue';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { useRoute } from 'vue-router';

    const route = useRoute();
    const { visible } = useSidebarVisibleStore();
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <AppSidebar :active-nav="route.name" />
        <main
            class="p-4 transition-[margin,padding] duration-300"
            :class="{
                'lg:ml-80': visible,
                'lg:ml-0': !visible,
                'pt-16 lg:pt-4 lg:pl-4': visible,
                'pt-20 lg:pt-16 lg:pl-16': !visible,
            }"
        >
            <RouterView />
        </main>
    </div>
</template>