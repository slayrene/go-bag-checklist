<script setup>
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';

    const roles = ref([]);
    const isLoading = ref(false);

    const fetchRoles = async () => {
        isLoading.value = true;

        try {
            const response = await api.get('/v1/roles');
            roles.value = response.data?.roles?.data || [];
        } catch (error){
            console.error('Error fetching roles:', error);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        fetchRoles();
    });
</script>

<template> 
    <section class="mx-auto w-full max-w-7xl">
        <h1 class="mb-4 text-2xl font-bold">
            Roles
        </h1>
    </section>
</template>