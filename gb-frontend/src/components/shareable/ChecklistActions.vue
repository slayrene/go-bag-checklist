<script setup>
  import { defineProps, defineEmits, computed } from 'vue'


  const props = defineProps({
    label: String,
    icon: String,
    variant: String,
    disabled: Boolean,
  })


  defineEmits(['click'])


  const colorClass = computed(() => {
    const variants = {
      primary:    'bg-emerald-600 text-white font-semibold shadow-sm shadow-emerald-600/40 hover:bg-emerald-700',
      secondary:  'border border-slate-300 text-slate-700 hover:bg-slate-100',
      danger:     'border border-red-300 text-red-700 hover:bg-red-50',
      warning:    'bg-yellow-500 text-white font-semibold hover:bg-yellow-600',
      success:    'border-2 border-orange-600 text-orange-600 font-semibold hover:bg-orange-50'
    }
    return variants[props.variant]
  })
</script>


<template>
  <button @click="$emit('click')" :disabled="disabled"
    :class="['rounded-lg px-2.5 py-1.5 text-[10px] cursor-pointer transition-colors flex items-center gap-1',
            colorClass, disabled && 'opacity-50 cursor-not-allowed']">
    <i :class="icon"></i>
    {{ label }}
  </button>
</template>

