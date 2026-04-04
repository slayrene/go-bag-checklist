<script setup>
  import { computed } from 'vue'

  const props = defineProps({
    label: String,
    icon: String,
    variant: String,
    disabled: Boolean,
    loading: Boolean,
  })


  defineEmits(['click'])


  const colorClass = computed(() => {
    const variants = {
      primary:    'bg-[#1f6feb] text-white font-semibold shadow-sm hover:bg-[#1558c2]',
      secondary:  'border border-slate-200 bg-[#f7f8fb] text-slate-700 hover:bg-slate-100',
      danger:     'border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100',
      warning:    'border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100',
      success:    'border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100'
    }
    return variants[props.variant] || variants.secondary
  })
</script>


<template>
  <button @click="$emit('click')" :disabled="disabled"
    :class="['rounded-full px-3 py-2 text-xs cursor-pointer transition-colors flex items-center gap-1.5',
            colorClass, disabled && 'opacity-50 cursor-not-allowed']">
    <i :class="icon"></i>
    <span>{{ loading ? 'Loading...' : label }}</span>
  </button>
</template>

