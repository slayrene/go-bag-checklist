<script setup>
    import { useAuthStore } from '@/stores/auth';
    import { onMounted } from 'vue';
    import NoDivisionAssigned from '@/views/User/NoDivisionAssigned.vue';

    const userStore = useAuthStore();
    onMounted(() => {
        console.log(userStore.hasDivision);
    })
</script>

<template>
    <slot v-if="userStore.hasDivision" />
    <NoDivisionAssigned else />
</template>