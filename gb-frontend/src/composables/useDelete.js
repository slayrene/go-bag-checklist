import { ref } from 'vue';
import api from '@/axios/api';
import { useShowToast } from '@/composables/toast';
import { useConfirmDialog } from '@/composables/confirmation';

export function useDelete(endpoint, refetch, pageName, itemNameField = 'name') {
    const showToast = useShowToast();
    const { showConfirm } = useConfirmDialog();
    const currentItemToDelete = ref(null);
    const loading = ref(false);
    const formattedPageName = pageName.charAt(0).toUpperCase() + pageName.slice(1);

    const deleteItem = async (item) => {
        if (loading.value) return;
        
        currentItemToDelete.value = item;
        const itemDisplayName = item?.[itemNameField] || 'this item';
        
        await showConfirm({
            message: `Are you sure you want to delete the ${pageName} "${itemDisplayName}"?`,
            header: 'Delete Confirmation',
            onAccept: async () => {
                await performDelete(itemDisplayName);
            },
            onReject: () => {
                showToast('info', 'Deletion cancelled.');
            }
        });
    };

    const performDelete = async (itemDisplayName) => {
        loading.value = true;

        try {
            await api.delete(`${endpoint}/${currentItemToDelete.value.id}`);
            await refetch?.();
            showToast('success', `${formattedPageName} "${itemDisplayName}" deleted successfully.`);
            return true;
        } catch (error) {
            console.error(`Error deleting ${pageName}:`, error);
            showToast('error', error.response?.data?.message || `Failed to delete ${pageName}.`);
            return false;
        } finally {
            currentItemToDelete.value = null;
            loading.value = false;
        }
    };

    return {
        currentItemToDelete,
        loading,
        deleteItem,
    };
}
