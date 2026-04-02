<script setup>
    import Avatar from 'primevue/avatar';
    import Button from 'primevue/button';
    import Drawer from 'primevue/drawer';
    import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

    const visible = defineModel('visible', {
        type: Boolean,
        default: true,
    });

    const isMobile = ref(false);

    const updateViewport = () => {
        isMobile.value = window.innerWidth < 1024;
    };

    onMounted(() => {
        updateViewport();
        window.addEventListener('resize', updateViewport);
    });

    onBeforeUnmount(() => {
        window.removeEventListener('resize', updateViewport);
    });

    const drawerWidth = computed(() => (isMobile.value ? '18rem' : '20rem'));

    const iconByLabel = {
        Dashboard: 'pi-home',
        Divisions: 'pi-sitemap',
        'Pending Checklist': 'pi-clock',
        'Validated Checklist': 'pi-check-circle',
        Reports: 'pi-chart-line',
        Role: 'pi-id-card',
        Permissions: 'pi-lock',
        Categories: 'pi-tags',
        Items: 'pi-list',
        Settings: 'pi-cog',
    };

    const getIconByLabel = (label) => iconByLabel[label] || 'pi-circle';

    const favorites = [
        { label: 'Dashboard' },
        { label: 'Divisions' },
        { label: 'Pending Checklist', badge: '3' },
        { label: 'Validated Checklist' },
        { label: 'Reports' },
    ];

    const masterData = [
        { label: 'Role' },
        { label: 'Permissions' },
        { label: 'Categories' },
        { label: 'Items' },
    ];

    const isMasterDataOpen = ref(true);
</script>

<template>
    <div class="relative">
        <Drawer
            v-model:visible="visible"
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
                            <nav class="space-y-1">
                                <a
                                    v-for="item in favorites"
                                    :key="item.label"
                                    href="#"
                                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[1.05rem] font-medium text-(--brand-sidebar-text) transition-all duration-200 hover:translate-x-1 hover:bg-(--brand-sidebar-hover) hover:shadow-sm"
                                >
                                    <i :class="`pi ${getIconByLabel(item.label)} text-base text-(--brand-sidebar-muted) transition-colors duration-200 group-hover:text-(--brand-sidebar-text)`"></i>
                                    <span class="flex-1">{{ item.label }}</span>
                                    <span
                                        v-if="item.badge"
                                        class="inline-flex min-w-6 items-center justify-center rounded-full bg-[#78B9B5] px-2 py-0.5 text-xs font-semibold text-[#1E3E62]"
                                    >
                                        {{ item.badge }}
                                    </span>
                                </a>
                            </nav>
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
                                <a
                                    v-for="item in masterData"
                                    :key="item.label"
                                    href="#"
                                    class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[1.05rem] font-medium text-(--brand-sidebar-text) transition-all duration-200 hover:translate-x-1 hover:bg-(--brand-sidebar-hover) hover:shadow-sm"
                                >
                                    <i :class="`pi ${getIconByLabel(item.label)} text-base text-(--brand-sidebar-muted) transition-colors duration-200 group-hover:text-(--brand-sidebar-text)`"></i>
                                    <span>{{ item.label }}</span>
                                </a>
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
            v-if="!visible"
            icon="pi pi-bars"
            rounded
            outlined
            :class="[
                'left-4 top-4 z-30',
                isMobile ? 'fixed' : 'absolute',
            ]"
            aria-label="Open menu"
            @click="visible = true"
        />
    </div>
</template>