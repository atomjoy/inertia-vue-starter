import { unref } from 'vue'

export function getAvatarUrl(userOrRef) {
	const user = unref(userOrRef)
	const path = user?.avatar || user?.avatar_image
	if (!path) return null

	if (
		path.startsWith('http') ||
		path.startsWith('/storage/') ||
		path.startsWith('/image/') ||
		path.startsWith('blob:') ||
		path.startsWith('data:')
	) {
		return path
	}

	return `/storage/${path.replace(/^\/+/, '')}`
}

export function getInitials(name = 'U') {
	return name
		.split(' ')
		.map((part) => part[0])
		.slice(0, 2)
		.join('')
		.toUpperCase()
}
