<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { Head } from '@inertiajs/vue3'
import { useSidebar } from '@/composables/useSidebar'
import AppSidebar from '@/layouts/admin/AppSidebar.vue'
import AppHeader from '@/layouts/admin/AppHeader.vue'

const props = defineProps({
	title: {
		type: [String, null],
		default: null,
	},
})

const page = usePage()

const pageTitle = computed(() => {
	return props.title ?? page.props.seo?.title ?? 'Dashboard'
})

const { isDesktopOpen, isMobileOpen, toggleSidebar, closeMobileSidebar } = useSidebar()
</script>

<template>
	<Head :title="pageTitle" />

	<div class="min-h-screen flex">
		<AppSidebar
			:is-desktop-open="isDesktopOpen"
			:is-mobile-open="isMobileOpen"
			@close-mobile="closeMobileSidebar"
		/>

		<div class="panel-content flex-1 flex flex-col min-w-0">
			<AppHeader :title="pageTitle" @toggle-sidebar="toggleSidebar">
				<template v-if="$slots.breadcrumbs" #breadcrumbs>
					<slot name="breadcrumbs" />
				</template>

				<template v-if="$slots.notifications" #notifications>
					<slot name="notifications" />
				</template>
			</AppHeader>

			<main class="flex-1 p-6">
				<slot />
			</main>
		</div>
	</div>
</template>
