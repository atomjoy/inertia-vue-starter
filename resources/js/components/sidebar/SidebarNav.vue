<script setup>
import { inject } from 'vue';
import NavLink from './NavLink.vue';
import NavGroup from './NavGroup.vue';
import NavSubmenu from './NavSubmenu.vue';
import { Home, Settings, Folder, Users } from '@lucide/vue';

const isDesktopOpen = inject('isDesktopOpen', true);
</script>

<template>
    <nav
        :class="[
            'flex-1 p-3 space-y-2 overflow-y-auto scrollbar-thin',
            !isDesktopOpen && 'lg:overflow-visible',
        ]"
    >
        <NavGroup title="Główne">
            <NavLink href="/dashboard" :icon="Home">
                Dashboard
            </NavLink>

            <NavSubmenu title="Projekty" :icon="Folder" base-path="/projects">
                <NavLink href="/projects" exact>Wszystkie projekty</NavLink>
                <NavLink href="/projects/create">Dodaj nowy</NavLink>
                <NavLink href="/projects/archived">Archiwum</NavLink>
            </NavSubmenu>
        </NavGroup>

        <NavGroup title="Administracja">
            <NavLink href="/users" :icon="Users">
                Użytkownicy
            </NavLink>

            <NavSubmenu title="Ustawienia" :icon="Settings" base-path="/settings">
                <NavLink href="/settings/general">Ogólne</NavLink>
                <NavLink href="/settings/billing">Płatności</NavLink>
                <NavLink href="/settings/security">Bezpieczeństwo</NavLink>
            </NavSubmenu>
        </NavGroup>
    </nav>
</template>
