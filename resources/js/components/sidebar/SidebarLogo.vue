<script setup>
import { inject } from 'vue';
const isDesktopOpen = inject('isDesktopOpen', true);
</script>

<template>
    <img src="default/logo.webp" class="max-h-8">
</template>
