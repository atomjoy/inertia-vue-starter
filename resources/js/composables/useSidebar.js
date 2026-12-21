import { ref, provide, onMounted, onUnmounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

export function useSidebar() {
	const page = usePage()
	const isDesktopOpen = ref(page.props.sidebarOpen ?? true)
	const isMobileOpen = ref(false)
	let removeNavigateListener = null

	provide('isDesktopOpen', isDesktopOpen)

	const toggleSidebar = () => {
		if (window.innerWidth >= 1024) {
			isDesktopOpen.value = !isDesktopOpen.value
			document.cookie = `sidebar_state=${isDesktopOpen.value}; path=/; max-age=${60 * 60 * 24 * 365}; SameSite=Lax`
		} else {
			isMobileOpen.value = !isMobileOpen.value
		}
	}

	const closeMobileSidebar = () => {
		isMobileOpen.value = false
	}

	const handleResize = () => {
		if (window.innerWidth >= 1024 && isMobileOpen.value) {
			closeMobileSidebar()
		}
	}

	onMounted(() => {
		removeNavigateListener = router.on('navigate', closeMobileSidebar)
		window.addEventListener('resize', handleResize)
	})

	onUnmounted(() => {
		if (removeNavigateListener) removeNavigateListener()
		window.removeEventListener('resize', handleResize)
	})

	return {
		isDesktopOpen,
		isMobileOpen,
		toggleSidebar,
		closeMobileSidebar,
	}
}
