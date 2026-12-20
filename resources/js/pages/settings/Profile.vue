<script setup>
import { ref, computed } from 'vue'
import { useForm, usePage, router } from '@inertiajs/vue3'
import AvatarUpload from '@/components/ui/upload/AvatarUpload.vue'
import ThemeSwitcher from '@/components/ui/theme/ThemeSwitcher.vue'
import { getAvatarUrl } from '@/composables/useAvatar'

const props = defineProps({
	title: String,
	status: String,
	pendingEmail: {
		type: String,
		default: null,
	},
})

const page = usePage()
const user = computed(() => page.props.auth.user)
const avatarUrl = computed(() => getAvatarUrl(user.value))
const confirmingDeletion = ref(false)
const cancellingEmailChange = ref(false)

const profileForm = useForm({
	_method: 'patch',
	name: user.value?.name ?? '',
	bio: user.value?.bio ?? '',
	website: user.value?.website ?? '',
	avatar: null,
})

const emailRequestForm = useForm({
	email: '',
	current_password: '',
})

const emailVerifyForm = useForm({
	old_email_code: '',
	new_email_code: '',
})

const passwordForm = useForm({
	current_password: '',
	password: '',
	password_confirmation: '',
})

const deleteForm = useForm({
	password: '',
})

const updateProfile = () => {
	profileForm.patch('/profile', {
		forceFormData: true,
		preserveScroll: true,
		onSuccess: () => {
			profileForm.avatar = null
		},
	})
}

const requestEmailChange = () => {
	emailRequestForm.post('/profile/email-change', {
		preserveScroll: true,
		onSuccess: () => emailRequestForm.reset(),
		onError: () => {
			if (emailRequestForm.errors.current_password) {
				emailRequestForm.reset('current_password')
			}
		},
	})
}

const verifyEmailChange = () => {
	emailVerifyForm.post('/profile/email-change/verify', {
		preserveScroll: true,
		onSuccess: () => emailVerifyForm.reset(),
	})
}

const cancelEmailChange = () => {
	router.delete('/profile/email-change', {
		preserveScroll: true,
		onStart: () => (cancellingEmailChange.value = true),
		onFinish: () => (cancellingEmailChange.value = false),
		onSuccess: () => emailVerifyForm.reset(),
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
				Update your account's details.
			</p>

			<form @submit.prevent="updateProfile" class="mt-6 space-y-4">
				<AvatarUpload
					v-model="profileForm.avatar"
					:current-url="avatarUrl"
					:error="profileForm.errors.avatar"
				/>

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
					<label for="bio" class="label">Bio</label>
					<input
						id="bio"
						v-model="profileForm.bio"
						type="text"
						class="input"
						:class="{ 'input-error': profileForm.errors.bio }"
					/>
					<p v-if="profileForm.errors.bio" class="error-text">
						{{ profileForm.errors.bio }}
					</p>
				</div>

				<div>
					<label for="website" class="label">Website</label>
					<input
						id="website"
						v-model="profileForm.website"
						type="text"
						class="input"
						:class="{ 'input-error': profileForm.errors.website }"
					/>
					<p v-if="profileForm.errors.website" class="error-text">
						{{ profileForm.errors.website }}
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
			<h2 class="text-lg font-semibold text-gray-900 dark:text-white">Email address</h2>
			<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
				Current email:
				<span class="font-medium text-gray-900 dark:text-white">{{ user?.email }}</span
				>. Changing your email requires verification codes sent to both your current and new
				addresses.
			</p>

			<form v-if="pendingEmail" @submit.prevent="verifyEmailChange" class="mt-6 space-y-4">
				<div
					class="rounded-lg border border-border p-3 text-sm text-gray-600 dark:text-gray-400"
				>
					Verification codes have been sent to
					<strong class="text-gray-900 dark:text-white">{{ user?.email }}</strong>
					and
					<strong class="text-gray-900 dark:text-white">{{ pendingEmail }}</strong
					>.
				</div>

				<div>
					<label for="old_email_code" class="label">
						Code from current email ({{ user?.email }})
					</label>
					<input
						id="old_email_code"
						v-model="emailVerifyForm.old_email_code"
						type="text"
						inputmode="numeric"
						maxlength="6"
						placeholder="000000"
						class="input"
						:class="{ 'input-error': emailVerifyForm.errors.old_email_code }"
						required
					/>
					<p v-if="emailVerifyForm.errors.old_email_code" class="error-text">
						{{ emailVerifyForm.errors.old_email_code }}
					</p>
				</div>

				<div>
					<label for="new_email_code" class="label">
						Code from new email ({{ pendingEmail }})
					</label>
					<input
						id="new_email_code"
						v-model="emailVerifyForm.new_email_code"
						type="text"
						inputmode="numeric"
						maxlength="6"
						placeholder="000000"
						class="input"
						:class="{ 'input-error': emailVerifyForm.errors.new_email_code }"
						required
					/>
					<p v-if="emailVerifyForm.errors.new_email_code" class="error-text">
						{{ emailVerifyForm.errors.new_email_code }}
					</p>
				</div>

				<div class="flex items-center gap-3">
					<button
						type="submit"
						class="btn btn-primary"
						:disabled="emailVerifyForm.processing"
					>
						Verify & update email
					</button>

					<button
						type="button"
						class="btn btn-secondary"
						:disabled="cancellingEmailChange"
						@click="cancelEmailChange"
					>
						Cancel
					</button>
				</div>
			</form>

			<form v-else @submit.prevent="requestEmailChange" class="mt-6 space-y-4">
				<div>
					<label for="new_email" class="label">New email address</label>
					<input
						id="new_email"
						v-model="emailRequestForm.email"
						type="email"
						class="input"
						:class="{ 'input-error': emailRequestForm.errors.email }"
						required
					/>
					<p v-if="emailRequestForm.errors.email" class="error-text">
						{{ emailRequestForm.errors.email }}
					</p>
				</div>

				<div>
					<label for="email_current_password" class="label">Current password</label>
					<input
						id="email_current_password"
						v-model="emailRequestForm.current_password"
						type="password"
						autocomplete="current-password"
						class="input"
						:class="{ 'input-error': emailRequestForm.errors.current_password }"
						required
					/>
					<p v-if="emailRequestForm.errors.current_password" class="error-text">
						{{ emailRequestForm.errors.current_password }}
					</p>
				</div>

				<div class="flex items-center gap-4">
					<button
						type="submit"
						class="btn btn-primary"
						:disabled="emailRequestForm.processing"
					>
						Send verification codes
					</button>

					<span
						v-if="emailVerifyForm.recentlySuccessful"
						class="text-sm font-medium text-green-600 dark:text-green-400"
					>
						Email updated.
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
