<script setup>
    import { ref, onMounted, watch } from 'vue'
    import { useModalStore } from '@/stores/modal'
    import { useSemester } from '@/composables/semester'
    import { useShowToast } from '@/composables/toast'
    import Input from '@/components/shareable/Input.vue'
    import ChecklistActions from '@/components/shareable/ChecklistActions.vue'
    import api from '@/axios/api'
    import { useConfirmDialog } from '@/composables/confirmation';
    
    // INITIALIZE STORES AND COMPOSABLES
    const modalStore = useModalStore();
    const { semesters, fetchSemesters } = useSemester();
    const showToast = useShowToast();
    const { showConfirm } = useConfirmDialog();

    // DEFINE COMPONENT PROPS
    const props = defineProps({
        gobag: { 
            type: Object,
            required: true 
        }
    });

    // REACTIVE STATE VARIABLES
    const isUpdating  = ref(false);
    const editOpenId  = ref(null);
    const categories  = ref([]);
    const editForm = ref({
        semester_id: '',
        item_id:     [],
        initial:     [],
        current:     [],
        remarks:     [],
    });

    // LIFECYCLE HOOKS
    onMounted(async () => {
        await fetchPageData();
        await fetchSemesters();
    });

    // API INTERACTION METHODS
    const fetchPageData = async () => {
        try {
            const response = await api.get('/v1/categories');
            setCategoryValue(response);
        } 
        catch (e) {
            console.error(e);
        }
    }

    const handleUpdate = async () => {
        // VALIDATE FORM BEFORE PROCEEDING TO API CALL
        if (!validateForm()) return;
        if (isUpdating.value) return;

        await showConfirm({
            message: 'Are you sure you want to update this go bag?',
            acceptLabel: 'Update Gobag',
            acceptSeverity: 'success',
            onAccept: async () => {
                await performUpdate();
            },
            onReject: () => {
                showToast('info', 'Update cancelled.');
            }
        });
    };

    const performUpdate = async() => {
        isUpdating.value = true
        try {
            const payload = buildPayload();
            const response = await api.put(`/v1/gobags/${props.gobag.id}`, payload);
            setUpdateResponse(response);
        } 
        catch (error) {
            showToast('error', error.response?.data?.message || 'Update failed.');
        } 
        finally {
            isUpdating.value = false
        }
    }

    // SETTER FUNCTIONS FOR CLEAN STATE MANAGEMENT
    const setCategoryValue = (response) => {
        if (response.data?.success) {
            categories.value = response.data.categories?.data || response.data.categories || [];
        }
    }

    const setFormValue = (semesterId, items) => {
        // RESET FORM STATE TO PREVENT DATA OVERLAP
        editForm.value = {
            semester_id: semesterId,
            item_id: [],
            initial: [],
            current: [],
            remarks: [],
        }

        // POPULATE FORM FIELDS BASED ON ITEM DATA
        items.forEach((i) => {
            const itemId = resolveItemId(i)
            if (!itemId) return

            editForm.value.item_id.push(itemId)
            editForm.value.initial[itemId] = i?.initial ?? ''
            editForm.value.current[itemId] = i?.current ?? ''
            editForm.value.remarks[itemId] = i?.remarks ?? ''
        })

        editOpenId.value = 'all'
    }

    const setUpdateResponse = (response) => {
        if (response.data?.success) {
            showToast('success', response.data?.message)
            modalStore.refetch++
            modalStore.onClose()
        }
    }

    // DATA TRANSFORMATION AND VALIDATION HELPERS
    const buildPayload = () => {
        const checkedIds = editForm.value.item_id
        return {
            semester_id: Number(editForm.value.semester_id),
            item_id:     checkedIds.map((id) => Number(id)),
            initial:     checkedIds.map(id => editForm.value.initial[id] ?? 0),
            current:     checkedIds.map(id => editForm.value.current[id] ?? 0),
            remarks:     checkedIds.map(id => editForm.value.remarks[id] ?? null),
        }
    }

    const validateForm = () => {
        if (!editForm.value.semester_id) {
            showToast('error', 'Please select a semester.');
            return false;
        }
        if (editForm.value.item_id.length === 0) {
            showToast('error', 'Please check at least one item.');
            return false;
        }

        return true;
    }

    const resolveSemesterId = (gobag) => {
        const direct = gobag?.semester_id ?? gobag?.semester?.id;
        if (direct) return String(direct);

        const semesterName = gobag?.semester?.name;
        const matched = (semesters.value || []).find(
          (s) => String(s?.name || '').trim().toLowerCase() === String(semesterName || '').trim().toLowerCase()
        );

        return matched?.id ? String(matched.id) : '';
    }

    const resolveItemId = (item) => {
        const direct = item?.id ?? item?.item_id;
        if (direct) return String(direct);

        const itemName = item?.name;
        if (!itemName) return null;

        for (const category of categories.value || []) {
            const found = (category?.items || []).find(
                (catItem) => String(catItem?.name || '').trim().toLowerCase() === String(itemName).trim().toLowerCase()
            );

            if (found?.id) return String(found.id);
        }

        return null;
    }

    const prefillForm = () => {
        const g = props.gobag;
        const semesterId = resolveSemesterId(g);
        const items = Array.isArray(g?.items) ? g.items : [];
        setFormValue(semesterId, items);
    }

    // WATCHERS FOR REACTIVE SYNCHRONIZATION
    watch(
      () => props.gobag,
      () => prefillForm(),
      { immediate: true, deep: true }
    );

    watch([semesters, categories], () => {
      if (props.gobag?.id) prefillForm()
    });

    // UI INTERACTION LOGIC
    const toggle = (id) => {
        if (editOpenId.value === 'all') editOpenId.value = id;
        else editOpenId.value = editOpenId.value === id ? null : id;
    };

    const statusLabel = (itemId, prescribed) => {
        const current = Number(editForm.value.current[itemId]);

        if (!current) return false;
        if (current > prescribed / 2) return 'ok';
        if (current == prescribed / 2) return 'partial';
        
        return 'low';
    }
</script>

<template>
  <div class="fixed inset-0 z-50 flex items-start justify-center bg-black/45 overflow-y-auto py-5 px-3" @click.self="modalStore.onClose()">
    <div class="w-full max-w-2xl rounded-[28px] border border-stone-200 bg-white dark:border-slate-700 overflow-hidden shadow-xl my-auto">
      <!-- Header -->
      <div class="flex items-start px-6 py-5 border-b border-stone-200 dark:border-slate-700">
        <div class="flex flex-col">
          <h2 class="text-base font-semibold leading-tight">
            Update Gobag
          </h2>
          <p class="text-xs text-gray-500 mt-0.5">
            Modify the details below
          </p>
        </div>

        <div class="ml-auto flex items-center gap-2 shrink-0">
          <button @click="modalStore.onClose()" 
                  class="rounded-full border cursor-pointer border-stone-300 w-8 h-8 flex items-center justify-center text-stone-400 hover:bg-stone-100 dark:border-slate-700 text-lg leading-none">×</button>
        </div>
      </div>

      <div class="px-6 py-5 max-h-[70vh] overflow-y-auto space-y-3">
        <!-- Profile fields --> 
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
          <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2">
            <p class="text-xs font-semibold text-slate-600">Personnel Name</p>
            <p class="mt-1 text-sm font-semibold text-slate-900">
              {{ gobag?.user?.name }}
            </p>
          </div>

          <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2">
            <p class="text-xs font-semibold text-slate-600">Division</p>
            <p class="mt-1 text-sm font-semibold text-slate-900">
              {{ gobag?.user?.division?.code }}
            </p>
          </div>

          <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2 col-span-2 sm:col-span-1">
            <label class="text-xs font-semibold text-slate-600">Semester *</label>
            <select v-model="editForm.semester_id"
              class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-1 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">— Select Semester —</option>
              <option v-for="s in semesters" :key="s.id" :value="String(s.id)">
                {{ s.name }}
              </option>
            </select>
          </div>
        </div>

        <!-- Checklist -->
        <div class="flex items-center justify-between pt-1">
          <h3 class="text-base font-semibold">Go-Bag Checklist</h3>
          <div class="flex gap-2 text-xs font-semibold">
            <button @click="editOpenId = 'all'"  class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-100">Expand all</button>
            <button @click="editOpenId = null"   class="rounded-full border border-slate-200 px-3 py-1.5 text-slate-600 hover:bg-slate-100">Collapse all</button>
          </div>
        </div>

        <div class="space-y-3">
          <article v-for="category in categories" :key="category.id" class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-50">
            <button class="flex w-full cursor-pointer items-center justify-between px-4 py-3 text-left" @click="toggle(category.id)">
              <div>
                <p class="text-base font-semibold text-slate-900">{{ category.name }}</p>
                <p class="text-xs text-slate-500">{{ category.items.length }} checklist items</p>
              </div>
              <span class="text-slate-500">{{ editOpenId === category.id || editOpenId === 'all' ? '−' : '+' }}</span>
            </button>

            <div v-if="editOpenId === category.id || editOpenId === 'all'" class="space-y-2 border-t border-slate-200 bg-white p-3">
              <div v-for="item in category.items" :key="item.id" class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                <div class="mb-2 flex items-start justify-between gap-2">
                  <label class="flex items-center gap-2">
                    <input type="checkbox" :value="String(item.id)" class="h-4 w-4 accent-blue-600" v-model="editForm.item_id" />
                    <span class="text-sm font-semibold text-slate-800">{{ item.name }}</span>
                  </label>
                  <span v-show="statusLabel(item.id, item.prescribe_quantity)"
                    :class="[
                      'rounded-full px-2.5 py-1 text-[11px] font-semibold',
                      statusLabel(item.id, item.prescribe_quantity) === 'ok'      && 'bg-emerald-100 text-emerald-700',
                      statusLabel(item.id, item.prescribe_quantity) === 'partial' && 'bg-amber-100 text-amber-700',
                      statusLabel(item.id, item.prescribe_quantity) === 'low'     && 'bg-rose-100 text-rose-700',
                    ]">
                    {{ statusLabel(item.id, item.prescribe_quantity) }}
                  </span>
                </div>
                <div class="hidden gap-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600 sm:grid sm:grid-cols-4">
                  <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Prescribed</div>
                  <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Initial</div>
                  <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Current</div>
                  <div class="rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1.5 text-center">Remarks</div>
                </div>
                <div class="grid gap-2 sm:grid-cols-4 mt-2">
                  <Input type="number" min="0" bgColor="bg-slate-100" v-model="item.prescribe_quantity" disabled />
                  <Input type="number" min="0" v-model="editForm.initial[item.id]" />
                  <Input type="number" min="0" v-model="editForm.current[item.id]" />
                  <Input v-model="editForm.remarks[item.id]" />
                </div>
                <div class="mt-1 flex gap-2 rounded-xl bg-rose-50 border border-rose-100 p-2.5">
                  <i class="pi pi-comment text-rose-500 mt-0.5 text-xs"></i>
                  <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase text-rose-400 leading-none mb-1">DMERT Rep Feedback</span>
                    <p class="text-xs text-rose-700 italic leading-snug">
                      <!-- "{{ props.gobag?.items?.div_rep_remarks ?? 'No feedback for this item.' }}" -->
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>

      <!-- Footer -->
      <div class="flex flex-wrap items-center justify-center gap-2 px-6 py-4 border-t border-stone-200 dark:border-slate-700">
        <ChecklistActions label="Discard"      icon="pi pi-times"    variant="secondary" @click="modalStore.onClose()"/>
        <ChecklistActions
          label="Save Changes"
          icon="pi pi-check"
          variant="primary"
          :loading="isUpdating"
          :disabled="isUpdating"
          @click="handleUpdate"
        />
      </div>
    </div>
  </div>
</template>
