<script setup>
import { computed } from 'vue'
import { useAppearance } from '@/composables/useAppearance'

const { appearance, updateAppearance } = useAppearance()

const isDark = computed(() => {
	if (appearance.value === 'dark') return true
	if (appearance.value === 'light') return false
	return (
		typeof window !== 'undefined' && window.matchMedia('(prefers-color-scheme: dark)').matches
	)
})

const toggleTheme = () => {
	updateAppearance(isDark.value ? 'light' : 'dark')
}
</script>

<template>
	<button
		type="button"
		role="switch"
		:aria-checked="isDark"
		aria-label="Toggle theme"
		@click="toggleTheme"
		class="relative inline-flex h-11 w-22 cursor-pointer items-center rounded-full bg-gray-100 p-1.5 outline-none transition-colors duration-300 dark:bg-[#252525]"
	>
		<span
			class="pointer-events-none size-8 rounded-full bg-background shadow-sm transition-transform duration-300 ease-in-out"
			:class="isDark ? 'translate-x-11' : 'translate-x-0'"
		/>

		<span class="pointer-events-none absolute inset-0 flex items-center justify-between px-3">
			<!-- Słońce -->
			<svg
				class="size-4.5 transition-colors duration-300"
				:class="!isDark ? 'fill-rose-500/15 text-rose-500' : 'text-gray-500'"
				viewBox="0 0 24 24"
				fill="none"
				stroke="currentColor"
				stroke-width="2"
			>
				<circle cx="12" cy="12" r="4" />
				<path
					stroke-linecap="round"
					d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"
				/>
			</svg>

			<!-- Księżyc -->
			<svg
				class="size-4.5 transition-colors duration-300"
				:class="isDark ? 'fill-white/15 text-white' : 'text-gray-400'"
				viewBox="0 0 24 24"
				fill="none"
				stroke="currentColor"
				stroke-width="2"
			>
				<path
					stroke-linecap="round"
					stroke-linejoin="round"
					d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"
				/>
			</svg>
		</span>
	</button>
</template>
