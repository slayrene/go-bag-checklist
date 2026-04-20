<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import { useModalStore } from '@/stores/modal';
    import api from '@/axios/api';
    import { onMounted, ref, watch } from 'vue';

    onMounted(async () => {
        await fetchGobag();
    });

    // MODAL STORE
    const modal = useModalStore();
    
    // GOBAG LIST
    const goBags = ref([]);

    // LOADING STATE
    const isLoading = ref(true);

    /**
     * THIS LISTENS TO EVERY CHANGES 
     * OF MODAL STATE/PROPERTY "refetch"
     * IF IT CHANGED, THEN CALL fetchGobag()
     * TO REFETCH THE DATA (REFRESH THE PAGE)
     **/ 
    watch(() => modal.refetch, () => {
        fetchGobag();
    });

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
            <ChecklistCard :gobags="goBags" :open-on-click="true" />
        </div>
    </section>
</template>