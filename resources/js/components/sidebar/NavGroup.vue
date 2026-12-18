<script setup>
import { inject } from 'vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
});

const isDesktopOpen = inject('isDesktopOpen', true);
</script>

<template>
    <div class="pt-4 first:pt-0 space-y-1">        
        <div class="h-6 flex items-center px-2">            
            <span
                :class="[
                    'text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 truncate',
                    !isDesktopOpen && 'lg:hidden',
                ]"
            >
                {{ title }}
            </span>
            <hr
                v-if="!isDesktopOpen"
                class="hidden lg:block w-full border-gray-200 dark:border-gray-800"
            />
        </div>
        
        <div class="space-y-1">
            <slot />
        </div>
    </div>
</template>
