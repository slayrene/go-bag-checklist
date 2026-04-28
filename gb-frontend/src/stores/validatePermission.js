import { defineStore } from 'pinia'

export const useValidatePermissionStore = defineStore('validatePermission', {
    state: () => ({
        permissions: [],
    }),

    actions: {
        can(perform) {
            return this.permissions.includes(perform) ?? false;
        }
    }
})