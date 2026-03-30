<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import FAQs from '@/components/ui/FAQs.vue'
import LandingPageHeader from '@/components/shareable/LandingPageHeader.vue'

const themeStorageKey = 'gobag-theme'
const navOpen = ref(false)
const isDark = ref(localStorage.getItem(themeStorageKey) === 'dark')
const router = useRouter()

const bandStats = [
  { value: '100%',        label: 'Audit Trail' },
  { value: '<10min',      label: 'Per Checking' },
  { value: 'Semestral',   label: 'Compliance Cycle' }
]

const mockBags = [
  { name: 'PCMD',     fill: '90%', qty: '9/10', status: 'Complete', barColor: 'bg-[#78B9B5]', pillTone: 'bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/30' },
  { name: 'ITMU',     fill: '50%', qty: '5/10', status: 'Low',      barColor: 'bg-[#1E3E62]', pillTone: 'bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25' },
  { name: 'PCIEERD',  fill: '20%', qty: '2/10', status: 'Missing',  barColor: 'bg-[#2FA4D7]', pillTone: 'bg-[#e3e8f2] text-[#0f2438] border-[#0f2438]/30' }
]

const features = [
  {
    title: 'Live Dashboard',
    desc: 'See complete, low, and missing bags in one view.'
  },
  {
    title: 'Guided Checklists',
    desc: 'Inspect each bag with clear item-by-item steps.'
  },
  {
    title: 'Audit-Ready Records',
    desc: 'Keep timestamped logs for reports and compliance reviews.'
  },
  {
    title: 'Smart Alerts',
    desc: 'Get notified when stock is low or inspections are overdue.'
  }
]

const faqs = [
  {
    q: 'How often should I inspect?',
    a: 'We match your semestral cadence. Each cycle, you log current quantities and GoBag highlights what’s low or missing.'
  },
  {
    q: 'Who gets access?',
    a: 'Your internal teams—inspectors, coordinators, and leads—so everyone works from the same source of truth.'
  },
  {
    q: 'Can I export reports?',
    a: 'Yes. Export history, low/missing summaries, and performance snapshots for your reviews or audits.'
  }
]

const steps = [
  {
    icon: 'pi-briefcase',
    title: 'Select the Bag',
    desc: 'Open GoBag, pick your bag, and see its last inspection and current status before you start.'
  },
  {
    icon: 'pi-check-square',
    title: 'Log Each Item',
    desc: 'Work through the checklist. Tap quantities and add notes for anything expiring, damaged, or flagged.'
  },
  {
    icon: 'pi-chart-line',
    title: 'Status Auto-Calculates',
    desc: 'Statuses auto-update as you type—Complete, Low, or Missing—so you never choose from a menu.'
  },
  {
    icon: 'pi-upload',
    title: 'Submit & Archive',
    desc: 'Submit in one tap. Every detail is timestamped, named, and ready for your next review or audit.'
  }
]

const gridStyle = computed(() => {
  const gridColor = isDark.value ? '#94A3B840' : '#dde1e9'
  return {
    backgroundImage: `linear-gradient(${gridColor} 1px, transparent 1px), linear-gradient(90deg, ${gridColor} 1px, transparent 1px)`,
    backgroundSize: '40px 40px',
  }
})

const toggleNav = () => {
  navOpen.value = !navOpen.value
}

const toggleTheme = () => {
  isDark.value = !isDark.value
}

const applyTheme = () => {
  document.documentElement.classList.toggle('dark', isDark.value)
  localStorage.setItem(themeStorageKey, isDark.value ? 'dark' : 'light')
}

watch(isDark, applyTheme, { immediate: true })

let observer = null

onMounted(() => {
  const params    = new URLSearchParams(window.location.search)
  const authToken = params.get('token')

  if (authToken) {
    localStorage.setItem('auth_token', authToken)
    params.delete('token')
    params.delete('provider')

    const query = params.toString()
    const nextUrl = `${window.location.pathname}${query ? `?${query}` : ''}${window.location.hash}`
    window.history.replaceState({}, '', nextUrl)
  }

  const storedToken = localStorage.getItem('auth_token')
  if (storedToken) {
    router.replace({
      path: '/categories',
    })
    return
  }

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

const loginWithMicrosoft = () => {
  const backendUrl      = import.meta.env.VITE_BASE_URL
  window.location.href  = `${backendUrl}v1/auth/azure/redirect`
}

</script>

<template>
  <div :class="{ dark: isDark }" class="min-h-screen bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <nav id="gobag-nav"
      class="fixed top-0 inset-x-0 z-40 h-16 bg-white/90 text-slate-900 border-b border-slate-200/70 backdrop-blur dark:bg-[#1E3E62]/95 dark:text-white dark:border-white/10">
      <div class="flex items-center justify-between h-full max-w-6xl px-4 mx-auto lg:px-12">
        <div class="flex items-center gap-6">
          <a href="#" class="flex items-center gap-2 text-slate-900 dark:text-white">
            <div class="flex items-center justify-center w-8 h-8 text-lg rounded-md">
              <img src="/logo.png" alt="GoBag Logo">
            </div>
            <span class="text-xl font-black tracking-[0.16em] leading-none">GO<span class="text-[#78B9B5]">BAG</span></span>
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
            <a href="#features" class="px-3 py-2 rounded-md hover:text-slate-900 hover:bg-slate-100 dark:hover:text-white dark:hover:bg-white/10">Features</a>
            <a href="#how" class="px-3 py-2 rounded-md hover:text-slate-900 hover:bg-slate-100 dark:hover:text-white dark:hover:bg-white/10">How It Works</a>
            <a href="#faqs" class="px-3 py-2 rounded-md hover:text-slate-900 hover:bg-slate-100 dark:hover:text-white dark:hover:bg-white/10">FAQs</a>
          </div>
          <button
            class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-md cursor-pointer text-slate-900 bg-slate-100 hover:bg-slate-200 dark:text-white dark:bg-white/10 dark:hover:bg-white/20"
            @click="toggleTheme">
            <i v-if="isDark" class="pi pi-sun"></i>
            <i v-else class="pi pi-moon"></i>
          </button>
          <button href="#cta" @click="loginWithMicrosoft"
            class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold bg-[#1E3E62] text-white hover:bg-[#163451]">
            Login
          </button>
          <button class="text-2xl md:hidden text-slate-700 dark:text-white/80" @click="toggleNav">☰</button>
        </div>
      </div>
    </nav>

    <main class="pt-16">
      <section class="grid min-h-screen lg:grid-cols-2" id="hero">
        <div class="relative flex flex-col justify-start items-center gap-6 px-6 pt-20 pb-14 text-center bg-white text-slate-900 dark:bg-slate-950 dark:text-white md:px-12 lg:justify-center lg:py-14 lg:-translate-y-20 lg:items-start lg:text-left">
          <LandingPageHeader
            class="w-full [&>h2]:text-[clamp(38px,5.2vw,68px)] [&>h2]:leading-[0.95] [&>h2]:tracking-[0.01em]"
            miniTitle="DOST PCIEERD | DMERT"
            title="Go Bag<br />Monitoring Checklist"
            description="See every go bag at a glance, log what changed in seconds, and ship proof-perfect reports without chasing spreadsheets."
            theme="dark"/>
          <div class="flex flex-wrap items-center justify-center gap-3 lg:justify-start">
            <a href="#how"
              class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold border rounded-lg border-slate-300 text-slate-700 hover:border-slate-500 dark:border-white/25 dark:text-white/80 dark:hover:border-white/60">
              See how it works
            </a>
            <a href="#cta"
              class="inline-flex items-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold bg-[#1E3E62] text-white shadow-lg shadow-[#1E3E62]/30 hover:bg-[#163451]">
              Login
            </a>
          </div>
          <div class="flex w-full items-start justify-between gap-2 pt-6 border-t border-slate-200 dark:border-white/10 lg:flex-wrap lg:justify-start lg:gap-8">
            <div v-for="stat in bandStats" :key="stat.label" class="flex-1 min-w-0 space-y-1 text-center lg:flex-none lg:min-w-0 lg:text-left">
              <div class="text-base sm:text-2xl lg:text-3xl font-black tracking-wide">{{ stat.value }}</div>
              <div class="text-[9px] sm:text-[11px] uppercase tracking-[0.08em] lg:tracking-[0.16em] text-slate-500 dark:text-white/50 font-mono">{{ stat.label }}</div>
            </div>
          </div>
        </div>

        <div class="relative bg-[#f4f5f7] dark:bg-slate-900 flex items-center justify-center px-6 py-14 overflow-hidden">
          <div class="absolute inset-0 opacity-60" :style="gridStyle"></div>
          <div class="relative w-full max-w-xl">
            <div class="bg-white dark:bg-slate-900 border border-[#dde1e9] dark:border-slate-800 rounded-2xl shadow-2xl overflow-hidden relative">
              <div class="bg-[#1E3E62] px-4 py-3 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#e91d1d]"></span>
                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                <div class="flex-1 h-4 mx-3 rounded bg-white/10"></div>
                <span class="text-[10px] font-mono text-white/60 tracking-widest">gobag · dashboard</span>
              </div>
              <div class="p-5 space-y-4">
                <div class="text-[11px] font-mono uppercase tracking-[0.14em] text-[#8a94a6] dark:text-slate-400">Checklist Overview · FIRST SEMESTER 2026</div>
                <div class="grid grid-cols-3 gap-2 text-sm text-center">
                  <div class="bg-[#f4f5f7] dark:bg-slate-800 rounded-lg p-3 border border-[#eaecf0] dark:border-slate-700">
                    <p class="font-mono text-xl font-semibold text-green-500">1</p>
                    <p class="text-[10px] uppercase tracking-[0.12em] text-[#8a94a6] dark:text-slate-400 font-mono">Complete</p>
                  </div>
                  <div class="bg-[#f4f5f7] dark:bg-slate-800 rounded-lg p-3 border border-[#eaecf0] dark:border-slate-700">
                    <p class="font-mono text-xl font-semibold text-amber-600">1</p>
                    <p class="text-[10px] uppercase tracking-[0.12em] text-[#8a94a6] dark:text-slate-400 font-mono">Low</p>
                  </div>
                  <div class="bg-[#f4f5f7] dark:bg-slate-800 rounded-lg p-3 border border-[#eaecf0] dark:border-slate-700">
                    <p class="font-mono text-xl font-semibold text-red-600">1</p>
                    <p class="text-[10px] uppercase tracking-[0.12em] text-[#8a94a6] dark:text-slate-400 font-mono">Missing</p>
                  </div>
                </div>
                <div class="space-y-3">
                  <div v-for="bag in mockBags" :key="bag.name"
                    class="flex items-center gap-3 border border-[#dde1e9] dark:border-slate-800 rounded-lg p-3 bg-white dark:bg-slate-900">
                    <span :class="['w-1.5 rounded', bag.barColor]"></span>
                    <div class="flex-1">
                      <p class="text-[13px] font-semibold text-[#1E3E62] dark:text-slate-100">{{ bag.name }}</p>
                      <div class="h-1.5 mt-2 rounded bg-[#eaecf0] dark:bg-slate-800 overflow-hidden">
                        <div class="h-full rounded" :class="bag.barColor" :style="{ width: bag.fill }"></div>
                      </div>
                    </div>
                    <span class="text-[11px] font-mono text-[#8a94a6] dark:text-slate-400">{{ bag.qty }}</span>
                    <span :class="['inline-flex items-center rounded-full border text-[10px] font-mono px-3 py-1', bag.pillTone]">
                      {{ bag.status }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div class="absolute -left-3 -bottom-3 bg-white dark:bg-slate-900 text-[#1E3E62] dark:text-slate-100 border border-[#dde1e9] dark:border-slate-800 rounded-xl px-4 py-3 text-sm shadow-xl">
              ✓ GO-Bag validated
            </div>
          </div>
        </div>
      </section>

      <div class="bg-[#1E3E62] h-20 md:h-30 text-white dark:bg-[#163451] px-2 md:px-12 py-6 flex flex-wrap items-center justify-center">
        <div class="flex flex-wrap items-center justify-center gap-6 mx-auto">
          <template v-for="(stat, index) in bandStats" :key="stat.label">
            <div class="text-center">
              <div class="font-mono text-base font-semibold md:text-xl">
                {{ stat.value }}
              </div>

              <div class="text-[8px] md:text-[10px] font-mono uppercase tracking-[0.16em] text-white/70">
                {{ stat.label }}
              </div>
            </div>

            <div v-if="index !== bandStats.length - 1" class="w-px h-9 bg-white/25"></div>
          </template>
        </div>
      </div>

      <section id="features" class="px-5 py-20 bg-white md:px-8 dark:bg-slate-950">
        <div class="max-w-6xl mx-auto">
          <LandingPageHeader miniTitle="Core Capabilities"
                              title="FEATURES."
                              description="Everything your team needs to inspect bags quickly and keep clear records."
                              theme="dark" />

          <div class="grid gap-4 mt-8 md:grid-cols-2">
            <article v-for="(feat, index) in features" :key="feat.title"
                      class="p-6 transition-all duration-500 translate-y-4 opacity-0 border rounded-2xl reveal border-[#dde1e9] dark:border-slate-800 bg-[#f8fafc] dark:bg-slate-900"
              :style="{ transitionDelay: `${index * 0.08 + 0.1}s` }">
              <div class="mb-3 text-xs font-mono tracking-[0.14em] text-[#8a94a6] dark:text-slate-400">FEATURE {{ String(index + 1).padStart(2, '0') }}</div>
              <h3 class="text-lg font-semibold text-[#1E3E62] dark:text-slate-100">{{ feat.title }}</h3>
              <p class="mt-2 text-sm leading-7 text-[#4a5568] dark:text-slate-300">{{ feat.desc }}</p>
            </article>
          </div>
        </div>
      </section>

      <section id="how" class="py-20 px-5 md:px-8 bg-[#1E3E62] text-white relative overflow-hidden dark:bg-[#163451]">
        <div class="absolute inset-0 pointer-events-none bg-[radial-gradient(circle_at_top_right,rgba(120,185,181,0.20),transparent_55%)]"></div>
        <div class="relative max-w-6xl mx-auto">
          <LandingPageHeader  miniTitle="Process"
                              title="HOW IT WORKS."
                              description="Follow the same four steps every time so you always know what's next and nothing gets missed."
                              theme="light"/>

          <div class="relative mt-12 transition-all duration-500 translate-y-4 opacity-0 reveal" style="transition-delay:0.12s">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
              <article v-for="(step, index) in steps" :key="step.title"
                        class="relative flex flex-col p-6 border rounded-2xl border-white/15 bg-white/10 backdrop-blur shadow-xl">
                  <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/20 text-white text-[12px] font-black tracking-[0.08em]">
                    {{ String(index + 1).padStart(2, '0') }}
                  </span>
                <div class="mt-4 space-y-2">
                  <div class="text-lg font-semibold leading-tight text-white">{{ step.title }}</div>
                  <div class="text-sm leading-7 text-white/75">{{ step.desc }}</div>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>
      <section id="faqs" class="px-5 py-20 bg-[#f4f5f7] dark:bg-slate-900">
        <div class="max-w-6xl mx-auto">
          <LandingPageHeader  miniTitle="FAQs"
                              title="Frequently Asked Questions"
                              description="Key points on semestral cycles and who can access the platform."
                              theme="teal"/>
          <FAQs :faqs="faqs" />
        </div>
      </section>

      <footer class="bg-[#0f1f3d] text-white dark:bg-slate-950 border-t border-white/10">
        <div class="flex items-center justify-between max-w-6xl gap-3 px-6 py-4 mx-auto font-mono border-t md:flex-wrap md:border-white/10 md:px-10 text-white/50">
          <span class="text-[10px] md:text-[12px]">© 2026 PCIEERD. All rights reserved.</span>
          <div class="flex gap-4 text-xl text-gray-700">
            <a href="https://www.facebook.com/pcieerd" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
              <i class="text-blue-600 cursor-pointer pi pi-facebook"></i>
            </a>
            <a href="https://www.youtube.com/@DOSTPCIEERDNexusOfInnovation" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
              <i class="text-red-600 cursor-pointer pi pi-youtube"></i>
            </a>
            <a href="https://www.instagram.com/dostpcieerd/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
              <i class="text-pink-500 cursor-pointer pi pi-instagram"></i>
            </a>
          </div>
        </div>
      </footer>
    </main>
  </div>
</template>
