<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import SidebarLayout from './admin/SidebarLayout.vue'

defineProps({
	title: {
		type: String,
		default: 'Dashboard',
	},
})
</script>

<template>
	<Head :title="title" />

	<SidebarLayout>
		<slot />
	</SidebarLayout>
</template>
