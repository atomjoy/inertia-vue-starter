<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
	name: '',
	email: '',
	password: '',
	password_confirmation: '',
})

const submit = () => {
	form.post('/register', {
		onFinish: () => form.reset('password', 'password_confirmation'),
	})
}
</script>

<template>
	<div class="auth-wrapper">
		<div class="auth-card">
			<h1 class="auth-title">Create an account</h1>

			<form @submit.prevent="submit" class="space-y-4">
				<div>
					<label for="name" class="label">Name</label>
					<input
						id="name"
						v-model="form.name"
						type="text"
						placeholder="John Doe"
						class="input"
						:class="{ 'input-error': form.errors.name }"
						required
						autofocus
					/>
					<p v-if="form.errors.name" class="error-text">{{ form.errors.name }}</p>
				</div>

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
					<label for="password" class="label">Password</label>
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

				<div>
					<label for="password_confirmation" class="label">Confirm password</label>
					<input
						id="password_confirmation"
						v-model="form.password_confirmation"
						type="password"
						placeholder="••••••••"
						class="input"
						:class="{ 'input-error': form.errors.password_confirmation }"
						required
					/>
					<p v-if="form.errors.password_confirmation" class="error-text">
						{{ form.errors.password_confirmation }}
					</p>
				</div>

				<button type="submit" class="btn btn-primary w-full" :disabled="form.processing">
					Register
				</button>
			</form>

			<p class="text-center text-sm text-gray-600 dark:text-gray-400">
				Already have an account?
				<Link
					href="/login"
					class="font-medium text-gray-600 hover:text-gray-500 dark:text-gray-400"
				>
					Log in
				</Link>
			</p>
		</div>
	</div>
</template>
