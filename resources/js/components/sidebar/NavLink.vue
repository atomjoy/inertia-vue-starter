<script setup>
import { computed, inject } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    icon: {
        type: [Object, Function],
        default: '',
    },
    exact: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const isDesktopOpen = inject('isDesktopOpen', true);
const inSubmenu = inject('inSubmenu', false);
const isActive = computed(() => {
    const currentPath = page.url.split('?')[0];
    if (props.exact || props.href === '/') {
        return currentPath === props.href;
    }
    return currentPath === props.href || currentPath.startsWith(`${props.href}/`);
});
</script>

<template>
    <Link
        :href="href"
        :class="[
            'group relative flex items-center gap-3 p-2 rounded transition-colors',
            isActive
                ? 'bg-gray-100 dark:bg-black/20 text-gray-900 dark:text-white font-semibold'
                : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100/70 dark:hover:bg-black/20 hover:text-gray-900 dark:hover:text-white',
        ]"
    >
        <span v-if="icon || $slots.icon" class="shrink-0">
            <slot name="icon">
                <component :is="icon" :size="20" :stroke-width="1.75" />
            </slot>
        </span>

        <span :class="['truncate', (!isDesktopOpen && !inSubmenu) && 'lg:hidden']">
            <slot />
        </span>

        <div
            v-if="!isDesktopOpen && !inSubmenu"
            class="hidden lg:block pointer-events-none absolute left-full top-1/2 -translate-y-1/2 ml-3 px-2.5 py-1.5 rounded bg-gray-900 dark:bg-gray-700 text-white text-xs font-medium whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-150 shadow-md z-50"
        >
            <slot />
            <div class="absolute right-full top-1/2 -translate-y-1/2 border-4 border-transparent border-r-gray-900 dark:border-r-gray-700"></div>
        </div>
    </Link>
</template>
