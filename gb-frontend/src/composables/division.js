import { ref } from 'vue'
import api from '@/axios/api'

export function useDivisions() {
  const divisions = ref([])
  const error = ref(null)
  const divisionReps= ref([])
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

  const fetchDivisionReps = async () => {
    try {
      const response = await api.get('/v1/users')
      if (response.data.success) {
        const users = response.data.users || []
        // Filter users who have the "Division Rep." role
        divisionReps.value = users.filter((user) => {
          return user.roles?.includes('Division Rep.')
        })
      } else {
        console.error('Error fetching users:', response.data.message)
        return []
      }
    } catch (err) {
      console.error('Error fetching users:', err)
      return []
    }
  }

  return {
    divisions,
    error,
    loading,
    fetchDivisions,
    fetchDivisionReps,
    divisionReps
  }
}
