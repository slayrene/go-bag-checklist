<script setup>
    import { storeToRefs } from 'pinia'
    import { useModalStore } from '@/stores/modal';
    import ChecklistModal from '@/components/modal/ChecklistModal.vue';
    import RoleModal from '@/components/modal/RoleModal.vue';
    import ValidatedGobag from '@/components/modal/ValidatedGobag.vue';
    import SemesterModal from '@/components/modal/SemesterModal.vue';
    import DivisionModal from '@/components/modal/DivisionModal.vue';
    import CategoryModal from '@/components/modal/CategoryModal.vue';
    import ItemModal from '@/components/modal/ItemModal.vue';
    import UserGobagsModal from '@/components/modal/UserGobagsModal.vue';
    import UserModal from '@/components/modal/UserModal.vue';
    import UpdateGobagHistory from '@/components/modal/UpdateGobagHistory.vue';
    import NoGoBagRecordedModal from '@/components/modal/NoGoBagRecordedModal.vue';

    const modalStore = useModalStore();
    const { type, data } = storeToRefs(modalStore)

</script>

<template>
    <Teleport to="body">
        <ChecklistModal v-if="type === 'checklist'"         :gobag="data"/>
        <RoleModal      v-if="type === 'role'"              :role="data"/>
        <ValidatedGobag v-if="type === 'validatedGobag'"    :gobag="data"/>
        <SemesterModal  v-if="type === 'semester'"          :semester="data"/>
        <CategoryModal  v-if="type === 'category'"          :category="data"/>
        <ItemModal      v-if="type === 'item'"              :item="data"/>
        <UserModal      v-if="type === 'user'"              :user="data"/>
        <DivisionModal  v-if="type === 'division'"          :division="data"/>
        <UserGobagsModal v-if="type === 'userGobags'" :gobags="data"/>
        <UpdateGobagHistory v-if="type === 'updateGobagHistory'" :gobag="data"/>
        <NoGoBagRecordedModal v-if="type === 'noGoBagRecorded'" :payload="data"/>
    </Teleport>
</template>