import { ref } from 'vue'
import api from '@/axios/api'

export function useUser() {
  const user = ref(null)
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
      console.log('Current user loaded:', user.value)
    } catch (err) {
      error.value = err.message || 'Unknown error'
      console.error('Error fetching current user:', err)
    } finally {
      loading.value = false
    }
  }

  return {
    user,
    error,
    loading,
    fetchCurrentUser
  }
}



