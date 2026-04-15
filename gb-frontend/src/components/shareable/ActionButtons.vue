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
    <div class="flex items-center gap-1">
        <button 
            @click="$emit('edit', data)" class="inline-flex items-center justify-center p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition-all cursor-pointer" 
                title="Edit">
            <i class="pi pi-pencil text-sm"></i>
        </button>
        <button 
            @click="$emit('delete', data)" class="inline-flex items-center justify-center p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition-all hover:shadow-sm cursor-pointer" 
                title="Delete">
            <i class="pi pi-trash text-sm"></i>
        </button>
    </div>
</template>
