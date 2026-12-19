import { usePage } from '@inertiajs/vue3'

export function useAuth() {
	const page = usePage()

	const can = (permission) => {
		const roles = page.props.auth?.roles ?? []
		if (roles.includes('superadmin')) return true

		return (page.props.auth?.permissions ?? []).includes(permission)
	}

	const hasRole = (role) => (page.props.auth?.roles ?? []).includes(role)

	return { can, hasRole }
}
