import { ref } from 'vue'

export function useInputControl() {
    const currentSearch  = ref('');
    const currentEntries = ref(10);

    return {
        currentSearch,
        currentEntries
    }
}
