import { defineStore } from 'pinia'

export const useModalStore = defineStore('modal', {
    state: () => ({
        refetch: 0,
        type: null,
        data: {},
    }),

    actions: {
        onOpen (type, data = {}) {
            this.type   = type,
            this.data   = data
        },

        onClose () {
            this.type   = null,
            this.data   = {}
        }
    }
})