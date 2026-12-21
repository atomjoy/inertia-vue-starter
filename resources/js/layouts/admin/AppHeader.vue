<script setup>
import { PanelLeftClose } from '@lucide/vue'
import SidebarNotifications from '@/components/sidebar/SidebarNotifications.vue'

defineProps({
	title: {
		type: String,
		default: '',
	},
})

const emit = defineEmits(['toggleSidebar'])
</script>

<template>
	<header
		class="h-16 flex items-center px-4 border-b border-sidebar-border bg-sidebar-background text-sidebar-foreground"
	>
		<button @click="emit('toggleSidebar')" class="p-2 rounded" aria-label="Change menu">
			<PanelLeftClose class="h-5" :stroke-width="1.5" />
		</button>

		<span class="ml-2 font-medium">
			<slot name="breadcrumbs">{{ title }}</slot>
		</span>

		<div class="ml-auto flex items-center gap-2">
			<slot name="notifications">
				<SidebarNotifications />
			</slot>
		</div>
	</header>
</template>
