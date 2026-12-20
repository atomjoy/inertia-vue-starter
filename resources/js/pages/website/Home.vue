<script setup>
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import PillThemeSwitcher from '@/components/ui/theme/PillThemeSwitcher.vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const flashMessage = computed(() => page.props.flash.message)
</script>

<template>
	<div class="p-6 min-h-screen">
		<h1 class="text-2xl font-semibold my-4">Vue Inertia Works ...</h1>

		<span v-if="user">Zalogowano jako: {{ user.name }}</span>

		<div v-if="flashMessage" class="alert">
			{{ flashMessage }}
		</div>

		<h2 class="text-lg font-semibold my-4">Inertia Props</h2>
		<p>{{ $page.props }}</p>

		<h2 class="text-lg font-semibold my-4">Card title</h2>
		<p class="mt-2">Opis, który w trybie ciemnym zmienia odcień na jaśniejszy szary.</p>

		<h2 class="text-lg font-semibold my-4">Theme</h2>
		<PillThemeSwitcher />

		<h2 class="text-lg font-semibold my-4">Links</h2>
		<nav>
			<a href="/dashboard" class="my-4 mr-4 btn btn-primary">Dashboard</a>
			<a href="/login" class="my-4 mr-4 btn btn-primary">Login</a>
		</nav>
	</div>
</template>
