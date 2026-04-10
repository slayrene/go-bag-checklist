<script setup>
    defineProps({
        modelValue: [String, Number],
        bgColor: String
    })

    defineEmits(['update:modelValue'])
</script>

<template>
  <input
    :value="modelValue"
    @input="$emit('update:modelValue', $event.target.value)"
        class="ui-input text-xs"
    :class="bgColor || 'bg-white'"
    v-bind="$attrs"/>
</template>