<script setup>
import { ref, computed, watch, inject, provide } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    icon: {
        type: [Object, Function],
        default: '',
    },    
    basePath: {
        type: String,
        default: '',
    },
});

const page = usePage();
const isDesktopOpen = inject('isDesktopOpen', true);
provide('inSubmenu', true);

const isGroupActive = computed(() => {
    if (!props.basePath) return false;
    const currentPath = page.url.split('?')[0];
    return currentPath === props.basePath || currentPath.startsWith(`${props.basePath}/`);
});

const isOpen = ref(isGroupActive.value);

watch(isGroupActive, (active) => {
    if (active) isOpen.value = true;
});
</script>

<template>
    <div class="group relative">
        <button
            type="button"
            @click="isOpen = !isOpen"
            :class="[
                'w-full flex items-center justify-between gap-3 p-2 rounded transition-colors cursor-pointer',
                isGroupActive
                    ? 'text-gray-900 dark:text-white font-semibold bg-gray-100/60 dark:bg-black/20'
                    : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100/70 dark:hover:bg-black/20 hover:text-gray-900 dark:hover:text-white',
            ]"
        >
            <div class="flex items-center gap-3 min-w-0">
                <span v-if="icon || $slots.icon" class="shrink-0">
                    <slot name="icon">
                        <component :is="icon" :size="20" :stroke-width="1.75" />
                    </slot>
                </span>
                <span :class="['truncate', !isDesktopOpen && 'lg:hidden']">
                    {{ title }}
                </span>
            </div>
            
            <span
                :class="[
                    'text-xs transition-transform duration-200 shrink-0',
                    isOpen ? 'rotate-180' : '',
                    !isDesktopOpen && 'lg:hidden',
                ]"
            >
                ▾
            </span>
        </button>

        <div
            v-show="isOpen"
            :class="[
                'mt-1 pl-4 ml-3 border-l border-gray-200 dark:border-gray-800 space-y-1',
                !isDesktopOpen && 'lg:hidden',
            ]"
        >
            <slot />
        </div>

        <div
            v-if="!isDesktopOpen"
            class="hidden lg:block invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-full top-0 pl-2 z-50"
        >
            <div class="w-48 p-2 rounded-lg bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-lg space-y-1">
                <div class="px-2 py-1 text-xs font-semibold text-gray-400 dark:text-gray-500 border-b border-gray-100 dark:border-gray-800 mb-1">
                    {{ title }}
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
