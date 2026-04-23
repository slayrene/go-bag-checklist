import { createRouter, createWebHistory } from 'vue-router'
import { useUser } from '@/composables/user'

import URLNotFound from '@/views/errors/URLNotFound.vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import GobagHistory from '@/views/User/GobagHistory.vue'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'home',
            component: () => import('@/views/LandingPage.vue') 
        },
        {
            path: '/checklist',
            name: 'checklist',
            component: () => import('@/views/User/Checklist.vue'),
            meta: {
                requiresAuth: true
            }
        },
        {
            path: '/checklist2',
            name: 'checklist2',
            component: () => import('@/views/User/Checklist2.vue'),
            meta: {
                requiresAuth: true
            }
        },
        {
            path: '/gobag-history',
            name: 'gobagHistory',
            component: GobagHistory,
            meta: {
                requiresAuth: true
            }
        },
        // INTENDED ROUTES FOR ADMIN STUFF
        {
            path: '/admin',
            component: AppLayout,
            meta: { 
                requiresAuth: true,
                requiresRole: ['Super Admin', 'Division Rep.']
            },
            children: [
                { 
                    path: 'dashboard', 
                    name: 'dashboard',   
                    component: () => import('@/views/Admin/Dashboard.vue'),
                    meta: { 
                        requiresRole: ['Super Admin', 'Division Rep.']   
                    }
                },
                { 
                    path: 'pending-checklist', 
                    name: 'pendingChecklist', 
                    component: () => import('@/views/Admin/Checklist/Pending.vue'), 
                    meta: { 
                        requiresRole: ['Super Admin', 'Division Rep.']   
                    }
                },
                { 
                    path: 'validated-checklist', 
                    name: 'validatedChecklist', 
                    component: () => import('@/views/Admin/Checklist/Validated.vue'),
                    meta: { 
                        requiresRole: ['Super Admin', 'Division Rep.']   
                    }
                },
                { 
                    path: 'categories', 
                    name: 'categories', 
                    component: () => import('@/views/Admin/Category.vue') 
                },
                { 
                    path: 'semester', 
                    name: 'semester', 
                    component: () => import('@/views/Admin/Semester.vue') 
                },
                { 
                    path: 'positions', 
                    name: 'positions', 
                    component: () => import('@/views/Admin/Positions.vue') 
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
            ]
        },
        {
            path: '/:pathMatch(.*)*',
            name: 'URLNotFound',
            component: URLNotFound
        }
    ],
})

router.beforeEach(async (to, from) => {
    const { user, fetchCurrentUser } = useUser()
    const requiresAuth = to.meta?.requiresAuth
    const requiredRole = to.meta?.requiresRole
    
    // Fetch user if not already loaded
    if (!user.value) {
        await fetchCurrentUser()
    }
   
    // Check if route requires authentication
    if (requiresAuth && !user.value) {
        return {
            name: 'home'
        }
    }
   
    // Check if user has the required role
    if (requiredRole && Array.isArray(requiredRole)) {
        if (!user.value || !requiredRole.some(role => user.value.roles?.includes(role))) {
            return { name: 'home' }
        }
    }
})

export default router
