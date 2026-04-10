<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';

    onMounted(async () => {
        await fetchGobag();
    });

    const goBags = ref([]);
    const isLoading = ref(true);
    
    const fetchGobag = async () => {
        try {
            const response = await api.get('/v1/gobags');
            processResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
        finally {
            isLoading.value = false;
        }
    };

    const processResponse = (response) => {
        if (response.data?.success) {
            goBags.value = Array.isArray(response.data?.gobags?.data)
                ? response.data.gobags.data
                : [];
        }
    };
</script>

<template>
    <section class="mx-auto w-full max-w-7xl space-y-5">
        <header class="space-y-1">
            <p class="section-caption uppercase tracking-[0.16em]">Checklist Queue</p>
            <h1 class="section-title font-extrabold">Pending Checklist</h1>
        </header>

        <PendingSkeleton v-if="isLoading"/>

        <EmptyState
            v-else-if="goBags.length === 0"
            title="No pending checklist yet."
            description="All go bags are currently up to date."
        />

        <div v-else class="grid gap-4 md:grid-cols-3">
            <ChecklistCard :go-bags="goBags" />
        </div>
    </section>
</template>