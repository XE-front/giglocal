<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import BookingForm from '@/components/BookingForm.vue';
import type { GigCardData } from '@/components/GigCard.vue';
import GigImage from '@/components/GigImage.vue';
import ReviewList from '@/components/ReviewList.vue';
import type { Review } from '@/components/ReviewList.vue';
import Stars from '@/components/Stars.vue';
import { getInitials } from '@/composables/useInitials';
import AppLayout from '@/layouts/AppLayout.vue';
import { bookingList, browseGigs } from '@/routes';
import { edit } from '@/routes/gigs';
import { show as showProvider } from '@/routes/providers';

defineProps<{
    gig: GigCardData & {
        availability: string;
        earliest_date: string;
        is_public: boolean;
        requested: boolean;
    };
    provider: {
        id: number;
        name: string;
        member_since: string;
        rating: number | null;
        count: number;
        completed: number;
    };
    reviews: Review[];
}>();

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});
const card = 'rounded-2xl border border-slate-200 p-5 dark:border-neutral-800';
</script>

<template>
    <Head :title="gig.title" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-5 text-slate-900 dark:text-neutral-100"
        >
            <Link
                :href="browseGigs()"
                class="inline-flex items-center gap-1 self-start text-sm font-bold text-[#356df1]"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                Browse gigs
            </Link>

            <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
                <div class="flex min-w-0 flex-col gap-6">
                    <GigImage
                        :src="gig.image_url"
                        :category="gig.category"
                        class="h-56 w-full rounded-2xl sm:h-80"
                    />

                    <div>
                        <p class="text-sm font-bold text-[#356df1]">
                            {{ gig.category }}
                        </p>
                        <h1
                            class="mt-1 text-3xl font-extrabold tracking-tight break-words"
                        >
                            {{ gig.title }}
                        </h1>
                        <p
                            class="mt-4 break-words whitespace-pre-line text-slate-600 dark:text-neutral-300"
                        >
                            {{ gig.description }}
                        </p>
                    </div>

                    <dl :class="card" class="grid gap-4 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-slate-500">Price</dt>
                            <dd class="font-bold">
                                {{ peso.format(gig.price) }}
                                {{ gig.price_type }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Barangay</dt>
                            <dd class="font-bold">
                                {{ gig.barangay ?? 'Not specified' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Availability</dt>
                            <dd class="font-bold">{{ gig.availability }}</dd>
                        </div>
                    </dl>

                    <section>
                        <h2 class="mb-3 text-lg font-bold">
                            Reviews for this gig
                        </h2>
                        <ReviewList :reviews="reviews" />
                    </section>
                </div>

                <aside class="flex flex-col gap-4">
                    <section :class="card">
                        <h2 class="text-sm text-slate-500">Posted by</h2>
                        <div class="mt-3 flex items-center gap-3">
                            <span
                                class="flex size-12 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-[#356df1] to-[#7ea2ff] font-bold text-white"
                            >
                                {{ getInitials(provider.name) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-bold">
                                    {{ provider.name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Member since {{ provider.member_since }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-3 flex items-center gap-2 text-sm">
                            <template v-if="provider.rating !== null">
                                <Stars :value="provider.rating" />
                                <span class="font-bold">{{
                                    provider.rating.toFixed(1)
                                }}</span>
                                <span class="text-slate-500"
                                    >({{ provider.count }})</span
                                >
                            </template>
                            <span v-else class="text-slate-500"
                                >No reviews yet</span
                            >
                        </p>
                        <p class="text-sm text-slate-500">
                            {{ provider.completed }}
                            {{ provider.completed === 1 ? 'job' : 'jobs' }}
                            completed
                        </p>
                        <Link
                            :href="showProvider(provider.id)"
                            class="mt-4 block rounded-md border border-slate-300 py-2.5 text-center text-sm font-bold hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800"
                        >
                            View profile
                        </Link>
                    </section>

                    <section :class="card">
                        <template v-if="gig.is_own">
                            <p
                                v-if="!gig.is_public"
                                class="mb-3 text-sm text-slate-500"
                            >
                                Only you can see this gig right now.
                            </p>
                            <Link
                                :href="edit(gig.id)"
                                class="block rounded-md bg-[#356df1] py-3 text-center text-sm font-bold text-white"
                            >
                                Edit your gig
                            </Link>
                        </template>
                        <p
                            v-else-if="gig.requested"
                            class="text-center text-sm text-slate-500"
                        >
                            You sent a request for this gig.
                            <Link
                                :href="bookingList()"
                                class="font-bold text-[#356df1]"
                                >See its status</Link
                            >
                        </p>
                        <BookingForm
                            v-else
                            :key="gig.id"
                            :gig-id="gig.id"
                            :earliest="gig.earliest_date"
                        />
                    </section>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
