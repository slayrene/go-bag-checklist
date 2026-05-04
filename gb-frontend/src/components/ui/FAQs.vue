<script setup>
	import { ref } from 'vue'

	const props = defineProps({
		faqs: {
			type: Array,
			default: () => []
		}
	})

	const openFaq = ref(null)

	const toggleFaq = index => {
		openFaq.value = openFaq.value === index ? null : index
	}
</script>

<template>
	<div class="mt-10 divide-y divide-[#dde1e9] rounded-2xl border border-[#dde1e9] bg-white shadow-sm dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900">
		<div v-for="(faq, index) in props.faqs" :key="faq.q" class="group">
			<button type="button" class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left transition hover:bg-[#eef5f7] dark:hover:bg-slate-800 cursor-pointer"
					@click="toggleFaq(index)">
				<div class="flex items-center gap-3">
					<div class="h-2 w-2 rounded-full bg-[#3e7c78]"></div>
					<p class="text-base font-semibold text-[#1E3E62] dark:text-slate-100">{{ faq.q }}</p>
				</div>
				<span
					:class="[
						'text-xl font-semibold text-[#1E3E62] transition-transform duration-200',
						openFaq === index ? 'rotate-45' : ''
					]">
					+
				</span>
			</button>
			<div v-if="openFaq === index"
				class="ml-5 px-5 pb-5 text-sm leading-7 text-[#4a5568] dark:text-slate-300">
				<span>{{ faq.a }}</span>
			</div>
		</div>
	</div>
</template>