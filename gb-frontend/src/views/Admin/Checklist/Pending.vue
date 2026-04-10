<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import { useModalStore } from '@/stores/modal';
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';

    onMounted(async () => {
        await fetchGobag();
    });

    const modal = useModalStore();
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
    <section class="mx-auto w-full max-w-7xl">
        <h1 class="mb-4 text-2xl font-bold text-slate-800">Pending Checklist</h1>

        <PendingSkeleton v-if="isLoading"/>

        <EmptyState
            v-else-if="goBags.length === 0"
            title="No pending checklist yet."
            description="All go bags are currently up to date."
        />

        <div v-else class="grid gap-4 md:grid-cols-3">
            <ChecklistCard :go-bags="goBags" @select="modal.onOpen('checklist')"/>
        </div>
    </section>
</template>