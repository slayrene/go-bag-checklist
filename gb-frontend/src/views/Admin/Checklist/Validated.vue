<script setup>
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import api from '@/axios/api';
    import { computed, onMounted, ref, watch } from 'vue';
    import { useShowToast } from '@/composables/toast';
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import { useAuthStore } from '@/stores/auth';
    import { useDivisions } from '@/composables/division';
    import { Select } from 'primevue';

    onMounted(async () => {
        await Promise.all([
            fetchDivisions(), 
            fetchAllValidatedGobags()
        ]);
    });
    
    const showToast = useShowToast();
    const authStore = useAuthStore();
    const { divisions, fetchDivisions } = useDivisions();

    const validatedGobags = ref([]);
    const isLoading = ref(true);
    const selectedDivision = ref();

    // WATCH SELECTED DIVISION AND REFETCH
    watch(() => selectedDivision.value, () => {
        fetchAllValidatedGobags();
    });

    const isAdminOrChairperson = computed(() => {
        const roles = authStore.user?.roles ?? [];
        return roles.includes('Super Admin') || roles.includes('Chairperson');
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
            const params = { division_id: selectedDivision.value } || {};
            const response = await api.get('/v1/gobags/validated', { params });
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
        description="Validated Go Bags">
        <div v-if="isAdminOrChairperson && divisions.length > 0">
            <Select v-model="selectedDivision"
                    :options="divisions"
                    optionLabel="code" 
                    optionValue="id"
                    placeholder="All divisions"
                    class="w-full text-sm"
            />
        </div>
    </ContentHeader>
   
    <div class="space-y-4">
        <PendingSkeleton v-if="isLoading" />
        <EmptyState
            v-else-if="validatedGobags.length === 0"
            title="No validated go bags yet."
            description="Validated submissions will appear here once reviewed."
        />
        <div v-else class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <ChecklistCard :gobags="validatedGobags"/>
        </div>
    </div>
</template>