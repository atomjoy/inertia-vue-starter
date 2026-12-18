<script setup>
import { ref, provide, onMounted, onUnmounted } from 'vue';
import { Bell, CircleX, MessageCircle, PanelLeftClose, User2 } from '@lucide/vue';
import { router, usePage } from '@inertiajs/vue3';
import SidebarNav from '@/components/sidebar/SidebarNav.vue';
import SidebarUser from '@/components/sidebar/SidebarUser.vue';

const page = usePage();

const isDesktopOpen = ref(page.props.sidebarOpen ?? true);
const isMobileOpen = ref(false);
let removeNavigateListener = null;

provide('isDesktopOpen', isDesktopOpen);

const toggleSidebar = () => {
    if (window.innerWidth >= 1024) {
        isDesktopOpen.value = !isDesktopOpen.value;
        document.cookie = `sidebar_state=${isDesktopOpen.value}; path=/; max-age=${60 * 60 * 24 * 365}; SameSite=Lax`;
    } else {
        isMobileOpen.value = !isMobileOpen.value;
    }
};

const handleResize = () => {
    if (window.innerWidth >= 1024 && isMobileOpen.value) {
        isMobileOpen.value = false;
    }
};

onMounted(() => {
    removeNavigateListener = router.on('navigate', () => {
        isMobileOpen.value = false;
    });
    window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
    if (removeNavigateListener) removeNavigateListener();
    window.removeEventListener('resize', handleResize);
});
</script>

<template>
    <div class="min-h-screen flex bg-white dark:bg-black">
        
        <div
            v-if="isMobileOpen"
            @click="isMobileOpen = false"
            class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        ></div>

        <aside
            :class="[
                'left-sidebar fixed inset-y-0 left-0 z-50 flex flex-col border-r border-gray-100 dark:border-[#2b2b2b] bg-white dark:bg-[#1d1d1d]  transition-all duration-200',
                'w-64',
                isMobileOpen ? 'translate-x-0' : '-translate-x-full',
                'lg:sticky lg:top-0 lg:h-screen lg:translate-x-0',
                isDesktopOpen ? 'lg:w-64' : 'lg:w-16',
            ]"
        >
            <div class="flex h-16 items-center justify-between px-4 border-b border-gray-100 dark:border-[#2b2b2b]">
                <!-- <span :class="['font-bold truncate', !isDesktopOpen && 'lg:hidden']"> -->
                <span :class="['font-bold truncate']">
                    <img src="default/logo.webp" class="max-h-8">
                </span>

                <button @click="isMobileOpen = false" class="lg:hidden p-1.5 rounded">
                    <CircleX class="h-5" :stroke-width="1.5" />
                </button>
            </div>

            <SidebarNav />

            <SidebarUser />
        </aside>

        <div class="panel-content flex-1 flex flex-col min-w-0">
            <header class="h-16 flex items-center px-4 border-b bg-white dark:bg-[#1d1d1d] border-gray-100 dark:border-[#2b2b2b]">
                <button 
                    @click="toggleSidebar" 
                    class="p-2 rounded"
                    aria-label="Przełącz menu"
                >
                    <PanelLeftClose class="h-5" :stroke-width="1.5" />
                </button>
                
                <span class="ml-2 font-medium">
                    <slot name="title">Dashboard</slot>
                </span>

                <div class="ml-auto flex items-center gap-2">
                    <slot name="notifications">
                        <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-[#2b2b2b]" aria-label="Powiadomienia">
                            <Bell class="h-5" :stroke-width="1.5" />
                        </button>
                        <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-[#2b2b2b]" aria-label="Profil">
                            <MessageCircle class="h-5" :stroke-width="1.5" />
                        </button>
                    </slot>
                </div>
            </header>

            <main class="flex-1 p-6 bg-gray-50 dark:bg-[#181818]">
                <slot />
            </main>
        </div>
    </div>
</template>
