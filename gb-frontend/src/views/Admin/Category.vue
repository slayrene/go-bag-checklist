<script setup>
    import AppSidebar from '@/components/shareable/Sidebar.vue';
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';

    const categories = ref([]);
    const sidebarVisible = ref(false);

    const fetchCategories = async () => {
        try {
            const response = await api.get('/v1/categories');
            categories.value = response.data?.categories || [];
        } catch (error){
            console.error('Error fetching categories:', error);
        }
    }

    onMounted(() => {
        sidebarVisible.value = window.innerWidth >= 1024;
        fetchCategories();
    });
</script>

<template> 
    <div class="min-h-screen bg-slate-100">
        <AppSidebar v-model:visible="sidebarVisible" active-nav="Categories"/>

        <main
            class="p-4 pt-16 transition-[margin] duration-300 lg:pt-4"
            :class="{
                'lg:ml-80': sidebarVisible,
                'lg:ml-16': !sidebarVisible,
            }"
        >
            <h1 class="mb-4 text-2xl font-bold">
                Categories mic test
            </h1>

            <div class="space-y-3">
                <div v-for="category in categories" :key="category.id" class="rounded bg-white p-4 shadow">
                    <h2 class="mb-2 text-lg font-semibold text-red-700">{{ category.name }}</h2>
                </div>
            </div>
        </main>
    </div>
</template>