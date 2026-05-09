import { ref } from 'vue'
import api from '@/axios/api'

export function useRolesPermission() {
    const roles = ref([])
    const permissions = ref([])
    const error = ref(null)
    const loading = ref(false)
    const currentPage = ref(1)
    const totalRecords = ref(0)
    const rows = ref(10)

    const fetchRoles = async (page = 1, search = '', entries = 10) => {
        loading.value = true
        error.value = null

        try {
            const response = await api.get('/v1/roles', {
                params: { page, search, entries }
            })

            if (response.data.success) {
                const paginationData = response.data.roles
                roles.value = paginationData.data || []
                totalRecords.value = paginationData.total || 0
                currentPage.value = paginationData.current_page || 1
                rows.value = paginationData.per_page || 10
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

    const fetchPermissions = async (page = 1, search = '', entries = 10) => {
        loading.value = true
        error.value = null

        try {
            const response = await api.get('/v1/permissions', {
                params: {page, search, entries}
            });
            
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
        currentPage,
        totalRecords,
        rows,
        fetchRoles,
        fetchPermissions
    }
}