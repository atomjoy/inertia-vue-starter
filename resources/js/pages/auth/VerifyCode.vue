<script setup>
import { ref, onUnmounted } from 'vue'
import { useForm } from '@inertiajs/vue3'

const form = useForm({
	code: '',
})

const resendForm = useForm({})
const cooldown = ref(0)
let timer = null

const startCooldown = (seconds = 60) => {
	cooldown.value = seconds
	clearInterval(timer)
	timer = setInterval(() => {
		if (cooldown.value > 0) {
			cooldown.value--
		} else {
			clearInterval(timer)
		}
	}, 1000)
}

const submit = () => {
	form.post('/verify-code', {
		onFinish: () => form.reset('code'),
	})
}

const resend = () => {
	resendForm.post('/verify-code/resend', {
		preserveScroll: true,
		onSuccess: () => startCooldown(60),
		onError: (errors) => {
			if (errors.code) {
				form.setError('code', errors.code)
			}
		},
	})
}

onUnmounted(() => clearInterval(timer))
</script>

<template>
	<div class="auth-wrapper">
		<div class="auth-card">
			<h1 class="auth-title">Verify your login</h1>

			<div class="space-y-3">
				<form @submit.prevent="submit" class="space-y-4">
					<div>
						<label for="code" class="label">6-digit code</label>
						<input
							id="code"
							v-model="form.code"
							type="text"
							inputmode="numeric"
							maxlength="6"
							placeholder="000000"
							class="input text-center text-lg tracking-widest"
							:class="{ 'input-error': form.errors.code }"
							required
						/>
						<p v-if="form.errors.code" class="error-text">{{ form.errors.code }}</p>
					</div>

					<button
						type="submit"
						class="btn btn-primary w-full"
						:disabled="form.processing"
					>
						Verify
					</button>
				</form>

				<button
					type="button"
					class="btn btn-secondary w-full"
					:disabled="resendForm.processing || cooldown > 0"
					@click="resend"
				>
					{{ cooldown > 0 ? `Resend code (${cooldown}s)` : 'Resend code' }}
				</button>
			</div>
		</div>
	</div>
</template>
