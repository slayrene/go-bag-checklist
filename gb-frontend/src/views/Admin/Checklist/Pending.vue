<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import { useModalStore } from '@/stores/modal';
    import { useAuthStore } from '@/stores/auth';
    import { useDivisions } from '@/composables/division';
    import api from '@/axios/api';
    import { onMounted, ref, watch, computed } from 'vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import { Select } from 'primevue';

    onMounted(async () => {
        await Promise.all([
            fetchDivisions(), 
            fetchGobag()
        ]);
    });

    // STORES
    const modal = useModalStore();
    const authStore = useAuthStore();

    // DIVISIONS
    const { divisions, fetchDivisions } = useDivisions();

    // GOBAG LIST
    const goBags = ref([]);

    // LOADING STATE
    const isLoading = ref(true);

    // DIVISION FILTER
    const selectedDivision = ref();

    // CHECK IF USER HAS ADMIN ROLES
    const isAdminOrChairperson = computed(() => {
        const roles = authStore.user?.roles ?? [];
        return roles.includes('Super Admin') || roles.includes('Chairperson');
    });

    /**
     * THIS LISTENS TO EVERY CHANGES 
     * OF MODAL STATE/PROPERTY "refetch"
     * IF IT CHANGED, THEN CALL fetchGobag()
     * TO REFETCH THE DATA (REFRESH THE PAGE)
     **/ 
    watch(() => modal.refetch, () => {
        fetchGobag();
    });

    // WATCH SELECTED DIVISION AND REFETCH
    watch(() => selectedDivision.value, () => {
        fetchGobag();
    });

    const fetchGobag = async () => {
        try {
            const params = { division_id: selectedDivision.value };
            const response = await api.get('/v1/gobags', { params });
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
    <ContentHeader
        title="Checklist Queue"
        description="Pending Checklist"> 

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
            v-else-if="goBags.length === 0"
            title="No pending checklist yet."
            description="All go bags are currently up to date."
        />
        <div v-else class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
            <ChecklistCard :gobags="goBags" :open-on-click="true" />
        </div> 
    </div> 
</template>