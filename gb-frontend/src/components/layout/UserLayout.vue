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
  <div class="min-h-screen bg-slate-100 pb-24 text-slate-900 dark:bg-slate-800 dark:text-slate-100">
    <header class="sticky top-0 z-40 w-full border-b border-white/10 bg-slate-700 text-slate-100 shadow-md">
      <div class="mx-auto flex items-center justify-between gap-3 px-4 py-3 sm:px-6">
        <div class="flex items-start gap-3 sm:items-center sm:gap-5">
          <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-white/10 bg-white/5 sm:h-13 sm:w-13">
            <img src="/logo.png" alt="DOST Logo" class="h-8 w-8 object-contain sm:h-10 sm:w-10" />
          </div>
          <div class="min-w-0">
            <h1 class="hidden sm:block line-clamp-2 text-xs font-semibold leading-snug sm:text-sm">
              Department of Science and Technology - Philippine Council for Industry, Energy and Emerging Technology Research and Development
            </h1>
            <p class="mt-0.5 text-[10px] font-semibold uppercase text-slate-200/85">
              DOST-PCIEERD · Taguig City, Metro Manila
            </p>
            <div class="mt-2 flex flex-wrap gap-2">
              <span class="rounded-full bg-cyan-300 px-2 py-0.5 text-[10px] font-bold text-cyan-900">
                DMERT
              </span>
              <span class="hidden sm:block rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-slate-100">
                Disaster Mitigation and Emergency Response Team
              </span>
            </div>
          </div>
        </div>
        <div v-if="authStore.isLoggedIn" class="flex items-center gap-2 justify-end">
          <ThemeToggle />

          <button @click="logout" :disabled="isLoggingOut"
                  class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-cyan-700 px-3 py-2 text-xs font-semibold uppercase text-white shadow-md disabled:opacity-60">
            <i class="pi pi-sign-out"></i>
            <span class="hidden sm:inline">{{ isLoggingOut ? 'Logging out...' : 'Logout' }}</span>
          </button>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-5 sm:py-7">
      <slot />
    </main>

    <nav class="fixed bottom-6 left-1/2 z-30 -translate-x-1/2 rounded-full border border-slate-300 bg-white/95 p-1 shadow-xl backdrop-blur-md
              dark:border-slate-600 dark:bg-slate-800/95">
      <div class="flex gap-2">
        <RouterLink to="/checklist"
                    class="rounded-full px-8 py-3 font-semibold flex items-center gap-2 text-sm transition text-slate-600 hover:bg-slate-100
                          dark:text-slate-400 dark:hover:bg-slate-700"
                    active-class="bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-300">
          <i class="pi pi-check-square text-base"></i> 
          Checklist
        </RouterLink>
        <RouterLink to="/gobag-history"
                    class="rounded-full px-8 py-3 font-semibold flex items-center gap-2 text-sm transition text-slate-600 hover:bg-slate-100
                          dark:text-slate-400 dark:hover:bg-slate-700"
                    active-class="bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-300">
          <i class="pi pi-history text-base"></i> 
          History
        </RouterLink>
      </div>
    </nav>
  </div>
</template>