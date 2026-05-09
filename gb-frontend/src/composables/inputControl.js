import { ref } from 'vue'

export function useInputControl(endpoint) {
    const currentPage = ref(1);
    const currentSearch  = ref('');
    const currentEntries = ref(10);

    const handlePageChange = (event) => {
        currentPage.value = event.page + 1;

        endpoint(currentPage.value, currentSearch.value, currentEntries.value);
    };

    const handleFilterChange = ({ search = '', entries = 10}) => {
        currentSearch.value = search;
        currentEntries.value = entries;

        endpoint(1, currentSearch.value, currentEntries.value);
    };

    return {
        handlePageChange,
        handleFilterChange
    }
}
