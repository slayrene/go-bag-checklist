<script setup>
    import InputControler from './InputControler.vue';

    const emit = defineEmits(['filter-change']);

    const props = defineProps({
        title: {
            String,
            default: 'Admin',
        },
        description: {
            String,
            default: null,
        },
    });
</script>

<template>
    <div class="mb-6 flex items-center justify-between">
        <header class="space-y-1">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-400">{{ props.title }}</p>
            <h1 class="text-2xl font-extrabold text-slate-900">{{ props.description}}</h1>
        </header>
        <InputControler @filter-change="(payload) => emit('filter-change', payload)" />
        <slot></slot>
    </div>
</template>