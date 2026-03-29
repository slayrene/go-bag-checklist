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

    onMounted(fetchCategories);
</script>

<template> 
    <h1 class="text-2xl font-bold mb-4">
        Categories mic test
    </h1>

    <div>
        <div v-for="category in categories" :key="category.id" class="bg-white p-4 rounded shadow">
            <h2 class="text-lg font-semibold mb-2 text-red-700">{{ category.name }}</h2>
        </div>
    </div>
</template>