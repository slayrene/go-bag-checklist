import { createRouter, createWebHistory } from 'vue-router'

import LandingPage from '@/views/LandingPage.vue'
import URLNotFound from '@/views/errors/URLNotFound.vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import Checklist from '@/views/User/Checklist.vue'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'home',
            component: LandingPage,
        },
        {
            path: '/checklist',
            name: 'checklist',
            component: Checklist,
            requireAuth: true,
        },
        // INTENDED ROUTES FOR ADMIN STUFF
        {
            path: '/admin',
            component: AppLayout,
            children: [
                { 
                    path: 'dashboard', 
                    name: 'dashboard',   
                    component: () => import('@/views/Admin/Dashboard.vue') 
                },
                { 
                    path: 'categories', 
                    name: 'categories', 
                    component: () => import('@/views/Admin/Category.vue') 
                },
                { 
                    path: 'users', 
                    name: 'users', 
                    component: () => import('@/views/Admin/Users.vue') 
                },
                { 
                    path: 'roles', 
                    name: 'roles', 
                    component: () => import('@/views/Admin/Role.vue') 
                },
                { 
                    path: 'permissions', 
                    name: 'permissions', 
                    component: () => import('@/views/Admin/Permissions.vue') 
                },
                { 
                    path: 'items', 
                    name: 'items', 
                    component: () => import('@/views/Admin/Items.vue') 
                },
                { 
                    path: 'divisions', 
                    name: 'divisions', 
                    component: () => import('@/views/Admin/Division.vue') 
                },
                { 
                    path: 'pending-checklist', 
                    name: 'pendingChecklist', 
                    component: () => import('@/views/Admin/Checklist/Pending.vue') 
                },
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
