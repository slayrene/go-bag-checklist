<script setup>
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import UnathorizedAccess from '@/views/errors/UnathorizedAccess.vue';
    import { useModalStore } from '@/stores/modal';
    import api from '@/axios/api';
    import { onMounted, ref, watch } from 'vue';
    import ContentHeader from '@/components/shareable/ContentHeader.vue';
    import { useValidatePermissionStore } from '@/stores/validatePermission';

    onMounted(async () => {
        await fetchGobag();
    });

    // STORES
    const modal = useModalStore();
    const permission = useValidatePermissionStore();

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
    <div v-if="permission.can('pending checklist')">
        <ContentHeader
            title="Checklist Queue"
            description="Pending Checklist"
        />
            <PendingSkeleton v-if="isLoading"/>

            <EmptyState
                v-else-if="goBags.length === 0"
                title="No pending checklist yet."
                description="All go bags are currently up to date."
            />

            <div v-else class="grid gap-4 md:grid-cols-3">
                <ChecklistCard :gobags="goBags" :open-on-click="true" />
            </div>
    </div>

    <UnathorizedAccess v-else/>
</template>