import '../css/app.css';
import { createInertiaApp } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import WebsiteLayout from '@/layouts/WebsiteLayout.vue'
// import AuthLayout from '@/layouts/AuthLayout.vue'
// import SettingsLayout from '@/layouts/settings/Layout.vue'
// import FallbackPageLayout from '@/layouts/FallbackPageLayout.vue'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'
const noLayout = ['Welcome', 'Contact']

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
		if (noLayout.some((prefix) => name.startsWith(prefix))) return null
		if (name.startsWith('website/')) return WebsiteLayout
		// if (name.startsWith('auth/')) return AuthLayout
		// if (name.startsWith('fallback/')) return FallbackPageLayout
		// if (name.startsWith('settings/')) return [AppLayout, SettingsLayout]
		return AppLayout
	},
    withApp: (app) => {
        // app.use(i18n)

        app.directive('focus', {
            mounted: (el, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#ff2255',
    },
})