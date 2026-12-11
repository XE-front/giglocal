<script setup lang="ts">
defineProps<{
    title: string;
    description: string;
}>();
</script>

<template>
    <section
        class="flex flex-col items-start justify-between gap-5 border-b border-slate-200 pt-2 pb-5 md:flex-row md:items-center dark:border-neutral-800"
    >
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ title }}</h1>
            <p class="mt-1 text-slate-500 dark:text-neutral-400">
                {{ description }}
            </p>
        </div>
        <slot />
    </section>
</template>
