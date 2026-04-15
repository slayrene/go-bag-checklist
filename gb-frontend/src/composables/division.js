import { ref } from 'vue'
import api from '@/axios/api'
import { useUser } from './user'

export function useDivisions() {
  const divisions = ref([])
  const error = ref(null)
  const divisionReps= ref([])
  const loading = ref(false)
  const { users, fetchUsers } = useUser()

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

  // Fetch all users with "Division Rep." role
  const fetchDivisionReps = async () => {
    // Fetch users if not already loaded
    if (!users.value || users.value.length === 0) {
      await fetchUsers()
    }
    // Filter users who have the "Division Rep." role
    divisionReps.value = users.value.filter((user) => {
      return user.roles?.includes('Division Rep.')
    })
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
