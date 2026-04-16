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
  <div class="min-h-screen bg-slate-100 pb-24 text-slate-900">
    <header class="sticky top-0 z-40 w-full border-b border-white/10 bg-slate-700 text-slate-100 shadow-md">
      <div class="relative mx-auto flex min-h-22 items-center justify-between px-4 py-3 sm:px-6">
        <div class="flex items-center gap-4 sm:gap-5">
          <div class="grid h-13 w-13 place-items-center rounded-2xl border border-white/10 bg-white/5">
            <img src="/logo.png" alt="DOST Logo" class="h-10 w-10 object-contain drop-shadow" />
          </div>
          <div class="flex flex-col gap-1 text-slate-100">
            <h1 class="text-sm font-semibold text-slate-100 leading-snug">Department of Science and Technology - Philippine Council for Industry, Energy and Emerging Technology Research and Development</h1>
            <p class="text-[10px] font-semibold uppercase text-slate-200/85">DOST-PCIEERD · Taguig City, Metro Manila</p>
            <div class="flex flex-wrap gap-2">
              <span class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-cyan-300 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-900 shadow-md">DMERT</span>
              <span class="inline-flex items-center gap-1 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-slate-100">Disaster Mitigation and Emergency Response Team</span>
            </div>
          </div>
        </div>
        <div v-if="authStore.isLoggedIn" class="flex items-center gap-3">
          <ThemeToggle />
          <button @click="logout" :disabled="isLoggingOut"
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-white/20
                  bg-linear-to-br from-cyan-600 to-cyan-700 px-3 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-white
                  shadow-lg transition duration-150 hover:scale-[1.01] disabled:scale-100 disabled:opacity-60">
            <i class="pi pi-sign-out p-button-sm"></i>
            <span>{{ isLoggingOut ? 'Logging out...' : 'Logout' }}</span>
          </button>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-5 sm:py-7">
      <slot />
    </main>

    <footer class="fixed bottom-0 left-1/2 z-30 w-[calc(100%-2rem)] max-w-184 -translate-x-1/2 rounded-2xl border border-gray-500 bg-white/95 p-1.5 shadow-2xl shadow-slate-300/60 backdrop-blur-md">
        <div class="grid grid-cols-2 gap-1 text-center text-xs">
          <RouterLink
            to="/checklist"
            :class="[
              'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
              $route.name === 'checklist' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
            ]"
          >
            Checklist
          </RouterLink>
          <RouterLink
            to="/gobag-history"
            :class="[
              'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
              $route.name === 'gobagHistory' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
            ]"
          >
            History
          </RouterLink>
        </div>
    </footer>
  </div>
</template>