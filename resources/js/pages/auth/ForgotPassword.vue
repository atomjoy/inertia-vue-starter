<script setup>
import { Link, useForm } from '@inertiajs/vue3'

defineProps({
	title: String,
	status: String,
})

const form = useForm({
	email: '',
})

const submit = () => {
	form.post('/forgot-password')
}
</script>

<template>
	<p class="text-sm text-gray-600 dark:text-gray-400">
		Enter your email address and we will send you a password reset link.
	</p>

	<form @submit.prevent="submit" class="space-y-4">
		<div>
			<label for="email" class="label">Email</label>
			<input
				id="email"
				v-model="form.email"
				type="email"
				placeholder="you@example.com"
				class="input"
				:class="{ 'input-error': form.errors.email }"
				required
				autofocus
			/>
			<p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
		</div>

		<button type="submit" class="btn btn-primary w-full" :disabled="form.processing">
			Resend password reset link
		</button>
	</form>

	<p class="text-center text-sm text-gray-600 dark:text-gray-400">
		Remember your password?
		<Link
			href="/login"
			class="font-medium text-gray-600 hover:text-gray-500 dark:text-gray-400"
		>
			Log in
		</Link>
	</p>
</template>
