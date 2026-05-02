<script setup>
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import api from '@/axios/api';
    import { onMounted, ref } from 'vue';
    import { useShowToast } from '@/composables/toast';
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
   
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
    <ContentHeader
        title="Checklist History"
        description="Validated Go Bags"
    />
   
    <PendingSkeleton v-if="isLoading" />


    <EmptyState
        v-else-if="validatedGobags.length === 0"
        title="No validated go bags yet."
        description="Validated submissions will appear here once reviewed."
    />


    <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <ChecklistCard :gobags="validatedGobags"/>
    </div>
</template>