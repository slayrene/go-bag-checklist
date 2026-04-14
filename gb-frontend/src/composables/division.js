import { ref } from 'vue'
import api from '@/axios/api'

export function useDivisions() {
  const divisions = ref([])
  const error = ref(null)
  const loading = ref(false)

  const fetchDivisions = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/divisions')

      if (response.data.success) {
        divisions.value = response.data.divisions || []
      } else {
        console.error('Error fetching divisions:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching divisions:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    divisions,
    error,
    loading,
    fetchDivisions
  }
}
