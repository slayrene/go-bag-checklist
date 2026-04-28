import { ref } from 'vue'
import api from '@/axios/api'

export function useItems() {
  const items = ref([])
  const error = ref(null)
  const loading = ref(false)
  const currentPage = ref(1)
  const totalRecords = ref(0)
  const rows = ref(10)

  const fetchItems = async (page = 1, perPage = 10) => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/items', {
        params: {
          page,
          per_page: perPage
        }
      })

      if (response.data.success) {
        const paginationData = response.data.items
        items.value = paginationData.data || []
        totalRecords.value = paginationData.total || 0
        currentPage.value = paginationData.current_page || 1
        rows.value = paginationData.per_page || 10
      } else {
        console.error('Error fetching items:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching items:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    items,
    error,
    loading,
    currentPage,
    totalRecords,
    rows,
    fetchItems
  }
}
