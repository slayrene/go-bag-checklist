<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import FAQs from '@/components/ui/FAQs.vue'
import LandingPageHeader from '@/components/shareable/LandingPageHeader.vue'
import ThemeToggle from '@/components/shareable/ThemeToggle.vue'
import { useThemeStore } from '@/stores/theme'
import { useAuthStore } from '@/stores/auth'
import MockChecklist from '@/components/ui/MockChecklist.vue'

const navOpen = ref(false)
const theme = useThemeStore()
const auth = useAuthStore()

const faqs = [
  {
    q: 'When should I submit my GoBag updates?',
    a: 'Submissions are done every end of semester: January–June for 1st semester, and July–December for 2nd semester. You should update your GoBag before each cycle ends.'
  },
  {
    q: 'Who can access my GoBag data?',
    a: 'Division representatives have access to your GoBags for cross-checking items and validating inventory to ensure accuracy and consistency.'
  },
  {
    q: 'Can I export my submission history?',
    a: 'Yes. Every user can export their GoBag submission history anytime, including past records and inventory updates.'
  }
];

const steps = [
  {
    icon: 'pi-briefcase',
    title: 'Check GoBag',
    desc: 'Open your GoBag and log in to the system. You will see the expected inventory list inside.'
  },
  {
    icon: 'pi-check-square',
    title: 'Record Items',
    desc: 'Count each item and input the quantity. Add remarks on anything damaged, expired, or missing.'
  },
  {
    icon: 'pi-chart-line',
    title: 'View Status',
    desc: 'GoBag automatically evaluates your entries and shows the status: Complete, Low, or Missing.'
  },
  {
    icon: 'pi-upload',
    title: 'Submit & You\'re Done',
    desc: 'One tap to submit. Your submission is timestamped and saved automatically.'
  }
]

const gridStyle = computed(() => {
  const gridColor = theme.isDark ? '#94A3B840' : '#dde1e9'
  return {
    backgroundImage: `linear-gradient(${gridColor} 1px, transparent 1px), linear-gradient(90deg, ${gridColor} 1px, transparent 1px)`,
    backgroundSize: '40px 40px',
  }
})

const toggleNav = () => {
  navOpen.value = !navOpen.value
}

const loginWithMicrosoft = () => {
  auth.redirectToAzure()
}

let observer = null

onMounted(() => {
  theme.initializeTheme()

  observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('opacity-100', 'translate-y-0')
          entry.target.classList.remove('opacity-0', 'translate-y-4')
        }
      })
    },
    { threshold: 0.15 }
  )

  document.querySelectorAll('.reveal').forEach(el => observer?.observe(el))
})

onBeforeUnmount(() => {
  observer?.disconnect()
})
</script>

<template>
  <div :class="{ dark: theme.isDark }" class="min-h-screen bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <nav id="gobag-nav"
      class="fixed top-0 inset-x-0 z-40 h-16 bg-white/90 text-slate-900 border-b border-slate-200/70 backdrop-blur dark:bg-[#1E3E62]/95 dark:text-white dark:border-white/10">
      <div class="flex items-center justify-between h-full max-w-6xl px-4 mx-auto lg:px-12">
        <div class="flex items-center gap-6">
          <a href="#" class="flex items-center gap-2 text-slate-900 dark:text-white">
            <div class="flex items-center justify-center w-8 h-8 text-lg rounded-md">
              <img src="/logo.png" alt="GoBag Logo">
            </div>
            <span class="text-xl font-black tracking-[0.16em] leading-none">GO<span class="text-[#477ad8]">BAG</span></span>
          </a>
          <div class="hidden md:flex items-center gap-3 text-xs tracking-[0.14em] text-slate-500 dark:text-white/60 font-mono">
            <span class="w-px h-6 bg-slate-300 dark:bg-white/20"></span>
            <span>DOST - PCIEERD</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <div
            :class="[ 'items-center gap-1 text-sm font-semibold text-slate-700 dark:text-white/70 md:flex',
              navOpen
                ? 'flex flex-col absolute left-0 right-0 top-16 bg-white px-4 pb-4 md:static md:bg-transparent md:px-0 md:pb-0 dark:bg-[#1E3E62]'
                : 'hidden md:flex'
            ]"
          >
            <a href="#how" class="px-3 py-2 rounded-md hover:text-slate-900 hover:bg-slate-100 dark:hover:text-white dark:hover:bg-white/10">How It Works</a>
            <a href="#faqs" class="px-3 py-2 rounded-md hover:text-slate-900 hover:bg-slate-100 dark:hover:text-white dark:hover:bg-white/10">FAQs</a>
          </div>
          <ThemeToggle />
          <button class="text-2xl md:hidden text-slate-700 dark:text-white/80" @click="toggleNav">☰</button>
        </div>
      </div>
    </nav>

    <main class="pt-10 md:pt-5">
      <section class="flex flex-col" id="hero">
        <div class="relative flex flex-col justify-center items-center gap-8 px-6 py-10 md:px-12 md:pt-20  text-center bg-linear-to-br from-slate-50 via-white to-blue-50 text-slate-900 dark:bg-linear-to-br dark:from-slate-950 dark:via-slate-900 dark:to-slate-900/50 dark:text-white overflow-hidden">
          <div class="absolute top-0 right-0 w-96 h-96 bg-blue-200/30 rounded-full blur-3xl -z-10 dark:bg-blue-500/10"></div>
          <div class="absolute bottom-0 left-0 w-72 h-72 bg-cyan-200/20 rounded-full blur-3xl -z-10 dark:bg-cyan-500/10"></div>
          <div class="max-w-5xl">
            <LandingPageHeader
              class="w-full [&>h2]:text-[clamp(38px,5.2vw,68px)] [&>h2]:leading-[0.95] [&>h2]:tracking-[0.01em]"
              miniTitle="DOST PCIEERD | DMERT"
              title="GoBag Monitoring Checklist"
              description="Check your gobag in minutes, log what's there and what's missing, and submit proof of your check-in"
              theme="dark"/>
          </div>
          <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-3">
            <a href="#how"
              class="group inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold border-2 border-slate-300 text-slate-700 rounded-lg hover:border-slate-400 hover:bg-slate-100 dark:border-slate-600 dark:text-white/90 dark:hover:border-slate-500 dark:hover:bg-slate-800/50">
              <span class="pi pi-arrow-down text-xs group-hover:translate-y-1 transition-transform"></span>
              See how it works
            </a>
            <button @click="loginWithMicrosoft"
              class="inline-flex cursor-pointer items-center gap-2 px-6 py-3 rounded-lg text-sm font-semibold bg-[#1E3E62] text-white hover:bg-[#152847] dark:bg-[#2d5fa3] dark:hover:bg-[#1E3E62] transition-colors shadow-md hover:shadow-lg">
              <span class="pi pi-microsoft text-sm"></span>
              Login with Microsoft
            </button>
          </div>
        </div>

        <div class="relative w-full bg-[#f4f5f7] dark:bg-slate-900 flex items-center justify-center px-6 py-16 overflow-hidden border-t border-b border-[#dde1e9] dark:border-slate-800">
          <div class="absolute inset-0 opacity-60" :style="gridStyle"></div>
          <div class="relative w-full max-w-5xl">
            <MockChecklist />
            <div class="absolute -left-3 -bottom-3 bg-white dark:bg-slate-900 text-green-600 dark:text-green-400 border border-[#dde1e9] dark:border-slate-800 rounded-xl px-4 py-3 text-sm shadow-xl font-semibold">
              ✓ Ready to submit
            </div>
          </div>
        </div>
      </section>

      <section id="how" class="px-5 py-20 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border-t border-[#dde1e9] dark:border-slate-800">
        <div class="relative pointer-events-none">
          <div class="absolute top-0 right-0 w-96 h-96 bg-blue-200/10 rounded-full blur-3xl -z-10 dark:bg-blue-500/5"></div>
          <div class="absolute bottom-0 left-0 w-72 h-72 bg-cyan-200/10 rounded-full blur-3xl -z-10 dark:bg-cyan-500/5"></div>
        </div>
        <div class="relative max-w-6xl mx-auto">
          <LandingPageHeader  miniTitle="Process"
                              title="HOW IT WORKS"
                              description="Four simple steps: pick, count, check, submit. That's it."
                              theme="dark"/>

          <div class="relative mt-12 transition-all duration-500 translate-y-4 opacity-0 reveal" style="transition-delay:0.12s">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4 relative">
              <article v-for="(step, index) in steps" :key="step.title"
                      class="group relative flex flex-col p-7 border rounded-2xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50
                      hover:bg-slate-100 dark:hover:bg-slate-800/50 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm hover:shadow-md hover:-translate-y-1">
                <div class="flex items-start justify-between mb-5">
                  <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-[#1E3E62] text-white shadow-lg group-hover:scale-105 transition-transform duration-300">
                    <span class="pi text-2xl" :class="step.icon"></span>
                  </div>
                  <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 text-[12px] font-black tracking-[0.08em]">
                    {{ String(index + 1).padStart(2, '0') }}
                  </span>
                </div>
                <div class="space-y-3 flex-1">
                  <div class="text-lg font-semibold leading-tight text-slate-900 dark:text-slate-100"> {{ step.title }} </div>
                  <div class="text-sm leading-7 text-slate-600 dark:text-slate-400"> {{ step.desc }} </div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section id="faqs" class="px-5 py-20 bg-linear-to-b from-slate-50 to-white dark:from-slate-900 dark:to-slate-950 text-slate-900 dark:text-slate-100 border-t border-[#dde1e9] dark:border-slate-800">
        <div class="max-w-6xl mx-auto">
          <LandingPageHeader  miniTitle="FAQs"
                              title="Common Questions"
                              description="Everything you need to know to get started and stay on track."
                              theme="teal"/>
          <div class="mt-10">
            <FAQs :faqs="faqs" />
          </div>
        </div>
      </section>

      <footer class="bg-linear-to-b from-slate-950 to-slate-900 text-white dark:bg-linear-to-b dark:from-slate-950 dark:to-slate-900 border-t border-white/10 dark:border-slate-800">
        <div class="flex items-center justify-between max-w-6xl gap-3 px-6 py-6 mx-auto font-mono md:flex-wrap md:px-10 text-white/60 dark:text-slate-400">
          <span class="text-[10px] md:text-[12px]">© 2026 PCIEERD. All rights reserved.</span>
          <div class="flex gap-4 text-xl text-slate-400 dark:text-slate-300">
            <a href="https://www.facebook.com/pcieerd" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="hover:text-blue-500 dark:hover:text-blue-400 transition-colors duration-300 hover:scale-110">
              <i class="text-blue-600 dark:text-blue-500 cursor-pointer pi pi-facebook"></i>
            </a>
            <a href="https://www.youtube.com/@DOSTPCIEERDNexusOfInnovation" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="hover:text-red-500 dark:hover:text-red-400 transition-colors duration-300 hover:scale-110">
              <i class="text-red-600 dark:text-red-500 cursor-pointer pi pi-youtube"></i>
            </a>
            <a href="https://www.instagram.com/dostpcieerd/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="hover:text-pink-500 dark:hover:text-pink-400 transition-colors duration-300 hover:scale-110">
              <i class="text-pink-500 dark:text-pink-400 cursor-pointer pi pi-instagram"></i>
            </a>
          </div>
        </div>
      </footer>
    </main>
  </div>
</template>
