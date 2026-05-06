import { ref } from 'vue'
import api from '@/axios/api'
import { useValidatePermissionStore } from '@/stores/validatePermission';

export function useUser() {
  const permissionsStore  = useValidatePermissionStore();
  const user = ref(null)
  const users = ref([])
  const error = ref(null)
  const loading = ref(false)
  const currentPage = ref(1)
  const totalRecords = ref(0)
  const rows = ref(10)

  const fetchCurrentUser = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await api.get('/v1/auth/me')

      if (!response.data.success) {
        console.error('Error fetching current user:', response.data.message)
        return
      }
      
      user.value = response.data.user
      permissionsStore.permissions = response.data?.user?.permissions;
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching current user:', err)
    } finally {
      loading.value = false
    }
  }

  const fetchUsers = async (page = 1, search = '', entries = 10) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.get('/v1/users', {
        params: { page, search, entries }
      })
      if (!response.data.success) {
        console.error('Error fetching users:', response.data.message)
        return
      }
      const paginationData = response.data.users
      users.value = paginationData.data || []
      totalRecords.value = paginationData.total || 0
      currentPage.value = paginationData.current_page || 1
      rows.value = paginationData.per_page || 10
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching users:', err)
    }
    finally {
      loading.value = false
    }
  }

  return {
    user,
    users,
    error,
    loading,
    currentPage,
    totalRecords,
    rows,
    fetchCurrentUser,
    fetchUsers
  }
}