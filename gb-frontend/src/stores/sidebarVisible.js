import { defineStore } from "pinia";

export const useSidebarVisibleStore = defineStore('sidebarVisible', {
    state: () => ({
        visible: true
    }),

    actions: {
        toggleCollapsed() {
            this.visible = !this.visible;
        }
    }
});