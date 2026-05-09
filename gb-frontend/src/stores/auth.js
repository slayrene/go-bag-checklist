import { defineStore } from 'pinia'
import api from '@/axios/api'
import router from '@/router'
import { useValidatePermissionStore } from '@/stores/validatePermission';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem('auth_token') || null,
    user: null
  }),

  getters: {
    isLoggedIn: (state) => !!state.token,
    isAdmin: (state) => {
      const roles = (state.user?.roles || []).map(role => String(role).trim())
      return roles.includes('Super Admin') || roles.includes('Division Rep.')
    },
    isAdminOrChairperson: (state) => {
      const roles = (state.user?.roles || []).map(role => String(role).trim())
      return roles.includes('Super Admin') || roles.includes('Chairperson')
    },
    hasDivision: (state) => !!state.user?.division,
  },

  actions: {
    async fetchUser() {
      try {
        const response = await api.get('/v1/auth/me')
        if (response.data?.success) {
          this.user = response.data.user

          const permissionsStore = useValidatePermissionStore();
          permissionsStore.permissions = response.data.user.permissions;
        }
      } catch (error) {
        console.error('Failed to fetch user:', error)
      }
    },

    redirectToAzure() {
      const baseUrl = import.meta.env.VITE_BASE_URL
      window.location.href = `${baseUrl}v1/auth/azure/redirect`
    },

    restoreSession() {
      this.token = localStorage.getItem('auth_token') || null
    },

    setToken(token) {
      this.token = token
      if (token) {
        localStorage.setItem('auth_token', token)
      } else {
        localStorage.removeItem('auth_token')
      }
    },

    async logout() {
      try {
        await api.post('v1/auth/logout')
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.token = null
        this.user = null
        localStorage.removeItem('auth_token')
        router.push({ 
            name: 'home' 
        })
      }
    }
  }
})