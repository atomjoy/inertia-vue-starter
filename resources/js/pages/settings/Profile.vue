<script setup>
import { ref, computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import ThemeSwitcher from '@/components/ui/theme/ThemeSwitcher.vue'

const props = defineProps({
	title: String,
	status: String,
})

const page = usePage()
const user = computed(() => page.props.auth.user)
const confirmingDeletion = ref(false)

const profileForm = useForm({
	name: user.value?.name ?? '',
	email: user.value?.email ?? '',
	current_password: '',
})

const passwordForm = useForm({
	current_password: '',
	password: '',
	password_confirmation: '',
})

const deleteForm = useForm({
	password: '',
})

const emailChanged = computed(() => {
	return (
		(profileForm.email ?? '').trim().toLowerCase() !==
		(user.value?.email ?? '').trim().toLowerCase()
	)
})

const updateProfile = () => {
	profileForm.patch('/profile', {
		preserveScroll: true,
		onSuccess: () => {
			profileForm.reset('current_password')
		},
		onError: () => {
			if (profileForm.errors.current_password) {
				profileForm.reset('current_password')
			}
		},
	})
}

const updatePassword = () => {
	passwordForm.put('/profile/password', {
		preserveScroll: true,
		onSuccess: () => passwordForm.reset(),
		onError: () => {
			if (passwordForm.errors.password) {
				passwordForm.reset('password', 'password_confirmation')
			}
			if (passwordForm.errors.current_password) {
				passwordForm.reset('current_password')
			}
		},
	})
}

const deleteAccount = () => {
	deleteForm.delete('/profile', {
		preserveScroll: true,
		onFinish: () => deleteForm.reset(),
	})
}

const cancelDeletion = () => {
	confirmingDeletion.value = false
	deleteForm.reset()
	deleteForm.clearErrors()
}
</script>

<template>
	<div class="mx-auto max-w-2xl space-y-6">
		<section class="rounded-xl border border-border bg-background p-6">
			<h2 class="text-lg font-semibold">Theme mode</h2>
			<p class="mt-1 mb-4 text-sm text-gray-600 dark:text-gray-400">
				Choose your preferred interface appearance.
			</p>

			<ThemeSwitcher />
		</section>

		<section class="rounded-xl border border-border bg-background p-6">
			<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Profile information</h2>
			<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
				Update your account's profile information and email address.
			</p>

			<form @submit.prevent="updateProfile" class="mt-6 space-y-4">
				<div>
					<label for="name" class="label">Name</label>
					<input
						id="name"
						v-model="profileForm.name"
						type="text"
						class="input"
						:class="{ 'input-error': profileForm.errors.name }"
						required
					/>
					<p v-if="profileForm.errors.name" class="error-text">
						{{ profileForm.errors.name }}
					</p>
				</div>

				<div>
					<label for="email" class="label">Email</label>
					<input
						id="email"
						v-model="profileForm.email"
						type="email"
						class="input"
						:class="{ 'input-error': profileForm.errors.email }"
						required
					/>
					<p v-if="profileForm.errors.email" class="error-text">
						{{ profileForm.errors.email }}
					</p>
				</div>

				<div v-if="emailChanged || profileForm.errors.current_password">
					<label for="profile_current_password" class="label">
						Current password (required to change email)
					</label>
					<input
						id="profile_current_password"
						v-model="profileForm.current_password"
						type="password"
						autocomplete="current-password"
						class="input"
						:class="{ 'input-error': profileForm.errors.current_password }"
						required
					/>
					<p v-if="profileForm.errors.current_password" class="error-text">
						{{ profileForm.errors.current_password }}
					</p>
				</div>

				<div class="flex items-center gap-4">
					<button
						type="submit"
						class="btn btn-primary"
						:disabled="profileForm.processing"
					>
						Save
					</button>

					<span
						v-if="profileForm.recentlySuccessful"
						class="text-sm font-medium text-green-600 dark:text-green-400"
					>
						Saved.
					</span>
				</div>
			</form>
		</section>

		<section class="rounded-xl border border-border bg-background p-6">
			<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Update password</h2>
			<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
				Ensure your account is using a long, random password to stay secure.
			</p>

			<form @submit.prevent="updatePassword" class="mt-6 space-y-4">
				<div>
					<label for="current_password" class="label">Current password</label>
					<input
						id="current_password"
						v-model="passwordForm.current_password"
						type="password"
						class="input"
						:class="{ 'input-error': passwordForm.errors.current_password }"
						required
					/>
					<p v-if="passwordForm.errors.current_password" class="error-text">
						{{ passwordForm.errors.current_password }}
					</p>
				</div>

				<div>
					<label for="password" class="label">New password</label>
					<input
						id="password"
						v-model="passwordForm.password"
						type="password"
						class="input"
						:class="{ 'input-error': passwordForm.errors.password }"
						required
					/>
					<p v-if="passwordForm.errors.password" class="error-text">
						{{ passwordForm.errors.password }}
					</p>
				</div>

				<div>
					<label for="password_confirmation" class="label">Confirm password</label>
					<input
						id="password_confirmation"
						v-model="passwordForm.password_confirmation"
						type="password"
						class="input"
						:class="{ 'input-error': passwordForm.errors.password_confirmation }"
						required
					/>
					<p v-if="passwordForm.errors.password_confirmation" class="error-text">
						{{ passwordForm.errors.password_confirmation }}
					</p>
				</div>

				<div class="flex items-center gap-4">
					<button
						type="submit"
						class="btn btn-primary"
						:disabled="passwordForm.processing"
					>
						Update password
					</button>

					<span
						v-if="passwordForm.recentlySuccessful"
						class="text-sm font-medium text-green-600 dark:text-green-400"
					>
						Saved.
					</span>
				</div>
			</form>
		</section>

		<section class="rounded-xl border border-red-500 bg-background p-6">
			<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Delete account</h2>
			<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
				Once your account is deleted, all of its resources and data will be permanently
				deleted.
			</p>

			<div v-if="!confirmingDeletion" class="mt-6">
				<button type="button" class="btn btn-danger" @click="confirmingDeletion = true">
					Delete account
				</button>
			</div>

			<form v-else @submit.prevent="deleteAccount" class="mt-6 space-y-4">
				<div>
					<label for="delete_password" class="label">
						Enter your password to confirm
					</label>
					<input
						id="delete_password"
						v-model="deleteForm.password"
						type="password"
						placeholder="••••••••"
						class="input"
						:class="{ 'input-error': deleteForm.errors.password }"
						required
						autofocus
					/>
					<p v-if="deleteForm.errors.password" class="error-text">
						{{ deleteForm.errors.password }}
					</p>
				</div>

				<div class="flex items-center gap-3">
					<button type="submit" class="btn btn-danger" :disabled="deleteForm.processing">
						Confirm deletion
					</button>

					<button type="button" class="btn btn-secondary" @click="cancelDeletion">
						Cancel
					</button>
				</div>
			</form>
		</section>
	</div>
</template>
