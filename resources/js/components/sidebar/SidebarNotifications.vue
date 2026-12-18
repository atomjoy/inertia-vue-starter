<script setup>
import { Bell, MessageCircle } from '@lucide/vue';
</script>

<template>
    <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-[#2b2b2b]" aria-label="Powiadomienia">
        <Bell class="h-5" :stroke-width="1.5" />
    </button>
    <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-[#2b2b2b]" aria-label="Profil">
        <MessageCircle class="h-5" :stroke-width="1.5" />
    </button>
</template>
