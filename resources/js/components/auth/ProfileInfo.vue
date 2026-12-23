<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { getAvatarUrl } from '@/composables/useAvatar'

const page = usePage()
const user = computed(() => page.props.auth?.user ?? null)
const flash = computed(() => page.props.flash ?? {})
const appName = computed(() => page.props.name ?? 'Laravel')

const activeFlashes = computed(() => {
	const types = [
		{
			key: 'success',
			label: 'Success',
			classes: 'bg-emerald-50 border-emerald-200 text-emerald-800',
		},
		{ key: 'message', label: 'Info', classes: 'bg-sky-50 border-sky-200 text-sky-800' },
		{
			key: 'warning',
			label: 'Warning',
			classes: 'bg-amber-50 border-amber-200 text-amber-800',
		},
		{ key: 'error', label: 'Error', classes: 'bg-rose-50 border-rose-200 text-rose-800' },
	]

	return types
		.filter((t) => Boolean(flash.value[t.key]))
		.map((t) => ({ ...t, text: flash.value[t.key] }))
})

const avatarUrl = computed(() => {
	return getAvatarUrl(user)
})
</script>

<template>
	<div class="space-y-6">
		<!-- Flash notifications (only rendered when non-null) -->
		<div v-if="activeFlashes.length" class="space-y-2">
			<div
				v-for="item in activeFlashes"
				:key="item.key"
				:class="['rounded-lg border px-4 py-3 text-sm', item.classes]"
			>
				<span class="font-semibold">{{ item.label }}:</span> {{ item.text }}
			</div>
		</div>

		<!-- User profile card -->
		<div v-if="user" class="rounded-lg border border-border bg-sidebar-background">
			<!-- Card header -->
			<div
				class="flex flex-col gap-4 border-b border-border p-6 sm:flex-row sm:items-center sm:justify-between"
			>
				<div class="flex items-center gap-4">
					<img
						v-if="avatarUrl"
						:src="avatarUrl"
						:alt="user.name"
						class="h-16 w-16 rounded-full border border-border bg-slate-100 object-cover"
					/>
					<div
						v-else
						class="flex h-16 w-16 items-center justify-center rounded-full border border-border bg-slate-100 text-lg font-semibold"
					>
						{{ user.name?.charAt(0).toUpperCase() }}
					</div>

					<div>
						<div class="flex items-center gap-2">
							<h2 class="text-lg font-semibold">{{ user.name }}</h2>
							<span
								class="rounded-md border border-border bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600"
							>
								ID #{{ user.id }}
							</span>
						</div>
						<p class="text-sm text-slate-500">{{ user.email }}</p>
					</div>
				</div>

				<div class="text-xs text-slate-500 sm:text-right">
					<div>
						Workspace: <span class="font-medium">{{ appName }}</span>
					</div>
					<div>
						Joined:
						<span class="font-medium">{{ user.created_at }}</span>
					</div>
				</div>
			</div>

			<!-- Bio & Website -->
			<div class="grid gap-6 border-b border-border p-6 sm:grid-cols-2">
				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
						About
					</h3>
					<p class="mt-1.5 text-sm leading-relaxed">
						{{ user.bio || 'No bio provided.' }}
					</p>
				</div>

				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
						Website
					</h3>
					<div class="mt-1.5 text-sm">
						<a
							v-if="user.website"
							:href="user.website"
							target="_blank"
							rel="noopener noreferrer"
							class="inline-flex items-center gap-1 font-medium text-teal-700 underline decoration-teal-300 underline-offset-4 hover:text-teal-900"
						>
							{{ user.website }}
						</a>
						<span v-else class="text-slate-400">Not provided</span>
					</div>
				</div>
			</div>

			<!-- Roles & Permissions -->
			<div class="grid gap-6 p-6 sm:grid-cols-2">
				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
						Roles
					</h3>
					<div class="mt-2 flex flex-wrap gap-2">
						<span
							v-for="role in user.roles"
							:key="role"
							class="rounded-md border border-teal-200 bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-800"
						>
							{{ role }}
						</span>
						<span v-if="!user.roles?.length" class="text-xs text-slate-400"
							>No roles assigned</span
						>
					</div>
				</div>

				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">
						Permissions
					</h3>
					<div class="mt-2 flex flex-wrap gap-2">
						<span
							v-for="permission in user.permissions"
							:key="permission"
							class="rounded-md border border-border bg-slate-50 px-2.5 py-1 font-mono text-xs text-slate-700"
						>
							{{ permission }}
						</span>
						<span v-if="!user.permissions?.length" class="text-xs text-slate-400"
							>No direct permissions</span
						>
					</div>
				</div>
			</div>

			<!-- Bio & Website -->
			<div class="grid gap-6 border-t border-border p-6 sm:grid-cols-2">
				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">
						Theme
					</h3>
					<slot />
				</div>
			</div>
		</div>
	</div>
</template>
