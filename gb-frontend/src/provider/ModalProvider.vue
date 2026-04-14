<script setup>
    import { storeToRefs } from 'pinia'
    import { useModalStore } from '@/stores/modal';
    import ChecklistModal from '@/components/modal/ChecklistModal.vue';
    import RoleModal from '@/components/modal/RoleModal.vue';
    import ValidatedGobag from '@/components/modal/ValidatedGobag.vue';

    const modalStore = useModalStore();
    const { type, data } = storeToRefs(modalStore)

</script>

<template>
    <Teleport to="body">
        <ChecklistModal v-if="type === 'checklist'"         :gobag="data"/>
        <RoleModal      v-if="type === 'role'"              :role="data"/>
        <ValidatedGobag v-if="type === 'validatedGobag'"    :gobag="data"/>
    </Teleport>
</template>