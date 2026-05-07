<script setup>
  import { ref, watch } from 'vue';
  import Input from './Input.vue';
  
  defineProps({
    placeholder: {
      type: String,
      default: 'Overwrite me!'
    }
  });

  const emit = defineEmits(['filter-change']);
  const debounceTimer = ref(null)
  const search = ref('');
  const entries = ref(10);

  watch([search, entries], ([nextSearch, nextEntries]) => {
    clearTimeout(debounceTimer.value)
    debounceTimer.value = setTimeout(() => {
      emit('filter-change', { search: nextSearch, entries: nextEntries })
    }, 500)
  })
</script>

<template>
  <section class="flex w-full min-w-[420px] max-w-[560px] items-center justify-between gap-4 px-4 py-3 bg-white border border-zinc-200 rounded-lg">
   <Input
      v-model="search"
      type="text"
      :placeholder="placeholder"
      class="w-full h-9 pl-9 pr-3 bg-zinc-50 border border-zinc-200 rounded-md text-sm text-zinc-800 placeholder:text-zinc-400 outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/15"
    />
    <div class="flex items-center gap-2 shrink-0">
      <label for="entries-input" class="text-[11px] font-mono tracking-wide text-zinc-400">show</label>
      <Input
        id="entries-input"
        v-model.number="entries"
        type="number"
        min="1"
        max="100"
        class="w-16 h-9 px-2 text-center bg-zinc-50 border border-zinc-200 rounded-md font-mono text-sm font-medium text-zinc-800 outline-none transition focus:border-green-500 focus:ring-2 focus:ring-green-500/15 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
      />
      <span class="text-[11px] font-mono tracking-wide text-zinc-400">entries</span>
    </div>
  </section>
</template>