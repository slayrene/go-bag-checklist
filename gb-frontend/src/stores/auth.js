import { defineStore } from 'pinia'
import api from '@/axios/api'
import router from '@/router'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem('auth_token') || null
  }),

  getters: {
    isLoggedIn: (state) => !!state.token
  },

  actions: {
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
            localStorage.removeItem('auth_token')
            router.push({ 
                name: 'home' 
            })
      }
    }
  }
})