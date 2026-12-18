import { ref, onMounted } from 'vue';

const appearance = ref('system');

const updateTheme = (value) => {
    const isDark = value === 'dark' || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', isDark);
};

export function useAppearance() {
    const updateAppearance = (value) => {
        appearance.value = value;
        value === 'system' ? localStorage.removeItem('theme') : (localStorage.theme = value);
        updateTheme(value);
    };

    onMounted(() => {
        appearance.value = localStorage.getItem('theme') || 'system';
    });

    return { appearance, updateAppearance };
}
