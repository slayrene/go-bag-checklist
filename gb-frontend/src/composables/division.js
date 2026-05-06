import { ref } from 'vue'
import api from '@/axios/api'
import { useUser } from './user'

export function useDivisions() {
  const divisions = ref([])
  const error = ref(null)
  const divisionReps = ref([])
  const loading = ref(false)
  const currentPage = ref(1)
  const totalRecords = ref(0)
  const rows = ref(10)
  const { users, fetchUsers } = useUser()

  const fetchDivisions = async (page = 1, search = '', entries = 10) => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/divisions', {
        params: { page, search, entries }
      })

      if (response.data.success) {
        const paginationData = response.data.divisions
        divisions.value = paginationData.data || []
        totalRecords.value = paginationData.total || 0
        currentPage.value = paginationData.current_page || 1
        rows.value = paginationData.per_page || 10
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
    currentPage,
    totalRecords,
    rows,
    fetchDivisions,
    fetchDivisionReps,
    divisionReps
  }
}
