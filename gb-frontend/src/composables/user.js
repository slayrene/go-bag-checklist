import { ref } from 'vue'
import api from '@/axios/api'

export function useUser() {
  const user = ref(null)
  const users = ref([])
  const error = ref(null)
  const loading = ref(false)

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
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching current user:', err)
    } finally {
      loading.value = false
    }
  }

  const fetchUsers = async () => {
    loading.value = true
    error.value = null
    try {
      const response = await api.get('/v1/users')
      if (!response.data.success) {
        console.error('Error fetching users:', response.data.message)
        return
      }
      users.value = response.data.users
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
    fetchCurrentUser,
    fetchUsers
  }
}