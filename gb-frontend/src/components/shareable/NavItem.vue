<script setup>
import { useRoute } from 'vue-router';

    const route = useRoute();
    
    defineProps({
        isActive: {
            type: Boolean,
            default: false
        },
        item: {
            type: Object,
            default: () => ({})
        }
    });

    /**
     * SET ICONS BASE ON PRE-DETERMINED NAV ITEM
     * !! WHEN ADDING AN ITEM IN LANDING PAGE WE MUST 
     *    MODIFY THIS SECTION BY ALSO ADDING A LABEL AND ICON !!
     **/
    const iconByLabel = {
        Dashboard: 'pi-home',
        Divisions: 'pi-sitemap',
        'Pending Checklist': 'pi-clock',
        'Validated Checklist': 'pi-check-circle',
        Reports: 'pi-chart-line',
        Users: 'pi-users',
        Roles: 'pi-id-card',
        Permissions: 'pi-lock',
        Categories: 'pi-tags',
        Items: 'pi-list',
        Settings: 'pi-cog',
        Semester: 'pi-calendar',
        Positions: 'pi-briefcase',
        AuditTrail: 'pi-history'    
    };

    /**
     * THIS FUNCTION IS USE TO GET THE ICON BY LABEL
     * BY ACCEPTING AN ARGUMENT "label" THEN USE IT
     * AS INDEX IN iconByLabel TO GET THE ICON IF NONE IS 
     * PASS THEN GET A CIRCLE 
     * ICON AS DEFAULT.
     **/
    const getIconByLabel = (label) => iconByLabel[label] || 'pi-circle';

</script>

<template>
    <nav class="space-y-1">
        <RouterLink
            :to="item.to || route.path"
            :class="[
                'cursor-pointer group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold tracking-[0.01em] text-(--brand-sidebar-text) transition-all duration-200 hover:bg-(--brand-sidebar-hover)',
                isActive ? 'bg-(--brand-sidebar-hover) shadow-[inset_0_0_0_1px_var(--brand-sidebar-border)]' : ''
            ]"
        >
            <i :class="`pi ${getIconByLabel(item.label)} text-base text-(--brand-sidebar-muted) transition-colors duration-200 group-hover:text-(--brand-sidebar-text)`"></i>
            <span class="flex-1">{{ item.label }}</span>
            <span
                v-if="item.badge"
                class="inline-flex min-w-6 items-center justify-center rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold text-white"
            >
                {{ item.badge }}
            </span>
        </RouterLink>
    </nav>
</template>