<script setup>
import { LogOut } from '@lucide/vue'
import { Link, usePage } from '@inertiajs/vue3'
import { computed, inject } from 'vue'
import UserAvatar from '@/components/avatar/UserAvatar.vue'

const page = usePage()
const isDesktopOpen = inject('isDesktopOpen', true)

const user = computed(() => {
	return (
		page.props.auth?.user ?? {
			name: 'Użytkownik',
			email: 'user@example.com',
			avatar: null,
		}
	)
})
</script>

<template>
	<div class="shrink-0 border-t border-sidebar-border p-3">
		<div class="group relative flex items-center justify-between gap-2">
			<Link
				href="/profile"
				:class="[
					'flex items-center gap-3 rounded-lg hover:bg-gray-100 dark:hover:bg-[#333] transition-colors min-w-0',
					isDesktopOpen ? 'flex-1 p-1.5' : 'flex-1 p-1.5 lg:flex-none lg:p-0 lg:mx-auto',
				]"
			>
				<UserAvatar :user="user" size="md" />

				<span :class="['min-w-0 text-left', !isDesktopOpen && 'lg:hidden']">
					<span class="block text-sm font-medium text-gray-900 dark:text-white truncate">
						{{ user.name }}
					</span>
					<span class="block text-xs text-gray-500 dark:text-gray-400 truncate">
						{{ user.email }}
					</span>
				</span>
			</Link>

			<div :class="[!isDesktopOpen && 'lg:hidden']">
				<Link
					href="/logout"
					method="post"
					as="button"
					type="button"
					title="Wyloguj się"
					class="p-2 rounded hover:text-red-600 hover:bg-muted transition-colors cursor-pointer"
				>
					<LogOut :size="20" />
				</Link>
			</div>

			<div
				v-if="!isDesktopOpen"
				class="hidden lg:block pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-3 px-2.5 py-1.5 rounded bg-gray-900 dark:bg-gray-700 text-white text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150 shadow-md z-50"
			>
				<p class="font-medium">{{ user.name }}</p>
				<p class="text-[11px] text-gray-300">{{ user.email }}</p>
				<div
					class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"
				></div>
			</div>
		</div>
	</div>
</template>
