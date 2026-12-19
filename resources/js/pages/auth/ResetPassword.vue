<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
	email: String,
	token: String,
})

const form = useForm({
	token: props.token,
	email: props.email,
	password: '',
	password_confirmation: '',
})

const submit = () => {
	form.post('/reset-password', {
		onFinish: () => form.reset('password', 'password_confirmation'),
	})
}
</script>

<template>
	<div class="auth-wrapper">
		<div class="auth-card">
			<h1 class="auth-title">Reset password</h1>

			<form @submit.prevent="submit" class="space-y-4">
				<div>
					<label for="email" class="label">Email</label>
					<input
						id="email"
						v-model="form.email"
						type="email"
						class="input"
						:class="{ 'input-error': form.errors.email }"
						required
					/>
					<p v-if="form.errors.email" class="error-text">{{ form.errors.email }}</p>
				</div>

				<div>
					<label for="password" class="label">New password</label>
					<input
						id="password"
						v-model="form.password"
						type="password"
						placeholder="••••••••"
						class="input"
						:class="{ 'input-error': form.errors.password }"
						required
						autofocus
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
					Reset password
				</button>
			</form>
		</div>
	</div>
</template>
