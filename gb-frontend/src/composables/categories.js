import { ref } from 'vue'
import api from '@/axios/api'

export function useCategories() {
  const categories = ref([])
  const error = ref(null)
  const loading = ref(false)
  const currentPage = ref(1)
  const totalRecords = ref(0)
  const rows = ref(10)

  const fetchCategories = async (page = 1, search = '', entries = 10) => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/categories', {
        params: { page, search, entries }
      })

      if (response.data.success) {
        const paginationData = response.data.categories
        categories.value = paginationData.data || []
        totalRecords.value = paginationData.total || 0
        currentPage.value = paginationData.current_page || 1
        rows.value = paginationData.per_page || 10
      } else {
        console.error('Error fetching categories:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching categories:', err)
    } finally {
      loading.value = false
    }
  }

  const fetchCategoriesWithItems = async (page = 1, search = '', entries = 10) => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/categories/items', {
        params: { page, search, entries }
      })

      if (response.data.success) {
        const paginationData = response.data.categories
        categories.value = paginationData.data || []
        totalRecords.value = paginationData.total || 0
        currentPage.value = paginationData.current_page || 1
        rows.value = paginationData.per_page || 10
      } else {
        console.error('Error fetching categories:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching categories:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    categories,
    error,
    loading,
    currentPage,
    totalRecords,
    rows,
    fetchCategories,
    fetchCategoriesWithItems
  }
}
