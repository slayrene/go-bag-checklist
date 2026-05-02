<script setup>
    defineProps({
        buttonText: {
            type: String,
            required: true,
        },
        disabled: {
            type: Boolean,
            default: false,
        },
        loading: {
            type: Boolean,
            default: false,
        },
        mode: { 
            type: String, 
            default: 'Create' 
        }, 
    })
</script>

<template>
  <button :disabled="disabled || loading"
    class="flex items-center justify-center gap-2 px-6 py-2 rounded-lg text-sm transition cursor-pointer
           disabled:opacity-50 disabled:cursor-not-allowed"
    :class="loading ? 'bg-cyan-700' : 'bg-cyan-800 hover:bg-cyan-900 text-white'">

    <svg v-if="loading" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
    </svg>

    <svg v-else-if="mode === 'Create'" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
    </svg>

    <svg v-else class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.5 19.213 3 21l1.787-4.5L16.862 3.487z"/>
    </svg>

    <span>{{ buttonText }}</span>
  </button>
</template>