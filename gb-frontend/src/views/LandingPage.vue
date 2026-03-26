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
          <a href="#cta"
            class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-md text-sm font-semibold bg-[#1E3E62] text-white hover:bg-[#163451]">
            Login
          </a>
          <button class="text-2xl md:hidden text-slate-700 dark:text-white/80" @click="toggleNav">☰</button>
        </div>
      </div>
    </nav>

    <main class="pt-16">
      <section class="grid min-h-screen lg:grid-cols-2" id="hero">
        <div class="relative flex flex-col gap-6 px-6 bg-white text-slate-900 dark:bg-slate-950 dark:text-white py-14 md:px-12">
          <p class="inline-flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.18em] text-slate-500 dark:text-white/60">
            <span class="w-6 h-px bg-[#78B9B5] inline-block"></span>
             DOST PCIEERD | DMERT 
          </p>
          <h1 class="font-black text-[clamp(40px,5.6vw,68px)] leading-none tracking-[0.02em]">
            Go Bag<br />
            Monitoring Checklist
          </h1>
          <p class="max-w-xl text-base leading-relaxed sm:text-lg text-slate-600 dark:text-white/70">
            See every go bag at a glance, log what changed in seconds, and ship proof-perfect reports without chasing spreadsheets.
          </p>
          <div class="flex flex-wrap items-center gap-3">
            <a href="#how"
              class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold border rounded-lg border-slate-300 text-slate-700 hover:border-slate-500 dark:border-white/25 dark:text-white/80 dark:hover:border-white/60">
              See how it works
            </a>
            <a href="#cta"
              class="inline-flex items-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold bg-[#1E3E62] text-white shadow-lg shadow-[#1E3E62]/30 hover:bg-[#163451]">
              Login
            </a>
          </div>
          <!-- <div class="flex flex-wrap gap-8 pt-6 border-t border-slate-200 dark:border-white/10">
            <div v-for="stat in heroStats" :key="stat.label" class="space-y-1">
              <div class="text-3xl font-black tracking-wide">{{ stat.value }}</div>
              <div class="text-[11px] uppercase tracking-[0.16em] text-slate-500 dark:text-white/50 font-mono">{{ stat.label }}</div>
            </div>
          </div> -->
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
          <div class="space-y-3 transition-all duration-500 translate-y-4 opacity-0 reveal">
            <div class="inline-flex items-center gap-3 text-[#1E3E62] font-mono text-[11px] uppercase tracking-[0.18em]">
              <span class="w-5 h-0.5 bg-[#1E3E62]"></span>Core Capabilities
            </div>
            <h2 class="text-4xl sm:text-5xl font-black leading-tight text-[#1E3E62] dark:text-slate-100">BUILT FOR<br />YOUR DAILY FLOWS.</h2>
            <p class="text-lg text-[#4a5568] dark:text-slate-300 max-w-2xl leading-relaxed">Log checks in the field, hand off tasks, and export proof without second guessing what the system wants from you.</p>
          </div>

          <div class="grid gap-12 mt-12 lg:grid-cols-2">
            <div class="space-y-0 transition-all duration-500 translate-y-4 opacity-0 reveal" style="transition-delay:0.1s">
              <div
                v-for="(feat, idx) in features"
                :key="feat.title"
                class="flex gap-4 py-6 border-b border-[#dde1e9] dark:border-slate-800 first:border-t"
              >
                <div class="text-4xl font-black text-[#dfe3eb] dark:text-slate-700 w-12">{{ String(idx + 1).padStart(2, '0') }}</div>
                <div class="space-y-2">
                  <div class="font-semibold text-[#1E3E62] dark:text-slate-100 text-lg">{{ feat.title }}</div>
                  <div class="text-sm text-[#4a5568] dark:text-slate-300 leading-7">{{ feat.desc }}</div>
                  <div class="flex flex-wrap gap-2">
                    <span
                      v-for="tag in feat.tags"
                      :key="tag"
                      class="font-mono text-[11px] bg-[#f4f5f7] dark:bg-slate-900 text-[#8a94a6] dark:text-slate-300 border border-[#dde1e9] dark:border-slate-800 px-3 py-1 rounded-full"
                    >
                      {{ tag }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="transition-all duration-500 translate-y-4 opacity-0 reveal" style="transition-delay:0.2s">
                <div class="bg-white dark:bg-slate-900 border border-[#dde1e9] dark:border-slate-800 rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-[#1E3E62] px-4 py-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#78B9B5]"></span>
                    <span class="w-2 h-2 rounded-full bg-[#1E3E62]"></span>
                    <span class="w-2 h-2 rounded-full bg-white/70"></span>
                    <span class="text-[11px] font-mono text-white/80 tracking-[0.08em]">Main Office Kit · Inspection</span>
                </div>
                <div class="p-5">
                  <div class="flex items-center justify-between mb-4 text-sm">
                    <div class="font-semibold text-[#1E3E62] dark:text-slate-100">Checklist · 10 items</div>
                    <div class="flex gap-2">
                      <span class="inline-flex items-center rounded-full border text-[10px] font-mono px-3 py-1 bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/25">7 ok</span>
                      <span class="inline-flex items-center rounded-full border text-[10px] font-mono px-3 py-1 bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25">2 low</span>
                      <span class="inline-flex items-center rounded-full border text-[10px] font-mono px-3 py-1 bg-[#e3e8f2] text-[#0f2438] border-[#0f2438]/30">1 missing</span>
                    </div>
                  </div>

                  <div class="space-y-2">
                    <div
                      v-for="item in checklist"
                      :key="item.name"
                      class="grid grid-cols-[12px,1fr,90px,70px,100px] items-center gap-3 border border-[#dde1e9] dark:border-slate-800 rounded-lg px-3 py-3"
                      :class="item.border"
                    >
                      <span class="w-2 h-2 rounded-full" :class="item.dot"></span>
                      <span class="text-[13px] font-semibold">{{ item.name }}</span>
                      <div class="w-full h-1.5 rounded bg-[#eaecf0] dark:bg-slate-800 overflow-hidden">
                        <div class="h-full rounded" :class="item.bar" :style="{ width: item.fill }"></div>
                      </div>
                      <span class="text-[11px] font-mono text-[#8a94a6] dark:text-slate-400 text-right">{{ item.qty }}</span>
                      <span :class="['inline-flex items-center rounded-full border text-[10px] font-mono px-3 py-1', item.pill]">{{ item.status }}</span>
                    </div>
                  </div>

                  <div class="flex justify-end mt-4">
                    <div class="px-4 py-2 rounded-lg bg-[#1E3E62] text-white text-xs font-semibold">Submit Inspection ✓</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="how" class="py-20 px-5 md:px-8 bg-[#1E3E62] text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-5" :style="stripeStyle"></div>
        <div class="relative max-w-6xl mx-auto">
          <div class="space-y-3 transition-all duration-500 translate-y-4 opacity-0 reveal">
            <div class="inline-flex items-center gap-3 text-[#78B9B5] font-mono text-[11px] uppercase tracking-[0.18em]">
              <span class="w-5 h-0.5 bg-[#78B9B5]"></span>Process
            </div>
            <h2 class="text-4xl font-black leading-tight text-white sm:text-5xl">HOW IT WORKS.</h2>
            <p class="max-w-2xl text-lg leading-relaxed text-white/75">Follow the same four steps every time so you always know what's next and nothing gets missed.</p>
          </div>

          <div class="transition-all duration-500 translate-y-4 opacity-0 reveal" style="transition-delay:0.12s">
            <div class="relative grid gap-5 mt-12 md:grid-cols-2 xl:grid-cols-4">
              <div class="absolute left-[22px] top-0 bottom-0 w-px bg-white/15 md:hidden"></div>
              <div v-for="(step, idx) in steps" :key="step.title"
                  class="relative flex flex-col gap-3 p-6 border shadow-xl rounded-2xl border-white/15 bg-white/10 backdrop-blur md:border-white/10">
                <div class="flex items-center gap-3 md:gap-2">
                  <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-[12px] font-black tracking-[0.08em]">
                    {{ String(idx + 1).padStart(2, '0') }}
                    <span class="absolute inset-0 hidden border rounded-full md:block border-white/20"></span>
                  </span>
                  <i :class="['pi', step.icon, 'text-xl md:text-lg']"></i>
                  <span class="flex-1 hidden h-px xl:block bg-white/20"></span>
                </div>
                <div class="pl-0 space-y-2 md:pl-0">
                  <div class="text-lg font-semibold leading-tight">{{ step.title }}</div>
                  <div class="text-sm leading-7 text-white/75">{{ step.desc }}</div>
                </div>
                <span v-if="idx !== steps.length - 1" class="absolute w-px h-5 left-5 -bottom-5 bg-white/25 md:hidden"></span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section id="faqs" class="px-5 py-20 bg-[#f4f5f7] dark:bg-slate-900">
        <div class="max-w-6xl mx-auto">
          <div class="space-y-3 transition-all duration-500 translate-y-4 opacity-0 reveal">
            <div class="inline-flex items-center gap-3 text-[#3265a0] font-mono text-[11px] uppercase tracking-[0.18em]">
              <span class="w-5 h-0.5 bg-[#295383]"></span>FAQs 
            </div>
            <h2 class="text-4xl sm:text-5xl font-black leading-tight text-[#1E3E62] dark:text-slate-100">Frequently Asked Questions</h2>
            <p class="text-lg text-[#4a5568] dark:text-slate-300 max-w-2xl leading-relaxed">Key points on semestral cycles and who can access the platform.</p>
          </div>

          <div class="mt-10 divide-y divide-[#dde1e9] rounded-2xl border border-[#dde1e9] bg-white shadow-sm dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900">
            <div v-for="(faq, idx) in faqs" :key="faq.q" class="group">
              <button type="button"
                class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left transition hover:bg-[#eef5f7] dark:hover:bg-slate-800 cursor-pointer"
                @click="toggleFaq(idx)"
              >
                <div class="flex items-start gap-3">
                  <div class="mt-1 h-2 w-2 rounded-full bg-[#78B9B5]"></div>
                  <p class="text-base font-semibold text-[#1E3E62] dark:text-slate-100">{{ faq.q }}</p>
                </div>
                <span
                  :class="[
                    'text-xl font-semibold text-[#1E3E62] transition-transform duration-200',
                    openFaq === idx ? 'rotate-45' : ''
                  ]">
                  +
                </span>
              </button>
              <div
                v-if="openFaq === idx"
                class="px-5 pb-5 text-sm leading-7 text-[#4a5568] dark:text-slate-300"
              >
                {{ faq.a }}
              </div>
            </div>
          </div>
        </div>
      </section>

      <footer class="bg-[#0f1f3d] text-white dark:bg-slate-950 border-t border-white/10">
        <div class="flex items-center justify-between max-w-6xl gap-3 px-6 py-4 mx-auto font-mono border-t md:flex-wrap md:border-white/10 md:px-10 text-white/50">
          <span class="text-[10px] md:text-[12px]">© 2026 PCIEERD. All rights reserved.</span>
          <div class="flex gap-4 text-xl text-gray-700">
            <i class="text-blue-600 cursor-pointer pi pi-facebook"></i>
            <i class="text-red-600 cursor-pointer pi pi-youtube"></i>
            <i class="text-pink-500 cursor-pointer pi pi-instagram"></i>
          </div>
        </div>
      </footer>
    </main>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'

const themeStorageKey = 'gobag-theme'
const navOpen = ref(false)
const isDark = ref(false)

const bandStats = [
  { value: '100%',      label: 'Audit Trail' },
  { value: '<10min',     label: 'Per Checking' },
  { value: 'Semestral', label: 'Compliance Cycle' }
]

const mockBags = [
  { name: 'PCMD',     fill: '90%', qty: '9/10', status: 'Complete', barColor: 'bg-[#78B9B5]', pillTone: 'bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/30' },
  { name: 'ITMU',     fill: '50%', qty: '5/10', status: 'Low',      barColor: 'bg-[#1E3E62]', pillTone: 'bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25' },
  { name: 'PCIEERD',  fill: '20%', qty: '2/10', status: 'Missing',  barColor: 'bg-[#2FA4D7]', pillTone: 'bg-[#e3e8f2] text-[#0f2438] border-[#0f2438]/30' }
]

const checklist = [
  { name: 'Band-aids', qty: '20/20', fill: '100%', dot: 'bg-[#78B9B5]', bar: 'bg-[#78B9B5]', pill: 'bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/25', border: 'border-l-[3px] border-l-[#78B9B5]', status: 'Complete' },
  { name: 'Gauze Pads', qty: '8/10', fill: '80%', dot: 'bg-[#1E3E62]', bar: 'bg-[#1E3E62]', pill: 'bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25', border: 'border-l-[3px] border-l-[#1E3E62]', status: 'Low' },
  { name: 'Tweezers', qty: '0/1', fill: '0%', dot: 'bg-[#0f2438]', bar: 'bg-[#0f2438]', pill: 'bg-[#e3e8f2] text-[#0f2438] border-[#0f2438]/30', border: 'border-l-[3px] border-l-[#0f2438]', status: 'Missing' },
  { name: 'Alcohol Wipes', qty: '30/30', fill: '100%', dot: 'bg-[#78B9B5]', bar: 'bg-[#78B9B5]', pill: 'bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/25', border: 'border-l-[3px] border-l-[#78B9B5]', status: 'Complete' },
  { name: 'Elastic Bandage', qty: '2/4', fill: '50%', dot: 'bg-[#1E3E62]', bar: 'bg-[#1E3E62]', pill: 'bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25', border: 'border-l-[3px] border-l-[#1E3E62]', status: 'Low' }
]

const features = [
  {
    title: 'Live Dashboard',
    desc: "Open the dashboard and immediately see which bags are healthy, low, or missing items—no hunting through sheets.",
    tags: ['Real-time', 'Color-coded', 'Drill-down']
  },
  {
    title: 'Guided Inspection Checklists',
    desc: 'Walk the checklist, tap quantities, add a quick note—statuses calculate for you as you go.',
    tags: ['Per-bag', 'Auto-status', 'Mobile-ready']
  },
  {
    title: 'Inspection History & Audit Log',
    desc: 'Every submission is timestamped, named, and itemized, so you can answer audit questions on the spot.',
    tags: ['Timestamped', 'Named records', 'Exportable']
  },
  {
    title: 'Smart Alerts & Overdue Flags',
    desc: 'Get nudges when items fall below minimums or a bag is slipping past the inspection window.',
    tags: ['Threshold alerts', 'Overdue detection']
  },
  {
    title: 'Item Master List Management',
    desc: 'Adjust the master list once; every bag inherits the new standards instantly.',
    tags: ['Centralized', 'Customizable']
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

const openFaq = ref(null)

const toggleFaq = idx => {
  openFaq.value = openFaq.value === idx ? null : idx
}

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

const statuses = [
  {
    name: 'Complete',
    title: 'Fully Stocked',
    desc: 'You meet or exceed the expected quantity. No action needed—this bag is ready.',
    condition: 'Condition: qty ≥ expected_qty',
    indicator: 'bg-[#e9f3f2] text-[#1E3E62] border-[#1E3E62]/30'
  },
  {
    name: 'Low',
    title: 'Refill Soon',
    desc: 'You still have stock, but it is below the expected level. Plan a refill before the next cycle.',
    condition: 'Condition: 0 < qty < expected_qty',
    indicator: 'bg-[#e6ecf5] text-[#1E3E62] border-[#1E3E62]/25'
  },
  {
    name: 'Missing',
    title: 'Immediate Action',
    desc: 'Quantity is zero. Restock immediately so this bag can be deployed safely.',
    condition: 'Condition: qty = 0',
    indicator: 'bg-[#e3e8f2] text-[#0f2438] border-[#0f2438]/30'
  }
]

const stripeStyle = {
  backgroundImage:
    'repeating-linear-gradient(-55deg, transparent, transparent 30px, rgba(255,255,255,0.12) 30px, rgba(255,255,255,0.12) 31px)'
}

const setTheme = (value, persist = true) => {
  isDark.value = value
  document.documentElement.classList.toggle('dark', value)
  if (persist) {
    localStorage.setItem(themeStorageKey, value ? 'dark' : 'light')
  } else {
    localStorage.removeItem(themeStorageKey)
  }
}

const gridStyle = computed(() => {
  const gridColor = isDark.value ? 'rgba(148,163,184,0.25)' : '#dde1e9'
  const opacity = isDark.value ? 0.25 : 0.6
  return {
    backgroundImage: `linear-gradient(${gridColor} 1px, transparent 1px), linear-gradient(90deg, ${gridColor} 1px, transparent 1px)`,
    backgroundSize: '40px 40px',
    opacity
  }
})

const glowStyle = {
  background:
    'radial-gradient(ellipse, rgba(212,43,43,0.22) 0%, transparent 65%)'
}

const toggleNav = () => {
  navOpen.value = !navOpen.value
}

const toggleTheme = () => {
  setTheme(!isDark.value)
}

let systemThemeQuery = null
let systemThemeListener = null

/** @type {IntersectionObserver | null} */
let observer = null
/** @type {(() => void) | null} */
let handleScroll = null

onMounted(() => {
  systemThemeQuery = window.matchMedia('(prefers-color-scheme: dark)')
  const storedTheme = localStorage.getItem(themeStorageKey)
  if (storedTheme) {
    setTheme(storedTheme === 'dark')
  } else {
    setTheme(systemThemeQuery.matches, false)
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

  const nav = document.getElementById('gobag-nav')
  handleScroll = () => {
    if (!nav) return
    if (window.scrollY > 8) {
      nav.classList.add('shadow-[0_8px_32px_rgba(0,0,0,0.25)]')
    } else {
      nav.classList.remove('shadow-[0_8px_32px_rgba(0,0,0,0.25)]')
    }
  }

  window.addEventListener('scroll', handleScroll, { passive: true })
  handleScroll()

  systemThemeListener = event => {
    if (localStorage.getItem(themeStorageKey)) return
    setTheme(event.matches, false)
  }

  systemThemeQuery.addEventListener('change', systemThemeListener)
})

onBeforeUnmount(() => {
  observer?.disconnect()
  if (handleScroll) {
    window.removeEventListener('scroll', handleScroll)
  }
  if (systemThemeListener && systemThemeQuery) {
    systemThemeQuery.removeEventListener('change', systemThemeListener)
  }
})
</script>
