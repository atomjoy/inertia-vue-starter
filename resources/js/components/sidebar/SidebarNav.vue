<script setup>
import { inject } from 'vue'
import NavLink from './NavLink.vue'
import NavGroup from './NavGroup.vue'
import NavSubmenu from './NavSubmenu.vue'
import { Home, Settings, Folder, Users } from '@lucide/vue'

const isDesktopOpen = inject('isDesktopOpen', true)
</script>

<template>
	<nav
		:class="[
			'flex-1 p-3 space-y-2 overflow-y-auto scrollbar-thin',
			!isDesktopOpen && 'lg:overflow-visible',
		]"
	>
		<NavGroup title="General">
			<NavLink href="/dashboard" :icon="Home">Dashboard</NavLink>

			<NavSubmenu title="Projekty" :icon="Folder" base-path="/projects">
				<NavLink href="/projects" exact>All projects</NavLink>
				<NavLink href="/projects/create">Add new</NavLink>
				<NavLink href="/projects/archived">Archived</NavLink>
			</NavSubmenu>
		</NavGroup>

		<NavGroup title="Administrator">
			<NavLink href="/users" :icon="Users">Users</NavLink>

			<NavSubmenu title="Settings" :icon="Settings" base-path="/settings">
				<NavLink href="/settings/general">General</NavLink>
				<NavLink href="/settings/billing">Billing</NavLink>
				<NavLink href="/settings/security">Security</NavLink>
			</NavSubmenu>
		</NavGroup>
	</nav>
</template>
