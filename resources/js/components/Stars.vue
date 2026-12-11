<script setup lang="ts">
import { Star } from 'lucide-vue-next';

defineProps<{ value: number }>();
</script>

<template>
    <span
        class="inline-flex gap-0.5"
        role="img"
        :aria-label="`${value} out of 5 stars`"
    >
        <Star
            v-for="star in 5"
            :key="star"
            class="size-4"
            :class="
                star <= Math.round(value)
                    ? 'fill-amber-400 text-amber-400'
                    : 'text-slate-300 dark:text-neutral-600'
            "
            aria-hidden="true"
        />
    </span>
</template>
