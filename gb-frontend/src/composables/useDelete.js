import { ref } from 'vue';
import api from '@/axios/api';
import { useShowToast } from '@/composables/toast';

export function useDelete(endpoint, refetch, pageName, itemNameField = 'name') {
    const showToast = useShowToast();
    const currentItemToDelete = ref(null);
    const loading = ref(false);
    const formattedPageName = pageName.charAt(0).toUpperCase() + pageName.slice(1);

    const deleteItem = (item, confirmationDialog) => {
        currentItemToDelete.value = item;
        const itemDisplayName = item?.[itemNameField] || 'this item';
        confirmationDialog.showConfirm(`Are you sure you want to delete the ${pageName} "${itemDisplayName}"?`);
    };

    const handleDeleteConfirm = async (confirmationDialog = null) => {
        loading.value = true;
        const itemDisplayName = currentItemToDelete.value[itemNameField] || 'this item';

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
        handleDeleteConfirm,
    };
}
