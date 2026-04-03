<script setup>
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';

    const categories = ref([]);

    const fetchCategories = async () => {
        try {
            const response = await api.get('/v1/categories');
            categories.value = response.data?.categories || [];
        } catch (error){
            console.error('Error fetching categories:', error);
        }
    }

    onMounted(() => {
        fetchCategories();
    });
</script>

<template> 
    <section class="mx-auto w-full max-w-5xl">
        <h1 class="mb-4 text-2xl font-bold">
            Categories mic test
        </h1>

        <div class="space-y-3">
            <div v-for="category in categories" :key="category.id" class="rounded bg-white p-4 shadow">
                <h2 class="mb-2 text-lg font-semibold text-red-700">{{ category.name }}</h2>
            </div>
            <div v-if="categories.length === 0" class="rounded bg-white p-4 text-sm text-slate-500 shadow">
                No categories found.
            </div>
        </div>
    </section>
</template>