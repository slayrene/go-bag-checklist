import { createRouter, createWebHistory } from 'vue-router'
import { useUser } from '@/composables/user'
import { useValidatePermissionStore } from '@/stores/validatePermission'

import URLNotFound from '@/views/errors/URLNotFound.vue'
import UnauthorizedAccess from '@/views/errors/UnauthorizedAccess.vue'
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
            meta: { requiresAuth: true }
        },
        {
            path: '/checklist2',
            name: 'checklist2',
            component: () => import('@/views/User/Checklist2.vue'),
            meta: { requiresAuth: true }
        },
        {
            path: '/gobag-history',
            name: 'gobagHistory',
            component: GobagHistory,
            meta: { requiresAuth: true }
        },
        {
            path: '/403',
            name: 'UnauthorizedAccess',
            component: UnauthorizedAccess
        },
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
                    meta: { requiresRole: ['Super Admin', 'Division Rep.'] }
                },
                { 
                    path: 'pending-checklist', 
                    name: 'pendingChecklist', 
                    component: () => import('@/views/Admin/Checklist/Pending.vue'), 
                    meta: { 
                        requiresRole: ['Super Admin', 'Division Rep.'],
                        requiresPermission: 'pending checklist'
                    }
                },
                { 
                    path: 'validated-checklist', 
                    name: 'validatedChecklist', 
                    component: () => import('@/views/Admin/Checklist/Validated.vue'),
                    meta: { 
                        requiresRole: ['Super Admin', 'Division Rep.'],
                        requiresPermission: 'validated checklist'
                    }
                },
                { 
                    path: 'categories', 
                    name: 'categories', 
                    component: () => import('@/views/Admin/Category.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'semester', 
                    name: 'semester', 
                    component: () => import('@/views/Admin/Semester.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'positions', 
                    name: 'positions', 
                    component: () => import('@/views/Admin/Positions.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'users', 
                    name: 'users', 
                    component: () => import('@/views/Admin/Users.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'roles', 
                    name: 'roles', 
                    component: () => import('@/views/Admin/Role.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'permissions', 
                    name: 'permissions', 
                    component: () => import('@/views/Admin/Permissions.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'items', 
                    name: 'items', 
                    component: () => import('@/views/Admin/Items.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'divisions', 
                    name: 'divisions', 
                    component: () => import('@/views/Admin/Division.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'divisions', 
                    name: 'divisions', 
                    component: () => import('@/views/Admin/Division.vue'),
                    meta: { requiresPermission: 'master data' }
                },
                { 
                    path: 'audit-trail', 
                    name: 'auditTrail', 
                    component: () => import('@/views/Admin/AuditTrail.vue'),
                }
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
    const permissionStore = useValidatePermissionStore()

    // Fetch user if not loaded or permissions store is empty (handles page refresh)
    if (!user.value || permissionStore.permissions.length === 0) {
        await fetchCurrentUser()
    }

    // Walk ALL matched route records (parent + child) to merge meta
    const requiresAuth       = to.matched.some(r => r.meta?.requiresAuth)
    const requiredRoles      = to.matched.flatMap(r => r.meta?.requiresRole ?? [])
    const requiredPermission = to.matched.map(r => r.meta?.requiresPermission).find(Boolean)

    // 1. Check authentication
    if (requiresAuth && !user.value) {
        return { name: 'home' }
    }

    // 2. Check role
    if (requiredRoles.length > 0) {
        if (!user.value || !requiredRoles.some(role => user.value.roles?.includes(role))) {
            return { name: 'home' }
        }
    }

    // 3. Check permission
    if (requiredPermission && !permissionStore.can(requiredPermission)) {
        return { name: 'UnauthorizedAccess' }
    }
})

export default router