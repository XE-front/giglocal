<script setup lang="ts">
import { Moon, Sun } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';

const { updateAppearance } = useAppearance();

// Reads the page itself, so it is right even when following the system theme.
const toggle = () => {
    updateAppearance(
        document.documentElement.classList.contains('dark') ? 'light' : 'dark',
    );
};
</script>

<template>
    <button
        type="button"
        class="flex size-10 shrink-0 items-center justify-center rounded-full border border-slate-200 text-slate-700 hover:bg-slate-100 dark:border-neutral-700 dark:text-neutral-200 dark:hover:bg-neutral-800"
        aria-label="Switch between light and dark mode"
        title="Switch between light and dark mode"
        @click="toggle"
    >
        <Moon class="size-5 dark:hidden" aria-hidden="true" />
        <Sun class="hidden size-5 dark:block" aria-hidden="true" />
    </button>
</template>
