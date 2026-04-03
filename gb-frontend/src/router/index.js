import { createRouter, createWebHistory } from 'vue-router'

import LandingPage from '@/views/LandingPage.vue'
import URLNotFound from '@/views/errors/URLNotFound.vue'
import AppLayout from '@/components/layout/AppLayout.vue'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'home',
            component: LandingPage,
        },
        {
            path: '/app',
            component: AppLayout,
            children: [
                { path: 'dashboard', name: 'Dashboard',   component: () => import('@/views/Admin/Dashboard.vue') },
                { path: 'categories', name: 'Categories', component: () => import('@/views/Admin/Category.vue') },
                { path: 'checklist', name: 'checklist',   component: () => import('@/views/User/Checklist.vue') },
            ]
        },
        {
            path: '/:pathMatch(.*)*',
            name: 'URLNotFound',
            component: URLNotFound
        }
    ],
})

export default router
