<script setup>
    import api from '@/axios/api';
    import UserLayout from '@/components/layout/UserLayout.vue';
    import { Button } from 'primevue';
    import { useModalStore } from '@/stores/modal';
    import { useDateConverter } from '@/composables/dateConverter';
    import { useGetInitial } from '@/composables/getInitial';
    import { onMounted, ref, watch } from 'vue';

    onMounted(async () => {
        await fetchUser();
    });

    // MODAL STORE
    const modal = useModalStore();

    // COMPOSABLES
    const dateConverter = useDateConverter();
    const getInitial    = useGetInitial();

    // REACTIVE VARIABLES
    const gobags = ref([]);
    const user = ref([]);
    const isLoading = ref(true);

        
    /**
     * THIS LISTENS TO EVERY CHANGES
     * OF MODAL STATE/PROPERTY "refetch"
     * IF IT CHANGED, THEN CALL fetchGobag()
     * TO REFETCH THE DATA (REFRESH THE PAGE)
     **/
    watch(() => modal.refetch, () => {
        // fetchGobag(user.value);
    });
    
    const fetchUser = async () => {
        try {
            const response = await api.get('/v1/auth/me');
            processUserResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
    };

    const processUserResponse = (response) => {
        if (response.data?.success) {
            user.value = response.data?.user;
            fetchGobag(user.value.id);
        }
    };

    const fetchGobag = async (id) => {
        try {
            const response = await api.get(`/v1/gobags/user/${id}`);
            console.log(response.data)
            processGobagResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
        finally {
            isLoading.value = false;
        }
    };

    const processGobagResponse = (response) => {
        if (response.data?.success) {
            gobags.value = Array.isArray(response.data?.gobags.data)
                ? response.data.gobags.data
                : [];
        }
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

    <UserLayout v-else>
        <div class="grid gap-4 md:grid-cols-3">
            <article
                v-for="(gobag, index) in gobags"
                :key="`pending-checklist-${index}`"
                class="rounded-2xl border border-stone-200 bg-stone-50 overflow-hidden"
            >
                <!-- Header -->
                <header class="flex items-start justify-between gap-3 px-5 py-4 border-b border-stone-200">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-11 w-11 shrink-0 rounded-full bg-green-50 border border-green-200 flex items-center justify-center text-xs font-medium text-green-800 tracking-wide">
                            {{ getInitial(user?.name) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-[15px] font-semibold text-stone-900 tracking-tight" style="font-family: Georgia, serif;">
                                {{ user?.name }}
                            </p>
                            <p class="mt-0.5 text-[10px] font-medium uppercase tracking-widest text-stone-400">
                                {{ dateConverter(gobag?.created_at) }}
                            </p>
                        </div>
                    </div>

                    <!-- Right side: badge + action buttons -->
                    <div class="shrink-0 flex flex-col items-end gap-2 mt-0.5">
                        <span
                            class="rounded px-2.5 py-1 text-[9px] font-semibold uppercase tracking-widest border"
                            :class="gobag?.semester?.name === 'First Semester'
                                ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                                : 'bg-amber-50 text-amber-800 border-amber-200'"
                        >
                            {{ gobag?.semester?.name }}
                        </span>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-1.5">
                            <Button 
                                icon="pi pi-pencil" 
                                class="p-button-rounded p-button-text p-button-sm"
                            />
                            <Button 
                                icon="pi pi-trash" 
                                class="p-button-rounded p-button-text p-button-danger p-button-sm"
                            />
                        </div>
                    </div>
                </header>

                <!-- Body -->
                <div class="px-5 py-4 space-y-3">
                    <!-- Section meta -->
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] font-semibold uppercase tracking-[0.14em] text-stone-400">
                            Pending Items
                        </span>
                        <span class="rounded px-2 py-0.5 text-[10px] font-medium text-stone-500 bg-stone-100">
                            {{ gobag?.items?.length ?? 0 }} total
                        </span>
                    </div>

                    <!-- Column labels -->
                    <div class="grid grid-cols-[1fr_56px_56px_80px] pl-9 pr-3 text-[9px] font-semibold uppercase tracking-[0.12em] text-stone-400">
                        <span>Item</span>
                        <span class="text-center">Initial</span>
                        <span class="text-center">Current</span>
                        <span class="text-center">Remarks</span>
                    </div>

                    <!-- Item rows -->
                    <div class="rounded-xl border border-stone-200 bg-white overflow-hidden divide-y divide-stone-100">
                        <div
                            v-for="(item, itemIndex) in gobag?.items"
                            :key="`pending-item-${index}-${itemIndex}`"
                            class="relative grid grid-cols-[1fr_56px_56px_56px] items-center pl-9 pr-3 py-3 transition-colors hover:bg-stone-50"
                        >
                            <!-- Status dot -->
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 h-1.5 w-1.5 rounded-full bg-emerald-400"></span>

                            <span class="text-[13px] text-stone-800 leading-snug pr-2">{{ item?.name }}</span>
                            <span class="text-center text-[13px] font-medium text-stone-700">{{ item?.initial ?? '—' }}</span>
                            <span class="text-center text-[13px] font-medium text-stone-700">{{ item?.current ?? '—' }}</span>
                            <div class="flex justify-center">
                                <span :class="!item?.remarks ? 'italic' : ''" class="inline-flex items-center px-6 py-4 justify-center w-8 h-6 rounded border border-stone-200 bg-stone-50 text-[11px] font-medium text-stone-500">
                                    {{ item?.remarks ?? 'None' }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </article>
        </div>
    </UserLayout>
</template>