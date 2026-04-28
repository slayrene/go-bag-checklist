<script setup>
const props = defineProps({
	miniTitle: {
		type: String,
		required: true
	},
	title: {
		type: String,
		required: true
	},
	description: {
		type: String,
		required: true
	},
	theme: {
		type: String,
		default: 'dark'
	}
})

const themeMap = {
	dark: {
		miniTitle: 'text-[#1E3E62]',
		line: 'bg-[#1E3E62]',
		title: 'text-[#1E3E62] dark:text-slate-100',
		desc: 'text-[#4a5568] dark:text-slate-300'
	},
	light: {
		miniTitle: 'text-[#78B9B5]',
		line: 'bg-[#78B9B5]',
		title: 'text-white',
		desc: 'text-white/75'
	},
	teal: {
		miniTitle: 'text-[#3265a0]',
		line: 'bg-[#295383]',
		title: 'text-[#1E3E62] dark:text-slate-100',
		desc: 'text-[#4a5568] dark:text-slate-300'
	}
}

const theme = themeMap[props.theme] || themeMap.teal
</script>

<template>
	<div class="space-y-3 transition-all duration-500 translate-y-4 opacity-0 reveal">
		<div :class="['inline-flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.18em]', theme.miniTitle]">
			<span :class="['w-5 h-0.5', theme.line]"></span>{{ props.miniTitle }}
		</div>
		<h2 :class="['text-4xl sm:text-5xl font-black tracking-tight', theme.title]" v-html="props.title"></h2>
		<p :class="['text-lg max-w-4xl leading-relaxed', theme.desc]">{{ props.description }}</p>
	</div>
</template>