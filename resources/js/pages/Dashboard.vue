<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import PillThemeSwitcher from '@/components/ui/theme/PillThemeSwitcher.vue'
import ProfileInfo from '@/components/auth/ProfileInfo.vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const flashMessage = computed(() => page.props.flash.message)
</script>

<template>
	<div v-if="flashMessage" class="alert">
		{{ flashMessage }}
	</div>

	<ProfileInfo class="mb-6">
		<PillThemeSwitcher />
	</ProfileInfo>
</template>
