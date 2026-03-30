<script setup>
  import { useThemeStore } from '@/stores/theme'
  import Button from 'primevue/button'

  const theme = useThemeStore()

  const toggleTheme = () => {
    theme.toggleTheme()
  }
</script>

<template>
  <Button @click="toggleTheme" :icon="theme.isDark ? 'pi pi-sun' : 'pi pi-moon'"
    rounded text severity="secondary"
    :title="`Switch to ${theme.isDark ? 'light' : 'dark'} mode`"
    class="p-button-sm" />
</template>
