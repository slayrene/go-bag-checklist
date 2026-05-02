<script setup>
    import { useValidatePermissionStore } from '../../stores/validatePermission';

    defineProps({
        perform: {
            type: String,
            required: true
        }
    });

    const permission = useValidatePermissionStore();
</script>

<template>
    <slot v-if="permission.can(perform)" />
</template>