import { defineStore } from 'pinia'

export const useThemeStore = defineStore('theme', {
  state: () => ({
    isDark: false
  }),

  getters: {
    themeMode: (state)    => state.isDark ? 'dark' : 'light',
    isDarkMode: (state)   => state.isDark,
    isLightMode: (state)  => !state.isDark
  },

  actions: {
    initializeTheme() {
      const stored = localStorage.getItem('theme-preference')
      this.isDark = stored === 'dark'
      this.applyTheme()
    },

    applyTheme() {
      const html = document.documentElement
      if (this.isDark) {
        html.classList.add('dark')
      } else {
        html.classList.remove('dark')
      }
      localStorage.setItem('theme-preference', this.isDark ? 'dark' : 'light')
    },

    toggleTheme() {
      this.isDark = !this.isDark
      this.applyTheme()
    },

    setTheme(theme) {
      this.isDark = theme === 'dark'
      this.applyTheme()
    }
  }
})
