import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useValidatePermissionStore } from '@/stores/validatePermission'

import URLNotFound from '@/views/errors/URLNotFound.vue'
import UnauthorizedAccess from '@/views/errors/UnauthorizedAccess.vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import GobagHistory from '@/views/User/GobagHistory.vue'
import NoDivisionAssigned from '@/views/User/NoDivisionAssigned.vue'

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
            meta: { requiresAuth: true, requiredDivison: true, userOnly: true }
        },
        {
            path: '/checklist2',
            name: 'checklist2',
            component: () => import('@/views/User/Checklist2.vue'),
            meta: { requiresAuth: true, requiredDivison: true, userOnly: true }
        },
        {
            path: '/gobag-history',
            name: 'gobagHistory',
            component: GobagHistory,
            meta: { requiresAuth: true, userOnly: true }
        },
        {
            path: '/403',
            name: 'UnauthorizedAccess',
            component: UnauthorizedAccess
        },
        {
            path: '/no-division',
            name: 'noDivision',
            component: NoDivisionAssigned,
            meta: { requiresAuth: true, userOnly: true }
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
    const authStore = useAuthStore()
    const permissionStore = useValidatePermissionStore()

    // HANDLE TOKEN IN QUERY STRING (E.G. OAUTH REDIRECTS)
    const rawToken = to.query?.token
    const token = Array.isArray(rawToken) ? rawToken[0] : rawToken

    if (token) {
        authStore.setToken(token)

        const { token: _, provider: __, ...nextQuery } = to.query

        return to.name
            ? { name: to.name, params: to.params, query: nextQuery, hash: to.hash, replace: true }
            : { path: to.path, query: nextQuery, hash: to.hash, replace: true }
    }

    // HYDRATE USER + PERMISSIONS ON REFRESH OR IF MISSING
    if (authStore.isLoggedIn && (!authStore.user || permissionStore.permissions.length === 0)) {
        await authStore.fetchUser()
    }

    // MERGE META FROM ALL MATCHED ROUTE RECORDS (PARENT + CHILD)
    const meta = {
        requiresAuth:       to.matched.some(r => r.meta?.requiresAuth),
        requiredDivision:   to.matched.some(r => r.meta?.requiredDivison),
        userOnly:           to.matched.some(r => r.meta?.userOnly),
        requiredRoles:      to.matched.flatMap(r => r.meta?.requiresRole ?? []),
        requiredPermission: to.matched.map(r => r.meta?.requiresPermission).find(Boolean),
    }

    const { isLoggedIn, isAdmin, hasDivision, user } = authStore
    const isAuthenticated = isLoggedIn && !!user

    // 1. AUTH GUARD
    if (meta.requiresAuth && !isAuthenticated) return { name: 'home' }

    // 2. REDIRECT AUTHENTICATED USERS AWAY FROM THE LANDING PAGE
    if (isAuthenticated && to.name === 'home') {
        return isAdmin ? { name: 'dashboard' } : { name: 'checklist' }
    }

    // 3. REDIRECT ADMINS AWAY FROM USER-ONLY PAGES
    // if (isAuthenticated && isAdmin && meta.userOnly) return { name: 'dashboard' }

    // 4. ROLE GUARD
    if (meta.requiredRoles.length > 0) {
        const hasRole = meta.requiredRoles.some(role => user?.roles?.includes(role))
        if (!hasRole) return { name: 'home' }
    }

    // 5. PERMISSION GUARD
    if (meta.requiredPermission && !permissionStore.can(meta.requiredPermission)) {
        return { name: 'UnauthorizedAccess' }
    }

    // 6. DIVISION GUARD
    if (meta.requiredDivision && meta.requiresAuth && !hasDivision) {
        return { name: 'noDivision' }
    }
})

export default router