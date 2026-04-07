import { ref } from 'vue'
import api from '@/axios/api'

export function useSemester() {
  const semesters = ref([])
  const error = ref(null)
  const loading = ref(false)

  const fetchSemesters = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/semesters')

      if (response.data.success) {
        semesters.value = response.data.semesters || []
        console.log('Semesters loaded:', semesters.value)

      } else {
        console.error('Error fetching semesters:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching semesters:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    semesters,
    error,
    loading,
    fetchSemesters
  }
}
