<script setup>
    const props = defineProps({
        variant: {
            type: String,
            default: "emerald",
        },
        size: {
            type: String,
            default: "sm",
        },
        shape: {
            type: String,
            default: "rounded",
        }
    });

    const sizes = {
        sm: "text-[10px] px-2 py-0.5",
        md: "text-xs px-2.5 py-1",
    };

    const variants = {
        emerald:
            "bg-emerald-100 text-emerald-700 border-emerald-300 dark:bg-emerald-900/30 dark:text-emerald-400 dark:border-emerald-700",
        yellow:
            "bg-yellow-100 text-yellow-700 border-yellow-300 dark:bg-yellow-900/30 dark:text-yellow-400 dark:border-yellow-700",
        rose:
            "bg-rose-100 text-rose-700 border-rose-300 dark:bg-rose-900/30 dark:text-rose-400 dark:border-rose-700",
        blue:
            "bg-blue-100 text-blue-700 border-blue-300 dark:bg-blue-900/30 dark:text-blue-400 dark:border-blue-700",
        violet:
            "bg-violet-100 text-violet-700 border-violet-300 dark:bg-violet-900/30 dark:text-violet-400 dark:border-violet-700",
        gray:
            "bg-gray-100 text-gray-700 border-gray-300 dark:bg-gray-800/50 dark:text-gray-300 dark:border-gray-600",
        sky:
            "bg-sky-100 text-sky-700 border-sky-300 dark:bg-sky-900/30 dark:text-sky-400 dark:border-sky-700",
        indigo:
            "bg-indigo-100 text-indigo-700 border-indigo-300 dark:bg-indigo-900/30 dark:text-indigo-400 dark:border-indigo-700",
        cyan:
            "bg-cyan-100 text-cyan-700 border-cyan-300 dark:bg-cyan-900/30 dark:text-cyan-400 dark:border-cyan-700",
        red:
            "bg-red-100 text-red-700 border-red-300 dark:bg-red-900/30 dark:text-red-400 dark:border-red-700",
    };

    const shapes = {
        rounded: "rounded-full",
        box: "rounded-none",
        minimal: "rounded-md",
    };

    const base = "inline-flex items-center rounded-full font-medium border";
</script>

<template>
    <span
        :class="[
            base,
            sizes[props.size] || sizes.sm,
            variants[props.variant] || variants.emerald,
            shapes[props.shape] || shapes.rounded,
        ]">
        <slot />
    </span>
</template>