<script setup>
    import UserHeader from '@/components/layout/UserHeader.vue'
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import { onMounted, ref } from 'vue'
    import api from '@/axios/api'
    import { useSemester } from '@/composables/semester'
    import { useShowToast } from '@/composables/toast'
    import { useUser } from '@/composables/user'
    import Input from '@/components/shareable/Input.vue'

    onMounted(async () => {
        await fetchPageData(); 
        await fetchSemesters();
        await fetchCurrentUser();
    });

    // FOR UI STATE MANAGEMENT (SKELETON, SUBMITTION, ACCORDITION, TAB)
    const isLoading = ref(true);
    const isSubmitting = ref(false);
    const openId = ref(null);
    const activeTab = ref('checklist');

    // VALIDATION REFS (AUTO SCROLL TO UI COMPONENT WHERE VALIDATION FAILED)
    const semesterRef = ref(null);
    const itemRefs    = ref({});
    const initialRefs = ref({});
    const currentRefs = ref({});

    // COMPOSABLES
    const { user, fetchCurrentUser} = useUser();
    const { semesters, fetchSemesters } = useSemester();
    const showToast = useShowToast();

    // DEFAULT VALUE OF CHECKLIST
    const defaultChecklist = () => ({
        semester_id: '',
        item_id: [],
        initial: [],
        current: [],
        remarks: [],
    });

    // THESE VARIABLES ARE THE MOST CRUCIAL IN THIS PAGE (view)
    const categories = ref([]);
    const divisions = ref([]);
    const checklist = ref(defaultChecklist());

    const fetchPageData = async () => {
      try {
        const [categoryResponse, divisionResponse] = await Promise.all([
           api.get('/v1/categories'),
           api.get('/v1/divisions'),
        ]);

        processPageData(categoryResponse, divisionResponse);

      } catch (error) {
        console.error('Error fetching categories:', error);
      }
      finally {
        isLoading.value = false;
      }
    };

    // VALIDATE AND POPULATE DATA to categories AND divisions VARIABLES
    const processPageData = (categoryResponse, divisionResponse) => {
        if (categoryResponse.data?.success && divisionResponse.data?.success) {   
            categories.value = categoryResponse.data.categories?.data || categoryResponse.data.categories || [];
            divisions.value  = divisionResponse.data.divisions?.data || divisionResponse.data.divisions || [];
        }
    };

    const expandAll = () => {
        openId.value = 'all';
    };

    const collapseAll = () => {
        openId.value = null;
    };

    const toggle = (id) => {
        if (openId.value === 'all') {
          openId.value = id;
        } else {
          openId.value = openId.value === id ? null : id;
        }
    };

    // CALCULATE STATUS LABEL
    const statusLabel = (itemId, prescribed) => {
        const current = Number(checklist.value.current[itemId]);

        if (!current) return false;
        if (current > (prescribed / 2)) return 'ok';
        if (current == (prescribed / 2)) return 'partial';
        if (current < (prescribed / 2)) return 'low';
    };

    // RESET USER INPUTS
    const handleClear = () => {
        checklist.value = defaultChecklist();

        categories.value.forEach(category => {
          category.items.forEach(item => {
            item.checked = false
          })
        })
    };

    const handleSample = () => { console.log('Load sample data') };
    const handleCsv = () => {  console.log('Export to CSV') };
    const handlePrint = () => { window.print() };
    const handleDraft = () => { console.log('Save as draft') };

    // HANLDE POST REQUEST FOR GOBAG
    const handleSubmit = async () => {
        if (!validate()) return;
        isSubmitting.value = true;

        try {
            const checkedIds = checklist.value.item_id;
            const payload = {
              semester_id: checklist.value.semester_id,
              item_id:     checkedIds,
              initial:     checkedIds.map(id => checklist.value.initial[id] ?? 0),
              current:     checkedIds.map(id => checklist.value.current[id] ?? 0),
              remarks:     checkedIds.map(id => checklist.value.remarks[id] ?? null),
            };

            const response = await api.post('/v1/gobags', payload);

            if (response.data?.success) {
                showToast('success', response.data?.message);
            }
        }
        catch (error) {
            const err = error.response?.data;

            showToast('error', err?.message || error.message || 'Request failed.');
        }
        finally {
          isSubmitting.value = false;
        }
    };

    // CUSTOM VALIDATION HELPER FUNCTION
    const validate = () => {
        if (!checklist.value.semester_id) {
            showToast('error', 'Please select a semester.');
            highlightElement(semesterRef.value);
            return false;
        }

        if (checklist.value.item_id.length === 0) {
            showToast('error', 'Please check at least one item.');
            // Scroll to checklist section so user sees it
            itemRefs.value[Object.keys(itemRefs.value)[0]]
              ?.scrollIntoView({ behavior: 'smooth', block: 'center' });

            return false;
        }

        for (const id of checklist.value.item_id) {
            const initial = checklist.value.initial[id];
            const current = checklist.value.current[id];

            if (initial === '' || initial === undefined || initial === null) {
              showToast('error', 'Please fill in the Initial field for all checked items.');
              highlightElement(initialRefs.value[id]);

              return false;
            }

            if (current === '' || current === undefined || current === null) {
              showToast('error', 'Please fill in the Current field for all checked items.');
              highlightElement(currentRefs.value[id]);

              return false;
            }
        }

        return true;
    };

    // HELPER FUNCTION TO HIGHLIGHT UI ELEMENT WHERE VALIDATION FAILED
    const highlightElement = (element) => {
        if (!element) return;

        const target = element.$el ?? element;
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        target.classList.add('ring-2', 'ring-red-500', 'ring-offset-1');

        setTimeout(() => {
          target.classList.remove('ring-2', 'ring-red-500', 'ring-offset-1');
        }, 2000);
    };
</script>

<template>
  <div v-if="isLoading" class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-7xl px-4">
      <div class="mb-6 text-center">
        <p class="text-2xl font-bold text-slate-600 animate-bounce">Loading your checklist...</p>
      </div>
      <div class="space-y-4">
        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <div class="animate-pulse space-y-3">
            <div class="h-4 w-40 rounded-full bg-slate-200" />
            <div class="grid gap-3 sm:grid-cols-2">
              <div class="h-12 rounded-lg bg-slate-200" />
              <div class="h-12 rounded-lg bg-slate-200" />
            </div>
            <div class="h-12 rounded-lg bg-slate-200" />
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60">
          <div class="animate-pulse space-y-3">
            <div class="h-4 w-48 rounded-full bg-slate-200" />
            <div class="h-3 w-20 rounded-full bg-slate-200" />
            <div class="space-y-2 pt-2">
              <div class="h-10 rounded-2xl bg-slate-200" />
              <div class="h-10 rounded-2xl bg-slate-200" />
              <div class="h-10 rounded-2xl bg-slate-200" />
            </div>
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-lg shadow-slate-200/60">
          <div class="animate-pulse flex flex-wrap justify-center gap-2">
            <div class="h-10 w-20 rounded-full bg-slate-200" />
            <div class="h-10 w-20 rounded-full bg-slate-200" />
            <div class="h-10 w-20 rounded-full bg-slate-200" />
          </div>
        </section>
      </div>
    </div>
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
              <p class="mt-1 text-sm font-semibold text-slate-900 leading-tight">{{ user?.name }}</p>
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
            <select id="semester" ref="semesterRef" v-model="checklist.semester_id" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-900">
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
                  :ref="el => { if (el) itemRefs[item.id] = el }"
                  class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                  <div class="mb-2 flex items-start justify-between gap-2">
                    <label class="flex items-center gap-2">
                      <input type="checkbox" :value="item.id" class="h-4 w-4 accent-blue-600" v-model="checklist.item_id" />
                      <span class="text-sm font-semibold text-slate-800">{{ item.name }}</span>
                    </label>
                    <span
                      v-show="statusLabel(item.id, item.prescribe_quantity)"
                      :class="[
                        'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                        statusLabel(item.id, item.prescribe_quantity) === 'ok' && 'bg-emerald-100 text-emerald-700',
                        statusLabel(item.id, item.prescribe_quantity) === 'partial' && 'bg-amber-100 text-amber-700',
                        statusLabel(item.id, item.prescribe_quantity) === 'low' && 'bg-rose-100 text-rose-700',
                      ]">
                      {{ statusLabel(item.id, item.prescribe_quantity) }}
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
                      <Input placeholder="Prescribed" type="number" min="0" bgColor="bg-slate-100"  v-model="item.prescribe_quantity" disabled />
                      <Input type="number" min="0" :ref="el => { if (el) initialRefs[item.id] = el }" v-model="checklist.initial[item.id]" />
                      <Input type="number" min="0" :ref="el => { if (el) currentRefs[item.id] = el }" v-model="checklist.current[item.id]" />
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
          @click="activeTab = 'checklist'"
          :class="[
            'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
            activeTab === 'checklist' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
          ]"
        >
          Checklist
        </button>
        <button
          @click="activeTab = 'pendings'"
          :class="[
            'rounded-xl px-2 py-2.5 font-semibold transition duration-200',
            activeTab === 'pendings' ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-200' : 'text-slate-500 hover:bg-slate-100/80'
          ]"
        >
          Pendings
        </button>
      </div>
    </footer>
  </div>
</template>