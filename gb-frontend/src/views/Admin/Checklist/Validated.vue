<script setup>
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import { useDateConverter } from '@/composables/dateConverter';
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';
    import { useShowToast } from '@/composables/toast';
    import ChecklistCardv2 from '@/components/ui/ChecklistCardv2.vue';
    const showToast = useShowToast();

    const validatedGobags = ref([]);
    const isLoading = ref(true);

    onMounted(async () => {
        await fetchAllValidatedGobags();
    });

    const processResponse = (response) => {
        if (response.data?.success) {
            validatedGobags.value = Array.isArray(response.data?.gobags?.data)
                ? response.data.gobags.data
                : [];
        }  
    };

    const fetchAllValidatedGobags = async () => {
        try {
            const response = await api.get('/v1/gobags/validated');
            processResponse(response);
        }
        catch (error) {
            showToast('Error fetching validated go bags.', 'error');
        }
        finally {
            isLoading.value = false;
        }
    };
</script>

<template>
    <section class="mx-auto w-full max-w-7xl space-y-5">
        <header class="space-y-1">
            <p class="section-caption uppercase tracking-[0.16em]">Checklist History</p>
            <h1 class="section-title font-extrabold">Validated Go Bags</h1>
        </header>

        <PendingSkeleton v-if="isLoading" />

        <EmptyState
            v-else-if="validatedGobags.length === 0"
            title="No validated go bags yet."
            description="Validated submissions will appear here once reviewed."
        />

        <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <ChecklistCardv2 :validated-gobags="validatedGobags" />
        </div>
    </section>
</template>