<script setup>
    import { storeToRefs } from 'pinia'
    import { useModalStore } from '@/stores/modal';
    import ChecklistModal from '@/components/modal/ChecklistModal.vue';
    import UserGobagsModal from '@/components/modal/UserGobagsModal.vue';

    const modalStore = useModalStore();
    const { type, data } = storeToRefs(modalStore)

</script>

<template>
    <Teleport to="body">
        <ChecklistModal v-if="type === 'checklist'" :gobag="data"/>
        <UserGobagsModal v-if="type === 'userGobags'" :gobags="data"/>
    </Teleport>
</template>