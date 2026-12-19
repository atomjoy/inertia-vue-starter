<script setup>
import { Head } from '@inertiajs/vue3'

defineProps({
	title: {
		type: String,
		required: true,
	},
	description: {
		type: String,
		default: '',
	},
	status: {
		type: String,
		default: '',
	},
})
</script>

<template>
	<Head :title="title" />

	<div class="auth-wrapper">
		<div class="auth-card">
			<div class="space-y-1.5 text-center">
				<h1 class="auth-title">{{ title }}</h1>
				<p v-if="description" class="text-sm text-gray-600 dark:text-gray-400">
					{{ description }}
				</p>
			</div>

			<div
				v-if="status"
				class="rounded-lg bg-green-50 p-3 text-sm font-medium text-green-700 dark:bg-green-950/50 dark:text-green-400"
			>
				{{ status }}
			</div>

			<slot />
		</div>
	</div>
</template>
