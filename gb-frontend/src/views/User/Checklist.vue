<script setup>
    import UserHeader from '@/components/layout/UserHeader.vue'
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import { computed, onMounted, ref } from 'vue'
    import api from '@/axios/api'
    import { useSemester } from '@/composables/semester'
    import { useUser } from '@/composables/user'
    import Input from '@/components/shareable/Input.vue'

    const isLoading = ref(true)
    const { user, fetchCurrentUser} = useUser()
    const { semesters, fetchSemesters } = useSemester()

    const openId = ref(null)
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

    const checklist = ref({
        semester_id: '',
        item_id: [],
        initial: [],
        current: [],
        remarks: [],
    })

    const fetchCategoryItems = async () => {
      try {
        const response = await api.get('/v1/categories')
        const categoriesData = response.data.categories || [];

        categoriesData.forEach(category => {
          category.items = (category.items || []).map(item => ({
            ...item,
            checked: false,
            prescribed: item.prescribe_quantity || 0,
          }));
        });

        categories.value = categoriesData;

      } catch (error) {
        console.error('Error fetching categories:', error)
      }
      finally {
        isLoading.value = false;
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


    const statusTone = (index) => {
      const tones = ['ok', 'partial', 'low']
      return tones[index % tones.length]
    }


    const statusLabel = (index) => {
      const labels = ['Ready', 'Partial', 'Low']
      return labels[index % labels.length]
    }

    const handleClear = () => {
      categories.value.forEach(category => {
        category.items.forEach(item => {
          item.checked = false
          item.initial = ''
          item.current = ''
          item.remarks = ''
        })
      })
    }

    const handleSample = () => { console.log('Load sample data') }
    const handleSubmit = async () => {
        try {
              const checkedIds = checklist.value.item_id
              const payload = {
                semester_id: checklist.value.semester_id,
                item_id:     checkedIds,
                initial:     checkedIds.map(id => checklist.value.initial[id] ?? 0),
                current:     checkedIds.map(id => checklist.value.current[id] ?? 0),
                remarks:     checkedIds.map(id => checklist.value.remarks[id] ?? null),
              }

              console.log(payload)
              await api.post('/v1/gobags', payload);
        }
        catch (error) {
            const err = error.response?.data
            console.log(err?.message || err || error.message)
        }
    }

    const handleCsv = () => {  console.log('Export to CSV') }
    const handlePrint = () => { window.print() }
    const handleDraft = () => { console.log('Save as draft') }

    onMounted(async () => {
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
      await fetchSemesters()
      fetchCategoryItems()
      fetchDivisions()
      fetchCurrentUser()
    })
</script>


<template>
  <div v-if="isLoading" class="space-y-5">
    <!-- Profile skeleton -->
    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
      <div class="animate-pulse space-y-4">
        <div class="h-5 w-40 rounded-full bg-slate-200" />
        <div class="grid gap-3 sm:grid-cols-2">
          <div class="h-16 rounded-2xl bg-slate-200" />
          <div class="h-16 rounded-2xl bg-slate-200" />
        </div>
        <div class="h-16 rounded-2xl bg-slate-200" />
      </div>
    </section>

    <!-- Checklist skeleton -->
    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
      <div class="animate-pulse space-y-3">
        <div class="h-5 w-48 rounded-full bg-slate-200" />
        <div class="h-14 rounded-3xl bg-slate-200" />
        <div class="h-14 rounded-3xl bg-slate-200" />
        <div class="h-14 rounded-3xl bg-slate-200" />
      </div>
    </section>
  </div>

  <div v-else class="min-h-screen bg-slate-100 pb-24 text-slate-900">
    <UserHeader />
    <main class="mx-auto max-w-7xl px-4 py-5 sm:py-7">
      <div class="space-y-5">
        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <div class="mb-4 flex items-center justify-between gap-3">
            <div>
              <h2 class="text-xl font-semibold">Profile details</h2>
              <p class="text-xs text-slate-500">Form No. PCIEERD-DMERT-001 · Personnel checklist</p>
            </div>
            <span class="rounded-full bg-teal-700 px-3 py-1 text-[11px] font-semibold text-white">PERSONNEL</span>
          </div>
          <div class="grid gap-3 sm:grid-cols-2 mb-4 items-stretch">
            <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
              <p class="text-xs font-semibold text-slate-600">Personnel Name</p>
              <p class="mt-1 text-sm font-semibold text-slate-900 leading-tight">{{ personnelName }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
              <label for="division" class="text-xs font-semibold text-slate-600 block">Division *</label>
              <select id="division" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Select Division --</option>
                <option v-for="division in divisions" :key="division.id" :value="division.id">
                  {{ division.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <label for="semester" class="text-xs font-semibold text-slate-600">Semester *</label>
            <select id="semester" v-model="checklist.semester_id" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-900">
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
                  v-for="(item, index) in category.items"
                  :key="item.id"
                  class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                  <div class="mb-2 flex items-start justify-between gap-2">
                    <label class="flex items-center gap-2">
                      <input type="checkbox" :value="item?.id" class="h-4 w-4 accent-blue-600" v-model="checklist.item_id" />

                      <span class="text-sm font-semibold text-slate-800">{{ item.name }}</span>
                    </label>
                    <span
                      :class="[
                        'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                        statusTone(index) === 'ok' && 'bg-emerald-100 text-emerald-700',
                        statusTone(index) === 'partial' && 'bg-amber-100 text-amber-700',
                        statusTone(index) === 'low' && 'bg-rose-100 text-rose-700'
                      ]">
                      {{ statusLabel(index) }}
                    </span>
                  </div>

                  <div class="space-y-2">
                    <div class="hidden gap-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600 sm:grid sm:grid-cols-4">
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Prescribed</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Initial</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Current</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Remarks</div>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-4">
                      <Input placeholder="Prescribed" type="number" min="0" bgColor="bg-slate-100"  v-model="item.prescribed" disabled />
                      <Input v-model="checklist.initial[item.id]" />
                      <Input v-model="checklist.current[item.id]" />
                      <Input v-model="checklist.remarks[item.id]" />
                    </div>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-lg shadow-slate-200/60">
          <div class="flex flex-wrap items-center justify-center gap-2">
            <ChecklistActions label="Clear"   icon="pi pi-list"     variant="secondary"   @click="handleClear"/>
            <ChecklistActions label="Sample"  icon="pi pi-download" variant="secondary"   @click="handleSample"/>
            <ChecklistActions label="CSV"     icon="pi pi-file-csv" variant="success"     @click="handleCsv"/>
            <ChecklistActions label="Print"   icon="pi pi-print"    variant="warning"     @click="handlePrint"/>
            <ChecklistActions label="Draft"   icon="pi pi-save"     variant="secondary"   @click="handleDraft"/>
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