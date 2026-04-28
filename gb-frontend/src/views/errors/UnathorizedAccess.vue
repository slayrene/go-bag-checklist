<script setup>
    import { useRouter } from 'vue-router'
    import { ShieldAlert } from 'lucide-vue-next'

    const router = useRouter()
</script>

<template>
  <div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <div class="w-18 h-18 rounded-full bg-red-50 flex items-center justify-center mb-6">
      <ShieldAlert class="text-red-500" :size="32" />
    </div>

    <p class="text-xs font-medium tracking-widest uppercase text-red-500 mb-1">403 Forbidden</p>
    <h1 class="text-2xl font-medium text-gray-900 mb-3">Access denied</h1>
    <p class="text-gray-500 max-w-sm leading-relaxed mb-8">
      You don't have permission to view this page.
      Contact your administrator if you think this is a mistake.
    </p>
  </div>
</template>