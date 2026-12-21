<script setup>
import { CircleX } from '@lucide/vue'
import SidebarNav from '@/components/sidebar/SidebarNav.vue'
import SidebarUser from '@/components/sidebar/SidebarUser.vue'
import SidebarLogo from '@/components/sidebar/SidebarLogo.vue'

defineProps({
	isDesktopOpen: { type: Boolean, required: true },
	isMobileOpen: { type: Boolean, required: true },
})

const emit = defineEmits(['closeMobile'])
</script>

<template>
	<div
		v-if="isMobileOpen"
		@click="emit('closeMobile')"
		class="fixed inset-0 z-40 bg-black/50 lg:hidden"
	/>

	<aside
		:class="[
			'left-sidebar fixed inset-y-0 left-0 z-50 flex flex-col border-r border-sidebar-border bg-sidebar-background text-sidebar-foreground transition-all duration-200',
			'w-64',
			isMobileOpen ? 'translate-x-0' : '-translate-x-full',
			'lg:sticky lg:top-0 lg:h-screen lg:translate-x-0',
			isDesktopOpen ? 'lg:w-64' : 'lg:w-16',
		]"
	>
		<div class="flex h-16 items-center justify-between px-4 border-b border-sidebar-border">
			<span class="font-bold truncate">
				<SidebarLogo />
			</span>

			<button
				@click="emit('closeMobile')"
				class="lg:hidden p-1.5 rounded text-gray-600"
				aria-label="Close menu"
			>
				<CircleX class="h-5" :stroke-width="1.5" />
			</button>
		</div>

		<SidebarNav />
		<SidebarUser />
	</aside>
</template>
