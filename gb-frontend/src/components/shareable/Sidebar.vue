<script setup>
    import Avatar from 'primevue/avatar';
    import Button from 'primevue/button';
    import Can from './Can.vue';
    import Drawer from 'primevue/drawer';
    import NavItem from './NavItem.vue';
    import ThemeToggle from './ThemeToggle.vue';
    import { useThemeStore } from '@/stores/theme';
    import { useModalStore } from '@/stores/modal';
    import { useSidebarVisibleStore } from '@/stores/sidebarVisible';
    import { useAuthStore } from '@/stores/auth';
    import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
    import { useGetInitials } from '@/composables/useGetInitials';
    import api from '@/axios/api';
    const theme = useThemeStore();
    const auth = useAuthStore();

    defineProps({
        activeNav: {
            type: String
        }
    })

    onMounted(async() => {
        await fetchPendingBadge();
        await auth.fetchUser();
        updateViewport();
        window.addEventListener('resize', updateViewport);
    });

    const modal = useModalStore();
    const isMobile = ref(false);
    const pendingBadge = ref(0);
    const isSettingsOpen = ref(false);

    watch(() => modal.refetch, () => {
        fetchPendingBadge();
    });

    const updateViewport = () => {
        isMobile.value = window.innerWidth < 1024;
    };

    onBeforeUnmount(() => {
        window.removeEventListener('resize', updateViewport);
    });

    const drawerWidth = computed(() => (isMobile.value ? '18rem' : '20rem'));

    const isMasterDataOpen = ref(true);
    const sidebar = useSidebarVisibleStore();
    const { userInitials } = useGetInitials();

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
            :dismissable="isMobile"
            :closeOnEscape="isMobile"
            position="left"
            :style="{ width: drawerWidth }"
            :pt="{
                root: { class: 'border-r border-(--brand-sidebar-border)' },
                content: { class: 'bg-(--brand-sidebar-bg) p-0' },
            }"
        >
            <template #container="{ closeCallback }">
                <aside class="flex h-full flex-col bg-(--brand-sidebar-bg) text-(--brand-sidebar-text)">
                    <header class="flex items-center justify-between border-b border-(--brand-sidebar-border) px-5 py-4">
                        <div class="flex items-center gap-3">
                            <img src="/logo.png" alt="Go Bag logo" class="h-11 w-auto object-contain" />
                            <div class="leading-tight">
                                <p class="text-base font-extrabold tracking-wide text-(--brand-sidebar-text)">Go Bag</p>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-(--brand-sidebar-muted)">Monitoring Checklist</p>
                            </div>
                        </div>
                        <button type="button" aria-label="Close menu" @click="closeCallback"
                            class="h-10 w-10 flex items-center justify-center text-white/50 cursor-pointer">
                            <i class="pi pi-times"></i>
                        </button>
                    </header>

                    <div class="flex-1 overflow-y-auto px-4 py-4">
                        <section class="mb-7 space-y-1">
                            <NavItem :is-active="activeNav === 'dashboard'"            :item="{label: 'Dashboard',          to: 'dashboard'}"/>
                            <Can perform="pending checklist">
                                <NavItem :is-active="activeNav === 'pendingChecklist'" :item="{label: 'Pending Checklist',  to: 'pending-checklist', badge: pendingBadge, }"/>
                            </Can>
                            <Can perform="validated checklist">
                                <NavItem :is-active="activeNav === 'validated Checklist'" :item="{label: 'Validated Checklist', to: 'validated-checklist'   }"/>
                            </Can>
                            <Can perform="reports">
                                <NavItem :is-active="activeNav === 'reports'" :item="{label: 'Reports'}"/>
                            </Can>
                        </section>

                        <Can perform="master data">
                            <section>
                                <button type="button"
                                        class="flex w-full items-center justify-between cursor-pointer rounded-xl px-3 py-2 text-left text-xs font-bold uppercase tracking-[0.16em] text-(--brand-sidebar-muted) transition hover:bg-(--brand-sidebar-hover)"
                                        :aria-expanded="isMasterDataOpen"
                                        @click="isMasterDataOpen = !isMasterDataOpen">
                                    <span>Master Data</span>
                                    <i
                                        class="pi pi-chevron-down text-xs transition-transform duration-200"
                                        :class="{ 'rotate-180': isMasterDataOpen }"
                                    ></i>
                                </button>

                                <nav v-show="isMasterDataOpen" class="space-y-1 pb-2">
                                    <NavItem :is-active="activeNav === 'users'"         :item="{label: 'Users',         to: 'users'}"/>
                                    <NavItem :is-active="activeNav === 'divisions'"     :item="{label: 'Divisions',     to: 'divisions'}"/>
                                    <NavItem :is-active="activeNav === 'items'"         :item="{label: 'Items',         to: 'items'}"/>
                                    <NavItem :is-active="activeNav === 'roles'"         :item="{label: 'Roles',         to: 'roles'}"/>
                                    <NavItem :is-active="activeNav === 'permissions'"   :item="{label: 'Permissions',   to: 'permissions'}"/>
                                    <NavItem :is-active="activeNav === 'categories'"    :item="{label: 'Categories',    to: 'categories'}"/>
                                    <NavItem :is-active="activeNav === 'semester'"      :item="{label: 'Semester',      to: 'semester'}"/>
                                    <NavItem :is-active="activeNav === 'positions'"     :item="{label: 'Positions',     to: 'positions'}"/>
                                </nav>
                            </section>
                        </Can>

                        <section>
                            <button type="button" class="flex w-full items-center justify-between cursor-pointer rounded-xl px-3 py-2 text-left text-xs font-bold uppercase tracking-[0.16em] text-(--brand-sidebar-muted) transition hover:bg-(--brand-sidebar-hover)"
                                    :aria-expanded="isSettingsOpen"
                                    @click="isSettingsOpen = !isSettingsOpen">
                                <span>Settings</span>
                                <i
                                    class="pi pi-chevron-down text-xs transition-transform duration-200"
                                    :class="{ 'rotate-180': isSettingsOpen }"
                                ></i>
                            </button>

                            <nav v-show="isSettingsOpen" class="space-y-1 pb-2 ml-5">
                                <button type="button" class="flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-1 text-left hover:bg-(--brand-sidebar-hover)"
                                    @click="theme.toggleTheme">
                                    <span class="text-sm font-medium text-(--brand-sidebar-text)">
                                        {{ theme.isDark ? 'Light Mode' : 'Dark Mode' }}
                                    </span>
                                    <div @click.stop>
                                        <ThemeToggle />
                                    </div>
                                </button>
                                <NavItem :is-active="activeNav === 'audit-trail'"     :item="{label: 'AuditTrail',     to: 'audit-trail'}"/>
                            </nav>
                        </section>
                    </div>

                    <footer class="border-t border-(--brand-sidebar-border) px-5 py-4">
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-(--brand-sidebar-border) bg-(--brand-sidebar-hover) px-3 py-2.5 transition hover:brightness-110">
                            <a href="#" class="flex items-center gap-3 flex-1">
                                <Avatar :label="userInitials" shape="circle" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-(--brand-sidebar-text) truncate">{{ auth.user?.name || 'User' }}</p>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-(--brand-sidebar-muted) truncate">{{ displayRole }}</p>
                                </div>
                            </a>
                            <button type="button"  aria-label="Logout"
                                class="h-8 w-8 flex items-center justify-center text-white hover:text-red-500 cursor-pointer transition"
                                @click="auth.logout()">
                                <i class="pi pi-sign-out text-base"></i>
                            </button>
                        </div>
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