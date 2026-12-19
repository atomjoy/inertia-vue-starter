<script setup>
import { Link, useForm } from '@inertiajs/vue3'

defineProps({ status: String })

const form = useForm({
	email: '',
	password: '',
	remember: false,
})

const submit = () => {
	form.post('/login', {
		onFinish: () => form.reset('password'),
	})
}
</script>

<template>
	<div class="auth-wrapper">
		<div class="auth-card">
			<h1 class="auth-title">Sign In</h1>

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
					/>
					<p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
				</div>

				<div>
					<div class="mb-1.5 flex items-center justify-between">
						<label for="password" class="label mb-0!">Password</label>
						<Link
							href="/forgot-password"
							class="text-sm font-medium text-gray-600 hover:text-gray-500 dark:text-gray-400"
						>
							Forgot password?
						</Link>
					</div>
					<input
						id="password"
						v-model="form.password"
						type="password"
						placeholder="••••••••"
						class="input"
						:class="{ 'input-error': form.errors.password }"
						required
					/>
					<p v-if="form.errors.password" class="error-text">{{ form.errors.password }}</p>
				</div>

				<label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
					<input v-model="form.remember" type="checkbox" class="checkbox" />
					Remember me
				</label>

				<button type="submit" class="btn btn-primary w-full" :disabled="form.processing">
					Log in
				</button>
			</form>

			<p class="text-center text-sm text-gray-600 dark:text-gray-400">
				Don't have an account?
				<Link
					href="/register"
					class="font-medium text-gray-600 hover:text-gray-500 dark:text-gray-400"
				>
					Register
				</Link>
			</p>
		</div>
	</div>
</template>
