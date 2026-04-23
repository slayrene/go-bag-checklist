<script setup>
    defineProps({
        for: {
            type: String,
            default: null
        },
        text: {
            type: String,
            required: true
        },
        required: {
            type: Boolean,
            default: false
        }
    });
</script>

<template>
    <label :for="for" class="text-sm font-bold text-slate-700">
        {{ text }}
        <span v-if="required" class="text-red-500">*</span>
    </label>
</template>