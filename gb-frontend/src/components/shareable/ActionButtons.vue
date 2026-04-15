<script setup>
    import { defineProps, defineEmits } from 'vue';

    defineProps({
        data: {
            type: Object,
            required: true
        }
    });

    const emit = defineEmits(['edit', 'delete']);
</script>

<template>
    <div class="flex items-center gap-3">
        <button @click="$emit('edit', data)" class="text-slate-400 hover:text-teal-600 transition-colors cursor-pointer" 
                title="Edit">
            <i class="pi pi-pencil text-sm"></i>
        </button>
        <button @click="$emit('delete', data)" class="text-slate-400 hover:text-red-500 transition-colors cursor-pointer" 
                title="Delete">
            <i class="pi pi-trash text-sm"></i>
        </button>
    </div>
</template>
