import { ref } from 'vue'
import api from '@/axios/api'

export function useRolesPermission() {
    const roles = ref([])
    const permissions = ref([])
    const error = ref(null)
    const loading = ref(false)

    const fetchRoles = async () => {
        loading.value = true
        error.value = null

        try {
            const response = await api.get('/v1/roles')

            if (response.data.success) {
                roles.value = response.data.roles?.data || response.data.roles || []
            } else {
                console.error('Error fetching roles:', response.data.message)
            }
        } catch (err) {
            error.value = err.message || 'Unknown error'
            console.error('Error fetching roles:', err)
        } finally {
            loading.value = false
        }
    }

    const fetchPermissions = async () => {
        loading.value = true
        error.value = null

        try {
            const response = await api.get('/v1/permissions')
            if (response.data.success) {
                permissions.value = response.data.permissions?.data || response.data.permissions || []
            } else {
                console.error('Error fetching permissions:', response.data.message)
            }
        } catch (err) {
            error.value = err.message || 'Unknown error'
            console.error('Error fetching permissions:', err)
        } finally {
            loading.value = false
        }
    }

    return {
        roles,
        permissions,
        error,
        loading,
        fetchRoles,
        fetchPermissions
    }
}