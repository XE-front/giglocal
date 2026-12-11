<script lang="ts">
export type Review = {
    id: number;
    reviewer: string;
    rating: number;
    comment: string | null;
    gig_title: string;
    date: string;
};

export type Reputation = {
    rating: number | null;
    count: number;
    completed: number;
    reviews: Review[];
};
</script>

<script setup lang="ts">
import Stars from '@/components/Stars.vue';

defineProps<{ reviews: Review[] }>();
</script>

<template>
    <ul v-if="reviews.length" class="space-y-3">
        <li
            v-for="review in reviews"
            :key="review.id"
            class="rounded-2xl border border-slate-200 p-5 dark:border-neutral-800"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-bold">{{ review.reviewer }}</span>
                <Stars :value="review.rating" />
            </div>
            <p class="text-xs text-slate-500 dark:text-neutral-400">
                {{ review.gig_title }} · {{ review.date }}
            </p>
            <p
                v-if="review.comment"
                class="mt-2 text-sm break-words whitespace-pre-line"
            >
                {{ review.comment }}
            </p>
        </li>
    </ul>
    <p
        v-else
        class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-neutral-700 dark:text-neutral-400"
    >
        No reviews yet.
    </p>
</template>
