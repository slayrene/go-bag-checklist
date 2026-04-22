<script setup>
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import { onMounted, ref } from 'vue'
    import api from '@/axios/api'
    import UserLayout from '@/components/layout/UserLayout.vue'
    import { useUser } from '@/composables/user'
    import { useSemester } from '@/composables/semester'
    import { useShowToast } from '@/composables/toast'

    onMounted(async () => {
        await fetchCategoryItems()
        await fetchDivisions()
        await fetchCurrentUser()
        await fetchSemesters()
    })

    const openId = ref('all')
    const isSubmitting = ref(false)

    // COMPOSABLES
    const { user, fetchCurrentUser } = useUser()
    const { semesters, fetchSemesters } = useSemester()
    const showToast = useShowToast()

    const categories = ref([])
    const divisions = ref([])

    const fetchCategoryItems = async () => {
    try {
        console.log('Fetching categories from /v1/categories...')
        const response = await api.get('/v1/categories')
        console.log('Categories API Response:', response.data)
    
        let cats = response.data.categories?.data || response.data.categories || []
        if (!cats || cats.length === 0) {
            console.log('No categories returned from API')
            categories.value = []
        return
        }

        categories.value = cats
        console.log('Loaded categories with items:', categories.value)
    } catch (error) {
        console.error('ERROR FETCHING CATEGORIES:', error)
    }
    }


    const fetchDivisions = async () => {
        try {
            const response = await api.get('/v1/divisions')
            divisions.value = response.data.divisions
            console.log('Fetched divisions:', response.data.divisions)
        } catch (error) {
            console.error('ERRRRORR FETCHING DIVISIONS SA CHECHLIST TO:', error)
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

    const handleSubmit = async () => { }
    const handleClear = () => { console.log('Clear all data')}
    const handleSample = () => { console.log('Load sample data') };
    const handlePrint = () => { window.print() };
    const handleDraft = () => { console.log('Save as draft') };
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
                <div class="grid gap-2 md:grid-cols-3">
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">Name of Go-bag Owner</label>
                        <p class="text-sm font-semibold text-slate-900 py-1">{{ user?.name || 'N/A' }}</p>
                    </div>
                    <div class="flex flex-col mt-1">
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">Year Covered</label>
                        <select id="semester" ref="semesterRef" class="w-3/4 mt-1 rounded-lg border border-slate-300 bg-white px-3 py-1 text-sm font-semibold text-slate-700">
                            <option value="">-- Select Semester --</option>
                            <option v-for="semester in semesters" :key="semester.id" :value="semester.id">
                                {{ semester.name }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-wide text-slate-700 dark:text-slate-300">
                            Division / Office
                        </label>
                        <p class="text-sm font-semibold text-slate-900 mt-1">{{ user?.division?.name || 'No division assigned' }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-300 dark:border-slate-700 p-3 space-y-2 shadow-sm">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-[9px] font-semibold uppercase tracking-[0.08em]">
                        <span class="text-slate-700 dark:text-slate-300">Color Legend:</span>
                        <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 bg-blue-500 rounded"></div>
                        <span class="text-slate-600 dark:text-slate-400">1st Sem</span>
                        </div>
                        <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 bg-blue-700 rounded"></div>
                        <span class="text-slate-600 dark:text-slate-400">2nd Sem</span>
                        </div>
                        <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 bg-cyan-400 rounded"></div>
                        <span class="text-slate-600 dark:text-slate-400">Current Qty</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-[9px] font-semibold uppercase tracking-[0.08em]">
                        <span class="text-slate-700 dark:text-slate-300">Status Legend:</span>
                        <span class="rounded-full bg-emerald-100 dark:bg-emerald-900/30 px-1.5 py-0.5 text-emerald-700 dark:text-emerald-400 border border-emerald-300 dark:border-emerald-700 text-[8px]">OK</span>
                        <span class="rounded-full bg-yellow-100 dark:bg-yellow-900/30 px-1.5 py-0.5 text-yellow-700 dark:text-yellow-400 border border-yellow-300 dark:border-yellow-700 text-[8px]">PARTIAL</span>
                        <span class="rounded-full bg-rose-100 dark:bg-rose-900/30 px-1.5 py-0.5 text-rose-700 dark:text-rose-400 border border-rose-300 dark:border-rose-700 text-[8px]">LOW</span>
                    </div>
                </div>

                <!-- Stats Bar -->
                <div class="grid grid-cols-7 gap-2 bg-blue-900 dark:bg-blue-950 text-white rounded-lg p-2">
                    <div class="text-center">
                        <div class="text-xl font-bold"></div>
                        <div class="text-[8px] uppercase tracking-wide">Total</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-emerald-400"></div>
                        <div class="text-[8px] uppercase tracking-wide">OK</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-yellow-400"></div>
                        <div class="text-[8px] uppercase tracking-wide">Partial</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-rose-400"></div>
                        <div class="text-[8px] uppercase tracking-wide">Low/Miss</div>
                    </div>
                    <div class="text-center space-y-1 grid-span-2">
                        <div class="text-[8px] font-semibold">Completion</div>
                        <div class="bg-blue-800 dark:bg-blue-900 rounded-full h-1 overflow-hidden">
                        <div class="bg-yellow-500 h-full transition-all" ></div>
                        </div>
                        <div class="text-[8px] font-bold">%</div>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-300 dark:border-slate-700 shadow-md overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-300 dark:border-slate-700 px-4 py-2 bg-slate-50 dark:bg-slate-800">
                    <h3 class="text-xs font-bold text-slate-900 dark:text-slate-100">Items:</h3>
                    <div class="flex gap-1">
                        <button @click="expandAll" class="text-[10px] font-semibold px-2 py-1 rounded border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            ▼ Expand All
                        </button>
                        <button @click="collapseAll" class="text-[10px] font-semibold px-2 py-1 rounded border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            ▲ Collapse All
                        </button>
                    </div>
                </div>

                <div class="space-y-0">
                    <section v-for="category in categories" :key="category.id" class="border-b border-slate-300 dark:border-slate-700">
                        <button class="w-full flex items-center justify-between px-4 py-2 text-left hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors" @click="toggle(category.id)">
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
                                <div>Initial<br><span class="text-[7px] font-normal">(start)</span></div>
                                <div>Current<br><span class="text-[7px] font-normal">(end)</span></div>
                                <div>Status</div>
                                <div>Remarks<br><span class="text-[7px] font-normal">(Rep)</span></div>
                            </div>

                            <!-- Table Rows -->
                            <div v-for="(item, idx) in (category.items || [])" :key="item.id"
                                :class="['grid gap-0 px-2 py-1.5 text-xs border-b border-slate-200 dark:border-slate-700', idx % 2 === 0 ? 'bg-white dark:bg-slate-800' : 'bg-slate-50 dark:bg-slate-900']"
                                style="grid-template-columns: 2.5fr 1.5fr 1fr 1fr 1fr 1.5fr;">
                                <div class="flex items-center gap-1">
                                    <input type="checkbox" class="accent-emerald-500" />
                                    <span class="font-semibold text-slate-900 dark:text-slate-100 text-[11px]">{{ item.name }}</span>
                                </div>
                                <div class="text-center">
                                    <input class="w-full rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-1 py-0.5 text-center text-[11px] text-slate-900 dark:text-slate-100" />
                                </div>
                                <div class="text-center border-r border-slate-300 dark:border-slate-700">
                                    <input class="w-full rounded border border-slate-300 dark:border-slate-600 bg-cyan-50 dark:bg-cyan-900/30 px-1 py-0.5 text-center text-[11px] text-slate-900 dark:text-slate-100"  />
                                </div>
                                <div class="text-center">
                                    <input class="w-full rounded border border-slate-300 dark:border-slate-600 bg-cyan-50 dark:bg-cyan-900/30 px-1 py-0.5 text-center text-[11px] text-slate-900 dark:text-slate-100"  />
                                </div>
                                <div class="flex items-center justify-center">
                                    <span class="rounded-full px-1.5 py-0.5 text-center text-[9px] font-bold" >OK</span>
                                </div>
                                <div>
                                    <input class="w-full rounded border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 px-1 py-0.5 text-[11px] text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500" placeholder="Remarks..." />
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
                <ChecklistActions label="Submit"  icon="pi pi-check"    variant="primary"     @click="handleSubmit"/>
            </div>
        </div>
    </UserLayout>

</template>