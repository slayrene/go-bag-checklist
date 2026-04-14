import { ref } from 'vue'
import api from '@/axios/api'

export function useCategories() {
  const categories = ref([])
  const error = ref(null)
  const loading = ref(false)

  const fetchCategories = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/categories')

      if (response.data.success) {
        categories.value = response.data.categories || []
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
    fetchCategories
  }
}
