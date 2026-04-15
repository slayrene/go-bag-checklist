import { ref } from 'vue'
import api from '@/axios/api'

export function usePositions() {
  const positions = ref([])
  const error = ref(null)
  const loading = ref(false)

  const fetchPositions = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/positions')

      if (response.data.success) {
        positions.value = response.data.positions || []
      } else {
        console.error('Error fetching positions:', response.data.message)
      }
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching positions:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    positions,
    error,
    loading,
    fetchPositions
  }
}
