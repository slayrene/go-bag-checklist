import { computed } from 'vue';
import { useAuthStore } from '@/stores/auth';

export const useGetInitials = () => {
    const auth = useAuthStore();

    const userInitials = computed(() => {
        const name = auth.user?.name || '';
        return name
            .split(' ')
            .map(n => n[0])
            .join('')
            .toUpperCase()
            .slice(0, 2);
    });

    return { userInitials };
};
