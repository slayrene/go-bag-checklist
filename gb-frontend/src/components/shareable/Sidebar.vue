<script setup>
    import Avatar from 'primevue/avatar';
    import Button from 'primevue/button';
    import Drawer from 'primevue/drawer';
    import NavItem from './NavItem.vue';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
    import api from '@/axios/api';

    defineProps({
        activeNav: {
            type: String
        }
    })

    const isMobile = ref(false);
    const pendingBadge = ref(0);

    const updateViewport = () => {
        isMobile.value = window.innerWidth < 1024;
    };

    onMounted(async() => {
        await fetchPendingBadge();
        updateViewport();
        window.addEventListener('resize', updateViewport);
    });

    onBeforeUnmount(() => {
        window.removeEventListener('resize', updateViewport);
    });

    const drawerWidth = computed(() => (isMobile.value ? '18rem' : '20rem'));

    const isMasterDataOpen = ref(true);
    const sidebar = useSidebarVisibleStore();

    const fetchPendingBadge = async () => {
        try {
            const response = await api.get('/v1/gobags/pending-count');

            if (response.data?.success) {
                pendingBadge.value = response.data?.count;
            }
        }
        catch (error) {
            console.log(error);
        }
    }

</script>

<template>
    <div class="relative">
        <Drawer
            v-model:visible="sidebar.visible"
            :modal="isMobile"
            position="left"
            :style="{ width: drawerWidth }"
            :pt="{
                root: { class: 'border-r border-(--brand-sidebar-border)' },
                content: { class: 'bg-(--brand-sidebar-bg) p-0' },
            }"
        >
            <template #container="{ closeCallback }">
                <aside class="flex h-full flex-col bg-(--brand-sidebar-bg) text-(--brand-sidebar-text)">
                    <header class="flex items-center justify-between px-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="/logo.png" alt="Go Bag logo" class="h-12 w-auto object-contain" />
                            <div class="leading-tight">
                                <p class="text-lg font-bold tracking-tight text-(--brand-primary)">Go Bag</p>
                                <p class="text-xs font-medium text-(--brand-sidebar-muted)">Monitoring Checklist</p>
                            </div>
                        </div>
                        <Button
                            type="button"
                            icon="pi pi-times"
                            rounded
                            outlined
                            class="h-10! w-10!"
                            aria-label="Close menu"
                            @click="closeCallback"
                        />
                    </header>

                    <div class="flex-1 overflow-y-auto px-4 pb-4">
                        <section class="mb-8">
                            <NavItem :is-active="activeNav === 'dashboard'" :item="{label: 'Dashboard', to: 'dashboard'}"/>
                            <NavItem :is-active="activeNav === 'divisions'" :item="{label: 'Divisions'}"/>
                            <NavItem :is-active="activeNav === 'pendingChecklist'" :item="{label: 'Pending Checklist', badge: pendingBadge, to: 'pending-checklist'}"/>
                            <NavItem :is-active="activeNav === 'validated Ccecklist'" :item="{label: 'Validated Checklist'}"/>
                            <NavItem :is-active="activeNav === 'reports'" :item="{label: 'Reports'}"/>
                        </section>

                        <section>
                            <button
                                type="button"
                                class="mb-3 flex w-full items-center justify-between rounded-lg px-2 py-1 text-left text-sm font-semibold tracking-wide text-(--brand-sidebar-muted) hover:bg-(--brand-sidebar-hover)"
                                :aria-expanded="isMasterDataOpen"
                                @click="isMasterDataOpen = !isMasterDataOpen"
                            >
                                <span>Master Data</span>
                                <i
                                    class="pi pi-chevron-down text-xs transition-transform duration-200"
                                    :class="{ 'rotate-180': isMasterDataOpen }"
                                ></i>
                            </button>

                            <nav v-show="isMasterDataOpen" class="space-y-1">
                                <NavItem :is-active="activeNav === 'users'" :item="{label: 'Users'}"/>
                                <NavItem :is-active="activeNav === 'roles'" :item="{label: 'Roles'}"/>
                                <NavItem :is-active="activeNav === 'permissions'" :item="{label: 'Permissions'}"/>
                                <NavItem :is-active="activeNav === 'categories'" :item="{label: 'Categories', to: 'categories'}"/>
                                <NavItem :is-active="activeNav === 'items'" :item="{label: 'Items'}"/>
                            </nav>
                        </section>
                    </div>

                    <footer class="border-t border-(--brand-sidebar-border) px-5 py-4">
                        <a href="#" class="flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-(--brand-sidebar-hover)">
                            <Avatar image="https://primefaces.org/cdn/primevue/images/avatar/amyelsner.png" shape="circle" />
                            <span class="text-2xl font-semibold text-(--brand-sidebar-text)">Amy Elsner</span>
                        </a>
                    </footer>
                </aside>
            </template>
        </Drawer>

        <Button
            v-if="!sidebar.visible"
            icon="pi pi-bars"
            rounded
            outlined
            :class="[
                'left-4 top-4 z-30',
                isMobile ? 'fixed' : 'absolute',
            ]"
            aria-label="Open menu"
            @click="sidebar.toggleCollapsed()" 
        />
    </div>
</template>