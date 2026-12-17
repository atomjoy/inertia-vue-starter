<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

// Pełne autouzupełnianie i weryfikacja typów:
const user = computed(() => page.props.auth.user);
const flashMessage = computed(() => page.props.flash.message);
</script>

<template>
    <h1>Vue Inertia Works ...</h1>

    <h2>Inertia Props</h2>
    <p>{{ $page.props }}</p>

    <div v-if="flashMessage" class="alert">
        {{ flashMessage }}
    </div>

    <span v-if="user">Zalogowano jako: {{ user.name }}</span>    
</template>