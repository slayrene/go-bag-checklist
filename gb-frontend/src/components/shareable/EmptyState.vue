<script setup>
    defineProps({
        title: {
            type: String,
            default: 'No checklists found'
        },
        description: {
            type: String,
            default: 'Submitted gobags will appear here'
        }
    });
</script>

<template>
    <div class="flex h-full min-h-[calc(100vh-10rem)] flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-8 py-12 text-center">
        <slot name="illustration">
            <svg viewBox="0 0 200 160" class="mb-6 w-82" xmlns="http://www.w3.org/2000/svg">
                <!-- Soft blob -->
                <ellipse cx="100" cy="80" rx="80" ry="60" fill="#EEF2FF" opacity="0.7"/>

                <!-- Clipboard -->
                <rect x="55" y="25" width="90" height="110" rx="10" fill="#E2E8F0"/>
                <rect x="62" y="35" width="76" height="93" rx="6" fill="white"/>
                <rect x="72" y="17" width="56" height="18" rx="7" fill="#CBD5E1"/>
                <rect x="83" y="13" width="34" height="12" rx="6" fill="#94A3B8"/>

                <!-- Lines -->
                <rect x="71" y="52" width="58" height="5" rx="2.5" fill="#E2E8F0"/>
                <rect x="71" y="64" width="44" height="5" rx="2.5" fill="#E2E8F0"/>
                <rect x="71" y="76" width="52" height="5" rx="2.5" fill="#E2E8F0"/>
                <rect x="71" y="88" width="36" height="5" rx="2.5" fill="#E2E8F0"/>

                <!-- Magnifier -->
                <circle cx="130" cy="112" r="20" fill="white" stroke="#CBD5E1" stroke-width="1.5"/>
                <circle cx="130" cy="112" r="12" fill="none" stroke="#94A3B8" stroke-width="5"/>
                <line x1="139" y1="121" x2="148" y2="130" stroke="#94A3B8" stroke-width="5" stroke-linecap="round"/>

                <!-- Dots -->
                <circle cx="45" cy="55" r="4" fill="#A5B4FC" opacity="0.7"/>
                <circle cx="162" cy="45" r="3" fill="#C4B5FD" opacity="0.6"/>
                <circle cx="50" cy="115" r="3" fill="#93C5FD" opacity="0.6"/>
            </svg>
        </slot>

        <slot>
            <p v-if="title" class="text-base font-semibold text-slate-700">{{ title }}</p>
            <p v-if="description" class="mt-1 text-sm text-slate-400">{{ description }}</p>
        </slot>
    </div>
</template>