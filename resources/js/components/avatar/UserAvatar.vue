<script setup>
import { computed, ref, watch } from 'vue'
import { getAvatarUrl, getInitials } from '@/composables/useAvatar'

const props = defineProps({
	user: {
		type: Object,
		default: () => ({}),
	},
	size: {
		type: String,
		default: 'md', // 'sm' | 'md' | 'lg' | 'xl'
	},
})

const imageError = ref(false)
const avatarUrl = computed(() => getAvatarUrl(props.user))
const initials = computed(() => getInitials(props.user?.name))

watch(avatarUrl, () => {
	imageError.value = false
})

const sizeClasses = computed(() => {
	return (
		{
			sm: 'size-7 min-w-7 min-h-7 text-[10px]',
			md: 'size-9 min-w-9 min-h-9 text-xs',
			lg: 'size-12 min-w-12 min-h-12 text-sm',
			xl: 'size-20 min-w-20 min-h-20 text-xl',
			'2xl': 'size-24 min-w-24 min-h-24 text-2xl',
		}[props.size] || 'size-9 min-w-9 min-h-9 text-xs'
	)
})
</script>

<template>
	<span
		:class="[
			sizeClasses,
			'rounded-full overflow-hidden bg-gray-900 dark:bg-gray-700 text-white font-bold flex items-center justify-center shrink-0',
		]"
	>
		<img
			v-if="avatarUrl && !imageError"
			:src="avatarUrl"
			:alt="props.user?.name || 'Awatar'"
			class="w-full h-full object-cover"
			@error="imageError = true"
		/>
		<template v-else>
			{{ initials }}
		</template>
	</span>
</template>
