import '@primeuix/styles'

import { createApp } from 'vue'
import { createPinia } from 'pinia'

import PrimeVue from 'primevue/config'
import ToastService from 'primevue/toastservice'
import ConfirmationService from 'primevue/confirmationservice';
import Aura from '@primeuix/themes/aura'
import './assets/main.css'
import 'primeicons/primeicons.css';

import App from './App.vue'
import router from './router'
import { useThemeStore } from './stores/theme'

const app = createApp(App)

app.use(createPinia())

// Initialize theme
const themeStore = useThemeStore()
themeStore.initializeTheme()

app.use(router)
app.use(PrimeVue, {
	theme: {
		preset: Aura,
		options: {
			prefix: 'p',
			darkModeSelector: '.dark'
		}
	}
})
app.use(ToastService)
app.use(ConfirmationService);

app.mount('#app')
