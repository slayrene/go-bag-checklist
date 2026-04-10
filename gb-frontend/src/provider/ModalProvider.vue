<script setup>
    import { storeToRefs } from 'pinia'
    import { useModalStore } from '@/stores/modal';
    import ChecklistModal from '@/components/modal/ChecklistModal.vue';

    const modalStore = useModalStore();
    const { type, data } = storeToRefs(modalStore)

</script>

<template>
    <Teleport to="body">
        <ChecklistModal v-if="type === 'checklist'" :go-bag="data"/>
    </Teleport>
</template>