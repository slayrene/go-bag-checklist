<script setup>
    import { defineProps } from 'vue';

    const props = defineProps({
        icon: {
            type: String,
            default: 'pi pi-minus-circle'
        }
    })

    const iconClass = props.icon
</script>

<template>
    <span class="inline-flex items-center gap-1 text-[11px] text-slate-400 italic">
        <i :class="iconClass" :style="{ fontSize: '9px' }"></i>
        <slot>No data available</slot>
    </span>
</template>