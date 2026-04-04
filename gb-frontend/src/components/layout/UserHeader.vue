<script setup>
  import { ref } from 'vue'
  import { useAuthStore } from '@/stores/auth'
  import ThemeToggle from '../shareable/ThemeToggle.vue'


  const authStore = useAuthStore()
  const isLoggingOut = ref(false)


  const logout = async () => {
    isLoggingOut.value = true
    try {
      await authStore.logout()
    } finally {
      isLoggingOut.value = false
    }
  }
</script>


<template>
  <header class="sticky top-0 z-40 h-25 w-full overflow-hidden border-b border-white/10 bg-[radial-gradient(circle_at_8%_20%,rgba(96,165,250,0.24),transparent_30%),radial-gradient(circle_at_82%_12%,rgba(34,211,238,0.18),transparent_34%),linear-gradient(120deg,#0a1a2d_0%,#0b2239_55%,#091426_100%)] text-slate-100 shadow-2xl">
    <div class="absolute inset-0 pointer-events-none bg-linear-to-br from-white/10 via-transparent to-transparent mix-blend-overlay" aria-hidden="true"></div>
    <div class="relative mx-auto flex h-full items-center justify-between px-4 sm:px-6">
      <div class="flex items-center gap-4 sm:gap-5">
        <div class="grid h-14 w-14 place-items-center rounded-2xl border border-white/15 bg-white/10 backdrop-blur shadow-[0_12px_34px_rgba(0,0,0,0.32)]">
          <img src="/logo.png" alt="DOST Logo" class="h-10 w-10 object-contain drop-shadow" />
        </div>
        <div class="flex flex-col gap-1 text-slate-100">
          <h1 class="text-sm font-bold leading-tight text-slate-50 sm:text-base">Department of Science and Technology – Philippine Council for Industry, Energy and Emerging Technology Research and Development</h1>
          <p class="text-[11px] font-semibold text-slate-200/85">DOST-PCIEERD · Taguig City, Metro Manila</p>
          <div class="flex flex-wrap gap-2">
            <span class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-cyan-300 text-slate-900 px-3 py-1 text-[11px] font-bold shadow-md">DMERT</span>
            <span class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold text-slate-100">Disaster Mitigation and Emergency Response Team</span>
          </div>
        </div>
      </div>
      <div v-if="authStore.isLoggedIn" class="flex items-center gap-3">
        <ThemeToggle />
        <button @click="logout" :disabled="isLoggingOut"
          class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-white/20
                bg-linear-to-br from-rose-500 to-rose-700 px-3 py-2 text-[13px] font-semibold text-white
                shadow-lg transition duration-150 hover:scale-[1.01] disabled:scale-100 disabled:opacity-60">
          <i class="pi pi-sign-out p-button-sm"></i>
          <span>{{ isLoggingOut ? 'Logging out...' : 'Logout' }}</span>
        </button>
      </div>
    </div>
  </header>
</template>



