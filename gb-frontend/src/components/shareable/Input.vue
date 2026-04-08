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
    class="rounded-xl border border-slate-200 px-2.5 py-2 text-xs"
    :class="bgColor || 'bg-white'"
    v-bind="$attrs"/>
</template>