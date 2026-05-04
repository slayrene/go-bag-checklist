<script setup>
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    defineProps({
        data: {
            type: Object,
            required: true
        }
    });

    const emit = defineEmits(['edit', 'delete']);
    const permission = useValidatePermissionStore();
</script>

<template>
    <div class="flex items-center gap-1">
    <button
        :disabled="!permission.can('edit')" 
        @click="$emit('edit', data)" 
        class="inline-flex items-center justify-center p-1.5 rounded-lg transition-all relative"
        :class="permission.can('edit') 
            ? 'text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900! cursor-pointer' 
            : 'text-gray-300 cursor-not-allowed opacity-50'"
        title="Edit">
        <i class="pi pi-pencil text-sm text-blue-600! dark:text-blue-400!"></i>
        <span v-if="!permission.can('edit')" class="absolute inset-0 flex items-center justify-center">
            <svg class="w-full h-full" viewBox="0 0 24 24">
                <line x1="4" y1="4" x2="20" y2="20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </span>
    </button>
    <button 
        :disabled="!permission.can('delete')" 
        @click="$emit('delete', data)" 
        class="inline-flex items-center justify-center p-1.5 rounded-lg transition-all relative"
        :class="permission.can('delete') 
            ? 'text-red-600 hover:bg-red-50 dark:hover:bg-red-900! hover:shadow-sm cursor-pointer' 
            : 'text-gray-300 cursor-not-allowed opacity-50'"
        title="Delete">
        <i class="pi pi-trash text-sm text-red-600! dark:text-red-400!"></i>
        <span v-if="!permission.can('delete')" class="absolute inset-0 flex items-center justify-center">
            <svg class="w-full h-full" viewBox="0 0 24 24">
                <line x1="4" y1="4" x2="20" y2="20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </span>
    </button>
    </div>
</template>
