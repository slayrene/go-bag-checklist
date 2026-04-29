<script setup>
    import UserLayout from '@/components/layout/UserLayout.vue'
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import { computed, onMounted, ref } from 'vue'
    import api from '@/axios/api'
    import { useSemester } from '@/composables/semester'
    import { useShowToast } from '@/composables/toast'
    import { useAuthStore } from '@/stores/auth'
    import Badges from '@/components/shareable/Badges.vue'
    import ConfirmationDialog from '@/components/ConfirmationDialog.vue'

    onMounted(async () => {
        await fetchPageData(); 
        await fetchSemesters();
        await auth.fetchUser();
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
    const confirmationDialog = ref(null);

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
        if (current > (prescribed / 2)) return 'OK';
        if (current == (prescribed / 2)) return 'PARTIAL';
        if (current < (prescribed / 2)) return 'LOW';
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
        confirmationDialog.value?.showConfirm('Are you sure you want to submit this checklist?');
    };

    const handleConfirmSubmit = () => {
        submitChecklist();
    };

    const handleRejectSubmit = () => {
        showToast('info', 'Submission cancelled.');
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

    const itemMap = computed(() => {
        const map = {}

        categories.value.forEach(category => {
            category.items?.forEach(item => {
                map[item.id] = item
            })
        })

        return map
    })

    const stats = computed(() => {
        const ids = Object.keys(itemMap.value)
        const total = ids.length
        let ok      = 0
        let partial = 0
        let low     = 0
        let itemsWithValues = 0

        // Count status and completion for all items
        ids.forEach(id => {
            const item = itemMap.value[id]

            const prescribed = Number(item.prescribe_quantity || 0)
            const initial    = checklist.value.initial[id]
            const current    = checklist.value.current[id]

            // Track items with any values for completion
            if (initial || current) {
                itemsWithValues++
            }

            // items with input
            const status = statusLabel(id, prescribed)
            if      (status === 'OK') ok++
            else if (status === 'PARTIAL') partial++
            else if (status === 'LOW') low++
        })

        const completion = total > 0
            ? Math.round((itemsWithValues / total) * 100)
            : 0
        return { total, ok, partial, low, completion }
    })

</script>

<template>
    <UserLayout>
        <div class="mx-auto space-y-2">
            <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                <div class="space-y-0.5">
                    <h1 class="text-lg font-bold text-slate-900 dark:text-slate-100">Go-bag Contents Monitoring Checklist</h1>
                    <p class="text-[10px] text-slate-600 dark:text-slate-400">Form No. PCIEERD-DMERT-001 · Digital Version · Semester Monitoring</p>
                </div>
                <div class="inline-block bg-green-600 text-white text-[10px] font-bold px-2 py-1 rounded dark:bg-green-700">PERSONNEL FORM</div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700 p-3 shadow-sm">
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="flex flex-col">
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">
                            Name of Go-bag Owner
                        </label>
                        <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-200 py-1 px-2 bg-slate-100 dark:bg-slate-700 rounded-sm border border-slate-300 dark:border-slate-600">
                            {{ auth.user?.name || 'N/A' }}
                        </p>
                    </div>

                    <div class="flex flex-col">
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">
                            Division / Office
                        </label>
                        <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-200 py-1 px-2 bg-slate-100 dark:bg-slate-700 rounded-sm border border-slate-300 dark:border-slate-600">
                            {{ auth.user?.division?.name || 'No division assigned' }}
                        </p>
                    </div>

                    <div class="flex flex-col">
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">
                            Year Covered
                        </label>
                        <select 
                            id="semester" 
                            ref="semesterRef" 
                            v-model="checklist.semester_id" 
                            class="mt-1 w-full rounded-lg border border-slate-300 bg-white dark:bg-slate-700 px-3 py-1 text-sm font-semibold text-slate-700 dark:text-slate-300 dark:border-slate-700"
                        >
                            <option value="">-- Select Semester --</option>
                            <option v-for="semester in semesters" :key="semester.id" :value="semester.id">
                                {{ semester.name }}
                            </option>
                        </select>
                    </div>

                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-300 dark:border-slate-700 p-3 space-y-2 shadow-sm">
                <div class="flex items-center justify-between flex-wrap gap-2 text-xs">
                    <div class="flex items-center flex-wrap gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            Legend:
                        </span>
                        <span>
                            <Badges variant="emerald">OK</Badges>
                            <span class="text-[10px] ml-1">≥ initial qty</span>
                        </span>
                        <span>
                            <Badges variant="yellow">PARTIAL</Badges>
                            <span class="text-[10px] ml-1">50–99%</span>
                        </span>
                        <span>
                            <Badges variant="rose">LOW</Badges>
                            <span class="text-[10px] ml-1">&lt;50% or zero</span>
                        </span>
                    </div>
                    <div class="flex items-center flex-wrap gap-2 text-slate-600 dark:text-slate-300">
                        <span class="flex items-center">
                            <span class="mr-1">First Semester:</span>
                            <Badges variant="blue">Jan – Jun</Badges>
                        </span>
                        <span class="flex items-center">
                            <span class="mr-1">Second Semester:</span>
                            <Badges variant="violet">Jul – Dec</Badges>
                        </span>
                    </div>
                </div>
                <!-- Stats Bar -->
                <div class="grid grid-cols-7 gap-2 bg-blue-900 dark:bg-blue-950 text-white rounded-lg p-2">
                    <div class="text-center">
                        <div class="text-xl font-bold">{{ stats.total }}</div>
                        <div class="text-[8px] uppercase tracking-wide">Total Items</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-emerald-400">{{ stats.ok }}</div>
                        <div class="text-[8px] uppercase tracking-wide">OK</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-yellow-400">{{ stats.partial }}</div>
                        <div class="text-[8px] uppercase tracking-wide">Partial</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-rose-400">{{ stats.low }}</div>
                        <div class="text-[8px] uppercase tracking-wide">Low/Miss</div>
                    </div>

                    <div class="text-center col-span-3">
                        <div class="text-[8px] font-semibold">Completion</div>

                        <div class="bg-blue-800 dark:bg-blue-900 rounded-full h-1 overflow-hidden mt-1">
                            <div
                                class="bg-yellow-500 h-full transition-all"
                                :style="{ width: stats.completion + '%' }"
                            ></div>
                        </div>

                        <div class="text-[10px] font-bold mt-1">
                            {{ stats.completion }}%
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-300 dark:border-slate-700 shadow-md overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-300 dark:border-slate-700 px-4 py-2 bg-slate-50 dark:bg-slate-800">
                    <h3 class="text-xs font-bold text-slate-900 dark:text-slate-100">Items:</h3>
                    <div class="flex gap-1">
                        <button @click="expandAll" class="text-[10px] cursor-pointer font-semibold px-2 py-1 rounded border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            ▼ Expand All
                        </button>
                        <button @click="collapseAll" class="text-[10px] cursor-pointer font-semibold px-2 py-1 rounded border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            ▲ Collapse All
                        </button>
                    </div>
                </div>

                <div class="space-y-0">
                    <section v-for="category in categories" :key="category.id" class="border-b border-slate-300 dark:border-slate-700">
                        <button class="w-full cursor-pointer flex items-center justify-between px-4 py-2 text-left hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors" @click="toggle(category.id)">
                            <div class="flex items-center gap-2">
                                <span class="text-sm">{{ openId === category.id || openId === 'all' ? '▼' : '▶' }}</span>
                                <span class="h-2 w-2 rounded-full" ></span>
                                <div class="flex gap-2">
                                <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ category.name || '' }}</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ `${category.items?.length || 0} ITEMS` }}</p>
                                </div>
                            </div>
                        </button>


                        <div v-if="openId === category.id || openId === 'all'" class="bg-white dark:bg-slate-800 overflow-x-auto">
                            <!-- Table Header Row 1 -->
                            <div class="grid gap-0 px-2 py-1.5 text-[8px] font-bold uppercase tracking-[0.08em] text-white bg-blue-900 dark:bg-blue-950 text-center border-t border-slate-300 dark:border-slate-700" style="grid-template-columns: 2.5fr 1.5fr 1fr 1fr 1fr 1.5fr;">
                                <div>Particulars</div>
                                <div>Prescribed</div>
                                <div>Initial Quantity<br><span class="text-[7px] font-normal">(start)</span></div>
                                <div>Current Quantity<br><span class="text-[7px] font-normal">(end)</span></div>
                                <div>Status</div>
                                <div>Remarks<br><span class="text-[7px] font-normal">(Rep)</span></div>
                            </div>

                            <!-- Table Rows -->
                            <div v-for="(item, index) in (category.items || [])" :key="item.id"
                                :ref="el => { if (el) itemRefs[item.id] = el }"
                                :class="['grid gap-0 px-2 py-1.5 text-xs border-b border-slate-200 dark:border-slate-700', index % 2 === 0 ? 'bg-white dark:bg-slate-800' : 'bg-slate-50 dark:bg-slate-900']"
                                style="grid-template-columns: 2.5fr 1.5fr 1fr 1fr 1fr 1.5fr;">
                                <div class="flex items-center gap-1">
                                    <input type="checkbox" :value="item.id" v-model="checklist.item_id" class="accent-emerald-500" />
                                    <span class="font-semibold text-slate-900 dark:text-slate-100 text-[11px]">{{ item.name }}</span>
                                </div>
                                <div class="text-center">
                                    <span class="font-semibold text-slate-700 dark:text-slate-100 text-[11px]">{{ item.prescribe_quantity }}</span>
                                </div>
                                <div class="text-center border-r border-slate-300 dark:border-slate-700">
                                    <input v-model="checklist.initial[item.id]" type="number" min="0"
                                            :ref="el => { if (el) initialRefs[item.id] = el }"
                                            class="w-full rounded border border-slate-300 dark:border-slate-600 bg-cyan-50 dark:bg-cyan-900/30 px-1 py-0.5 text-center text-[11px] text-slate-900 dark:text-slate-100"  />
                                </div>
                                <div class="text-center">
                                    <input v-model="checklist.current[item.id]" type="number" min="0"
                                            :ref="el => { if (el) currentRefs[item.id] = el }"
                                            class="w-full rounded border border-slate-300 dark:border-slate-600 bg-cyan-50 dark:bg-cyan-900/30 px-1 py-0.5 text-center text-[11px] text-slate-900 dark:text-slate-100"  />
                                </div>
                                <div class="flex items-center justify-center">
                                    <span
                                        v-show="statusLabel(item.id, item.prescribe_quantity)"
                                        :class="[
                                            'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                                            statusLabel(item.id, item.prescribe_quantity) === 'OK' && 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
                                            statusLabel(item.id, item.prescribe_quantity) === 'PARTIAL' && 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
                                            statusLabel(item.id, item.prescribe_quantity) === 'LOW' && 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                                        ]">
                                        {{ statusLabel(item.id, item.prescribe_quantity) }}
                                    </span>
                                </div>
                                <div>
                                    <input class="w-full rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-1 py-0.5 text-[11px] text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500" placeholder="Remarks..." v-model="checklist.remarks[item.id]" />
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2 bg-white dark:bg-slate-900 rounded-lg p-3 shadow-sm">
                <ChecklistActions label="Clear"   icon="pi pi-list"     variant="secondary"   @click="handleClear"/>
                <ChecklistActions label="Sample"  icon="pi pi-download" variant="secondary"   @click="handleSample"/>
                <ChecklistActions label="Print"   icon="pi pi-print"    variant="warning"     @click="handlePrint"/>
                <ChecklistActions label="Draft"   icon="pi pi-save"     variant="secondary"   @click="handleDraft"/>
                <ChecklistActions label="Submit to DMERT" icon="pi pi-check" variant="primary"
                    :loading="isSubmitting"
                    :disabled="isSubmitting"
                    @click="handleSubmit"
                />
            </div>
        </div>
    </UserLayout>
    <ConfirmationDialog
      ref="confirmationDialog"
      header="Confirm Submission"
      :acceptLabel="'Submit'"
      acceptSeverity="success"
      rejectSeverity="secondary"
      @accept="handleConfirmSubmit"
      @reject="handleRejectSubmit"
    />

</template>