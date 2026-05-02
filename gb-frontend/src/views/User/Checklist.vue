<script setup>
    import UserLayout from '@/components/layout/UserLayout.vue'
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import { onMounted, ref } from 'vue'
    import api from '@/axios/api'
    import { useSemester } from '@/composables/semester'
    import { useShowToast } from '@/composables/toast'
    import { useAuthStore } from '@/stores/auth'
    import Input from '@/components/shareable/Input.vue'
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue'
    import HasDivision from '@/components/utils/HasDivision.vue'
    import { useConfirmDialog } from '@/composables/confirmation';

    onMounted(async () => {
      await Promise.all([
        fetchPageData(),
        fetchSemesters(),
        auth.fetchUser()
      ])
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

    // COMPOSABLES & STORES
    const auth = useAuthStore();
    const { semesters, fetchSemesters } = useSemester();
    const showToast = useShowToast();
    const { showConfirm } = useConfirmDialog();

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
    const checklist = ref(defaultChecklist());

    const fetchPageData = async () => {
      try {
        const categoryResponse = await api.get('/v1/categories');

        processPageData(categoryResponse);

      } catch (error) {
        console.error('Error fetching categories:', error);
      }
      finally {
        isLoading.value = false;
      }
    };

    // VALIDATE AND POPULATE DATA to categories AND divisions VARIABLES
    const processPageData = (categoryResponse) => {
      if (categoryResponse.data?.success) {
            categories.value = categoryResponse.data.categories?.data || categoryResponse.data.categories || [];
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
    const handlePrint = () => { window.print() };
    const handleDraft = () => { console.log('Save as draft') };

    // HANLDE POST REQUEST FOR GOBAG
    const handleSubmit = async () => {
        if (!validate()) return;
        if (isSubmitting.value) return;

        await showConfirm({
            message: 'Are you sure you want to submit this checklist?',
            acceptLabel: 'Submit Gobag',
            acceptSeverity: 'success',
            onAccept: async () => {
                await submitChecklist();
            },
            onReject: () => {
                showToast('info', 'Submission cancelled.');
            }
        });
    };

    const submitChecklist = async () => {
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
                handleClear();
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
  <HasDivision>
    <UserLayout>
      <PendingSkeleton v-if="isLoading"/>

      <div class="space-y-5">
        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60 
                      dark:bg-slate-900/50 dark:border-slate-700 dark:shadow-black/20">
          <div class="mb-4 flex items-center justify-between gap-3">
            <div>
              <h2 class="text-xl font-semibold">Profile details</h2>
              <p class="text-xs text-slate-500">Form No. PCIEERD-DMERT-001 · Personnel checklist</p>
            </div>
            <span class="rounded-full bg-teal-700 px-3 py-1 text-[11px] font-semibold text-white">PERSONNEL</span>
          </div>
          <div class="grid gap-3 sm:grid-cols-2 mb-4 items-stretch">
            <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-slate-50 
                      dark:bg-slate-800/60 dark:border-slate-600 px-4 py-3">
              <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Personnel Name</p>
              <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100 leading-tight">{{ auth.user?.name }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 dark:bg-slate-800/60 dark:border-slate-600 px-4 py-3">
              <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Division</p>
              <div class="flex items-center justify-between gap-2 rounded-lg">
                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ auth.user?.division?.name || 'No division assigned' }}</p>
              </div>
              <p v-if="!auth.user?.division?.name" class="text-[11px] text-amber-500 dark:text-amber-400">
                Please contact us to link your division.
              </p>
            </div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-slate-50 dark:bg-slate-800/60 dark:border-slate-600 px-4 py-3">
            <label for="semester" class="text-xs font-semibold text-slate-600 dark:text-slate-300">Semester *</label>
            <select id="semester" ref="semesterRef" v-model="checklist.semester_id" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 dark:text-slate-100 dark:bg-slate-700/70 dark:border-slate-600 dark:focus:ring-cyan-500/50">
              <option value="">-- Select Semester --</option>
              <option v-for="semester in semesters" :key="semester.id" :value="semester.id">
                {{ semester.name }}
              </option>
            </select>
          </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60 
        dark:bg-slate-900/50 dark:border-slate-700 dark:shadow-black/20">
          <div class="mb-3 flex items-center justify-between">
            <h2 class="text-xl font-semibold">Go-Bag Checklist</h2>
            <div class="flex gap-2 text-xs font-semibold">
              <button @click="expandAll" class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800/80">Expand all</button>
              <button @click="collapseAll" class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 transition hover:bg-slate-100 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800/80">Collapse all</button>
            </div>
          </div>

          <div class="space-y-3">
            <article
              v-for="category in categories"
              :key="category.id"
              class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 dark:bg-slate-800/40 dark:border-slate-700"
            >
              <button
                class="flex w-full cursor-pointer items-center justify-between px-4 py-3 text-left transition hover:bg-slate-100 dark:hover:bg-slate-700/40"
                @click="toggle(category.id)"
              >
                <div>
                  <p class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ category.name || 'Category' }}</p>
                  <p class="text-xs text-slate-500 dark:text-slate-400">{{ `${category.items.length || 0} checklist items` }}</p>
                </div>
                <span class="text-slate-500 dark:text-slate-400">{{ openId === category.id || openId === 'all' ? '−' : '+' }}</span>
              </button>

              <div v-if="openId === category.id || openId === 'all'" class="space-y-2 border-t border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/30">
                <div
                  v-for="(item, index) in category.items"
                  :key="item.id"
                  :ref="el => { if (el) itemRefs[item.id] = el }"
                  class="rounded-2xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-700/40">
                  <div class="mb-2 flex items-start justify-between gap-2">
                    <label class="flex items-center gap-2">
                      <input type="checkbox" :value="item.id" class="h-4 w-4 accent-blue-600 dark:accent-cyan-500" v-model="checklist.item_id" />
                      <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ item.name }}</span>
                    </label>
                    <span
                      v-show="statusLabel(item.id, item.prescribe_quantity)"
                      :class="[
                        'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                        statusLabel(item.id, item.prescribe_quantity) === 'ok' && 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                        statusLabel(item.id, item.prescribe_quantity) === 'partial' && 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                        statusLabel(item.id, item.prescribe_quantity) === 'low' && 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                      ]">
                      {{ statusLabel(item.id, item.prescribe_quantity) }}
                    </span>
                  </div>

                  <div class="space-y-2">
                    <div class="hidden gap-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600 sm:grid sm:grid-cols-4 dark:text-slate-400">
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center dark:bg-slate-700/60 dark:border-slate-600">Prescribed</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center dark:bg-slate-700/60 dark:border-slate-600">Initial</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center dark:bg-slate-700/60 dark:border-slate-600">Current</div>
                      <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center dark:bg-slate-700/60 dark:border-slate-600">Remarks</div>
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

        <section class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-lg shadow-slate-200/60 
                    dark:bg-slate-900/50 dark:border-slate-700 dark:shadow-black/20">
          <div class="flex flex-wrap items-center justify-center gap-2">
            <ChecklistActions label="Clear"   icon="pi pi-list"     variant="secondary"   @click="handleClear"/>
            <ChecklistActions label="Sample"  icon="pi pi-download" variant="secondary"   @click="handleSample"/>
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
    </UserLayout>
  </HasDivision>
</template>