<script setup>
    import api from '@/axios/api';
    import UserLayout from '@/components/layout/UserLayout.vue';
    import PendingSkeleton from '@/components/shareable/PendingSkeleton.vue';
    import EmptyState from '@/components/shareable/EmptyState.vue';
    import ChecklistCard from '@/components/ui/ChecklistCard.vue';
    import { useDateConverter } from '@/composables/dateConverter';
    import { useGetInitial } from '@/composables/getInitial';
    import { useShowToast } from '@/composables/toast';
    import { useModalStore } from '@/stores/modal';
    import { onMounted, ref, watch } from 'vue';
    import { useConfirmDialog } from '@/composables/confirmation';

    onMounted(async () => {
        await fetchUser();
    });

    // COMPOSABLES
    const { dateConverter } = useDateConverter();
    const getInitial    = useGetInitial();
    const showToast = useShowToast();
    const modal = useModalStore();
    const { showConfirm } = useConfirmDialog();

    // REACTIVE VARIABLES
    const gobags = ref([]);
    const user = ref([]);
    const isLoading = ref(true);
    const currentGobagToDelete = ref(null);
        
    /**
     * THIS LISTENS TO EVERY CHANGES
     * OF MODAL STATE/PROPERTY "refetch"
     * IF IT CHANGED, THEN CALL fetchGobag()
     * TO REFETCH THE DATA (REFRESH THE PAGE)
     **/
    watch(() => modal.refetch, () => {
        if (user.value?.id) {
            fetchGobag(user.value.id);
        }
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

    const fetchGobag = async (id) => {
        try {
            const response = await api.get(`/v1/gobags/user/${id}`);
            processGobagResponse(response);
        }
        catch (error) {
            console.log(error.response);
        }
        finally {
            isLoading.value = false;
        }
    };

    const handleDelete = (gobag) => {
        currentGobagToDelete.value = gobag;
        showConfirm({
            message: 'Are you sure you want to delete this go bag? This action cannot be undone.',
            acceptLabel: 'Yes, Delete',
            onAccept: async () => {
                await handleDeleteConfirm();
            },
            onReject: () => {
                showToast('info', 'Delete cancelled.');
            }
        });
    };

    const handleDeleteConfirm = async () => {
        if (!currentGobagToDelete.value?.id) {
            return;
        }

        try {
            const response = await api.delete(`/v1/gobags/${currentGobagToDelete.value.id}`);
            processDeleteResponse(response);
        }
        catch (error) {
            showToast('error', error.response?.data?.message || 'Failed to delete go-bag.');
        }
        finally {
            currentGobagToDelete.value = null;
        }
    };

    const processUserResponse = (response) => {
        if (response.data?.success) {
            user.value = response.data?.user;
            fetchGobag(user.value.id);
        }
    };

    const processGobagResponse = (response) => {
        if (response.data?.success) {
            gobags.value = Array.isArray(response.data?.gobags.data)
                ? response.data.gobags.data
                : [];
        }
    };

    const processDeleteResponse = (response) => {
        if (response.data?.success) {
            showToast('success', response.data?.message);
            modal.refetch++;
        }
    };
</script>

<template>
    <UserLayout>
        <PendingSkeleton v-if="isLoading"/>

        <EmptyState
            v-if="gobags.length === 0"
            title="No pending checklist yet."
            description="All go bags are currently up to date."
        />

        <div v-else class="grid gap-4 md:grid-cols-3">
            <ChecklistCard
                :gobags="gobags"
                :with-actions="true"
                @edit="modal.onOpen('updateGobagHistory', $event)"
                @delete="handleDelete($event)"
            />
        </div>
    </UserLayout>
</template>