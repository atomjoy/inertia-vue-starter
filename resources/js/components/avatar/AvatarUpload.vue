<script setup>
import { ref, computed, onUnmounted } from 'vue'
import UserAvatar from '@/components/avatar/UserAvatar.vue'

const props = defineProps({
	user: {
		type: Object,
		default: () => ({}),
	},
	error: {
		type: String,
		default: null,
	},
})

const model = defineModel()
const fileInput = ref(null)
const preview = ref(null)
let objectUrl = null

// Overwrite
const avatarUser = computed(() => ({
	...props.user,
	avatar: preview.value || props.user?.avatar || props.user?.avatar_image,
}))

const selectFile = (event) => {
	const file = event.target.files[0]
	if (!file) return

	if (objectUrl) URL.revokeObjectURL(objectUrl)
	objectUrl = URL.createObjectURL(file)

	model.value = file
	preview.value = objectUrl
}

onUnmounted(() => {
	if (objectUrl) URL.revokeObjectURL(objectUrl)
})
</script>

<template>
	<div class="inline-flex flex-col items-center gap-1.5">
		<button
			type="button"
			@click="fileInput.click()"
			class="relative group size-24 rounded-full overflow-hidden flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-accent cursor-pointer"
		>
			<UserAvatar :user="avatarUser" class="size-full text-2xl" />

			<div
				class="absolute inset-0 bg-black/40 text-white text-xs font-medium grid place-items-center text-center leading-none opacity-0 group-hover:opacity-100 transition-opacity"
			>
				Change
			</div>
		</button>

		<input ref="fileInput" type="file" accept="image/*" class="hidden" @change="selectFile" />

		<p v-if="error" class="text-xs text-red-500">{{ error }}</p>
	</div>
</template>
