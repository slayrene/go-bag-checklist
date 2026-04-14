<script setup>
    const props = defineProps({
        title: String,
        value: [String, Number],
        desc: String,
            valueColor: {
        type: String,
            default: 'text-gray-900'
        }
    });
</script>
<template>
    <div class="surface-card rounded-lg p-6">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ props.title }}</p>
        <p :class="['mt-2 text-3xl font-bold', props.valueColor]">{{ props.value }}</p>
        <p :class="['mt-2 text-xs', props.valueColor ]">{{ props.desc }}</p>
    </div>
</template>