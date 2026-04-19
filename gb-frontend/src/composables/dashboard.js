import { ref } from 'vue';
import api from '@/axios/api';

export function useDashboardMetrics(showToast) {
    const users = ref(0);
    const pendings = ref(0);
    const validated = ref(0);
    const gobags = ref(0);

    const fetchUsers = async () => {
        try {
            const res = await api.get('/v1/users/count');
            users.value = res.data.count || 0;
        } catch {
            showToast('error', 'Failed to fetch users count.');
        }
    };

    const fetchPending = async () => {
        try {
            const res = await api.get('/v1/gobags/pending-count');
            if (res.data?.success) {
                pendings.value = res.data.count;
            }
        } catch {
            showToast('error', 'Failed to fetch pending count.');
        }
    };

    const fetchValidated = async () => {
        try {
            const res = await api.get('/v1/gobags/validated-count');
            if (res.data?.success) {
                validated.value = res.data.count;
            }
        } catch {
            showToast('error', 'Failed to fetch validated count.');
        }
    };

    const fetchGobags = async () => {
        try {
            const res = await api.get('/v1/gobags/gobags-count');
            if (res.data?.success) {
                gobags.value = res.data.count;
            }
        } catch {
            showToast('error', 'Failed to fetch gobags count.');
        }
    };

    const fetchAll = async () => {
        await Promise.all([
            fetchUsers(),
            fetchPending(),
            fetchValidated(),
            fetchGobags()
        ]);
    };

    return {
        users,
        pendings,
        validated,
        gobags,
        fetchAll
    };
}