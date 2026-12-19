import { usePage } from '@inertiajs/vue3'

export function useAuth() {
	const page = usePage()

	const can = (permission) => {
		const roles = page.props.auth?.user?.roles ?? []
		if (roles.includes('superadmin')) return true

		return (page.props.auth?.user?.permissions ?? []).includes(permission)
	}

	const hasRole = (role) => (page.props.auth?.user?.roles ?? []).includes(role)

	return { can, hasRole }
}
