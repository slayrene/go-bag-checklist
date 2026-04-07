<script setup>
import UserHeader from '@/components/layout/UserHeader.vue'
import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
import { computed, onMounted, ref } from 'vue'
import api from '@/axios/api'
import { useSemester } from '@/composables/semester'
import { useUser } from '@/composables/user'

const { user, fetchCurrentUser} = useUser()
const { semesters, fetchSemesters } = useSemester()

const openId = ref('all')
const isSubmitting = ref(false)
const selectedDivision = ref('')
const activeTab = ref('discover')
const personnelName = ref('Not available')

const selectedSemester = ref('')
const categories = ref([])
const divisions = ref([])


const divisionName = computed(() => {
  const selected = divisions.value.find((division) => String(division.id) === String(selectedDivision.value))
  return selected?.name || 'Not available'
})


const fetchCategoryItems = async () => {
  try {
    const response = await api.get('/v1/categories')
   
    // if (!response.data.categories || response.data.categories.length === 0) {
    //   console.log('No categories returned from API')
    //   categories.value = []
    //   return
    // }

    const categoriesData = response.data.categories || [];

    categoriesData.forEach(category => {
      category.items = (category.items || []).map(item => ({
        ...item,
        checked: false,
        quantity: 0
      }));
    });

    categories.value = categoriesData;

  } catch (error) {
    console.error('Error fetching categories:', error)
  }
}


const fetchDivisions = async () => {
  try {
    const response = await api.get('/v1/divisions')
    divisions.value = response.data.divisions
  } catch (error) {
    console.error('Error fetching divisions:', error)
  }
}


const expandAll = () => {
  openId.value = 'all'
}


const collapseAll = () => {
  openId.value = null
}


const toggle = (id) => {
  if (openId.value === 'all') {
    openId.value = id
  } else {
    openId.value = openId.value === id ? null : id
  }
}


const statusTone = (idx) => {
  const tones = ['ok', 'partial', 'low']
  return tones[idx % tones.length]
}


const statusLabel = (idx) => {
  const labels = ['Ready', 'Partial', 'Low']
  return labels[idx % labels.length]
}


const handleSubmit = async () => {
  try {
    // add validation na dapat may isang sinubmit pero wait lang

    isSubmitting.value = true

    const payload = {
      personnel_name: personnelName.value,
      personnel_id:   user.id,
      division_id:    selectedDivision.value ?? null,
    }

    console.log('Submitting:', payload)

    await api.post('/v1/go-bags', payload)

    console.log('Go Bag submitted successfully!')
  } catch (error) {
    console.error('Submit error:', error)
    console.log('Submission failed.')
  } finally {
    isSubmitting.value = false
  }
}


const handleClear = () => {
  categories.value.forEach(category => {
    category.items.forEach(item => {
      item.checked = false
      item.prescribed = 0
      item.initialFirst = ''
      item.initialSecond = ''
      item.currentFirst = ''
      item.currentSecond = ''
      item.remarks = ''
    })
  })
}


const handleSample = () => {
  console.log('Load sample data')
}


const handleCsv = () => {
  console.log('Export to CSV')
}


const handlePrint = () => {
  window.print()
}


const handleDraft = () => {
  console.log('Save as draft')
}


onMounted(() => {
  const storedUser = localStorage.getItem('user')

  if (storedUser) {
    try {
      const user = JSON.parse(storedUser)
      personnelName.value = user?.name || user?.full_name || 'Not available'
      selectedDivision.value = user?.division_id ? String(user.division_id) : ''
    } catch (error) {
      console.error('Failed to parse stored user:', error)
    }
  }
  fetchSemesters()
  fetchCategoryItems()
  fetchDivisions()
  fetchCurrentUser()
})


</script>


<template>
  <div class="min-h-screen bg-slate-100 pb-24 text-slate-900">
    <UserHeader />
    <main class="mx-auto max-w-7xl px-4 py-5 sm:py-7">
      <div class="space-y-5">
        <!-- <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Go-Bag Report</p>
          <h1 class="mt-1 text-[30px] font-semibold leading-tight">Suggested monitoring checks</h1>
          <p class="mt-2 text-sm text-slate-500">Submit your semester-end inventory and keep your go-bag field-ready.</p>
          <div class="mt-4 flex flex-wrap gap-2">
            <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-800">Good morning checks</span>
            <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">Pre-deployment run</span>
            <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">Monthly replenishment</span>
          </div>
        </section> -->

        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <div class="mb-4 flex items-center justify-between gap-3">
            <div>
              <h2 class="text-xl font-semibold">Profile details</h2>
              <p class="text-xs text-slate-500">Form No. PCIEERD-DMERT-001 · Personnel checklist</p>
            </div>
            <span class="rounded-full bg-teal-700 px-3 py-1 text-[11px] font-semibold text-white">PERSONNEL</span>
          </div>

          <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
              <p class="text-xs font-semibold text-slate-600">Personnel Name</p>
              <p class="mt-1 text-sm font-semibold text-slate-900">{{ personnelName }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
              <p class="text-xs font-semibold text-slate-600">Division / Office</p>
              <p class="mt-1 text-sm font-semibold text-slate-900">{{ divisionName }}</p>
            </div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <label for="semester" class="text-xs font-semibold text-slate-600">Semester *</label>
            <select id="semester" v-model="selectedSemester" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">-- Select Semester --</option>
              <option v-for="semester in semesters" :key="semester.id" :value="semester.id">
                {{ semester.name }}
              </option>
            </select>
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <div class="mb-3 flex items-center justify-between">
            <h2 class="text-xl font-semibold">Go-Bag Checklist</h2>
            <div class="flex gap-2 text-xs font-semibold">
              <button @click="expandAll" class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-100">Expand all</button>
              <button @click="collapseAll" class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-100">Collapse all</button>
            </div>
          </div>

          <div class="space-y-3">
            <article
              v-for="category in categories"
              :key="category.id"
              class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-50"
            >
              <button
                class="flex w-full cursor-pointer items-center justify-between px-4 py-3 text-left"
                @click="toggle(category.id)"
              >
                <div>
                  <p class="text-base font-semibold text-slate-900">{{ category.name || 'Category' }}</p>
                  <p class="text-xs text-slate-500">{{ `${category.items.length || 0} checklist items` }}</p>
                </div>
                <span class="text-slate-500">{{ openId === category.id || openId === 'all' ? '−' : '+' }}</span>
              </button>

              <div v-if="openId === category.id || openId === 'all'" class="space-y-2 border-t border-slate-200 bg-white p-3">
                <div
                  v-for="(item, idx) in category.items"
                  :key="item.id"
                  class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                  <div class="mb-2 flex items-start justify-between gap-2">
                    <label class="flex items-center gap-2">
                      <input type="checkbox" class="h-4 w-4 accent-blue-600"  v-model="item.checked" />
                      <span class="text-sm font-semibold text-slate-800">{{ item.name }}</span>
                    </label>
                    <span
                      :class="[
                        'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                        statusTone(idx) === 'ok' && 'bg-emerald-100 text-emerald-700',
                        statusTone(idx) === 'partial' && 'bg-amber-100 text-amber-700',
                        statusTone(idx) === 'low' && 'bg-rose-100 text-rose-700'
                      ]">
                      {{ statusLabel(idx) }}
                    </span>
                  </div>

                  <div class="space-y-2">
                    <div class="hidden gap-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600 sm:grid sm:grid-cols-6">
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Prescribed</div>
                      <div class="col-span-2 rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Initial (Start)</div>
                      <div class="col-span-2 rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Current (End)</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Remarks</div>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-6">
                      <input class="rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs" placeholder="Prescribed" type="number" min="0" v-model="item.prescribed" />
                      <input class="rounded-xl border border-slate-200 bg-blue-50 px-2.5 py-2 text-xs" placeholder="1st Sem" v-model="item.initialFirst" />
                      <input class="rounded-xl border border-slate-200 bg-blue-50 px-2.5 py-2 text-xs" placeholder="2nd Sem" v-model="item.initialSecond" />
                      <input class="rounded-xl border border-slate-200 bg-cyan-50 px-2.5 py-2 text-xs" placeholder="1st Sem" v-model="item.currentFirst" />
                      <input class="rounded-xl border border-slate-200 bg-cyan-50 px-2.5 py-2 text-xs" placeholder="2nd Sem" v-model="item.currentSecond" />
                      <input class="rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs" placeholder="Remarks" v-model="item.remarks" />
                    </div>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-lg shadow-slate-200/60">
          <div class="flex flex-wrap items-center justify-center gap-2">
            <ChecklistActions label="Clear" icon="pi pi-list" variant="secondary" @click="handleClear"/>
            <ChecklistActions label="Sample" icon="pi pi-download" variant="secondary" @click="handleSample"/>
            <ChecklistActions label="CSV" icon="pi pi-file-csv" variant="success" @click="handleCsv"/>
            <ChecklistActions label="Print" icon="pi pi-print" variant="warning" @click="handlePrint"/>
            <ChecklistActions label="Draft" icon="pi pi-save" variant="secondary" @click="handleDraft"/>
            <ChecklistActions
              label="Submit"
              icon="pi pi-check"
              variant="primary"
              :loading="isSubmitting"
              :disabled="isSubmitting"
              @click="handleSubmit"
            />
          </div>
        </section>
      </div>
    </main>

    <footer class="fixed bottom-0 left-1/2 z-30 w-[calc(100%-2rem)] max-w-184 -translate-x-1/2 rounded-2xl border border-gray-500 bg-white/95 p-1.5 shadow-2xl shadow-slate-300/60 backdrop-blur-md">
      <div class="grid grid-cols-2 gap-1 text-center text-xs">
        <button
          @click="activeTab = 'discover'"
          :class="[
            'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
            activeTab === 'discover' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
          ]"
        >
          Checklist
        </button>
        <button
          @click="activeTab = 'my-checklists'"
          :class="[
            'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
            activeTab === 'my-checklists' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
          ]"
        >
          Checklist History
        </button>
      </div>
    </footer>
  </div>
</template>

