<script setup>
    import { useRouter } from 'vue-router'
    import { ShieldAlert } from 'lucide-vue-next'

    const router = useRouter()
</script>

<template>
  <div class="min-h-screen flex flex-col items-center justify-center text-center px-4">
    <div class="w-18 h-18 rounded-full bg-amber-50 flex items-center justify-center mb-6">
      <ShieldAlert class="text-amber-500" :size="32" />
    </div>

    <p class="text-xs font-medium tracking-widest uppercase text-amber-500 mb-1">Pending Access</p>
    <h1 class="text-2xl font-medium text-gray-900 mb-3">Contact your Division Head</h1>
    <p class="text-gray-500 max-w-sm leading-relaxed mb-8">
      Your account is registered but hasn't been assigned to a division yet. Please reach out to your division head to get started.
    </p>
  </div>
</template>