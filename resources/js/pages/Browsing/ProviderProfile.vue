<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import GigCard from '@/components/GigCard.vue';
import type { GigCardData } from '@/components/GigCard.vue';
import ReviewList from '@/components/ReviewList.vue';
import type { Reputation } from '@/components/ReviewList.vue';
import Stars from '@/components/Stars.vue';
import { getInitials } from '@/composables/useInitials';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{
    provider: { name: string; member_since: string };
    reputation: Reputation;
    gigs: GigCardData[];
}>();
</script>

<template>
    <Head :title="provider.name" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-8 text-slate-900 dark:text-neutral-100"
        >
            <header
                class="flex flex-wrap items-center gap-5 border-b border-slate-200 py-4 dark:border-neutral-800"
            >
                <span
                    class="flex size-20 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-[#356df1] to-[#7ea2ff] text-2xl font-bold text-white"
                >
                    {{ getInitials(provider.name) }}
                </span>
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight">
                        {{ provider.name }}
                    </h1>
                    <p class="text-sm text-slate-500">
                        Member since {{ provider.member_since }} ·
                        {{ reputation.completed }}
                        {{ reputation.completed === 1 ? 'job' : 'jobs' }}
                        completed
                    </p>
                    <p class="mt-1 flex items-center gap-2 text-sm">
                        <template v-if="reputation.rating !== null">
                            <Stars :value="reputation.rating" />
                            <span class="font-bold">{{
                                reputation.rating.toFixed(1)
                            }}</span>
                            <span class="text-slate-500">
                                ({{ reputation.count }}
                                {{
                                    reputation.count === 1
                                        ? 'review'
                                        : 'reviews'
                                }})
                            </span>
                        </template>
                        <span v-else class="text-slate-500"
                            >No reviews yet</span
                        >
                    </p>
                </div>
            </header>

            <section>
                <h2 class="mb-3 text-lg font-bold">Gigs they offer</h2>
                <ul
                    v-if="gigs.length"
                    class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <li v-for="gig in gigs" :key="gig.id">
                        <GigCard :gig="gig" />
                    </li>
                </ul>
                <p v-else class="text-sm text-slate-500">
                    No gigs are open right now.
                </p>
            </section>

            <section>
                <h2 class="mb-3 text-lg font-bold">Reviews</h2>
                <ReviewList :reviews="reputation.reviews" />
            </section>
        </div>
    </AppLayout>
</template>
