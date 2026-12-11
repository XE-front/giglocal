<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { CalendarDays } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import PageHeader from '@/components/PageHeader.vue';
import RatingForm from '@/components/RatingForm.vue';
import Stars from '@/components/Stars.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { browseGigs } from '@/routes';
import { complete, respond } from '@/routes/bookings';
import { show as showGig } from '@/routes/gigs';

type Booking = {
    id: number;
    service: string;
    person: string;
    date: string;
    is_past: boolean;
    message: string | null;
    price: number;
    price_type: string;
    status: 'pending' | 'accepted' | 'declined' | 'completed';
    gig_id: number | null;
    can_complete: boolean;
    review: { rating: number; comment: string | null } | null;
};

const props = defineProps<{ received: Booking[]; sent: Booking[] }>();

// Open on the requests sent to you when there are any.
const tab = ref<'received' | 'sent'>(
    props.received.length ? 'received' : 'sent',
);
const waiting = computed(
    () => props.received.filter((b) => b.status === 'pending').length,
);
const tabs = computed(() => [
    {
        value: 'received' as const,
        label: waiting.value ? `For my gigs (${waiting.value})` : 'For my gigs',
    },
    { value: 'sent' as const, label: 'My requests' },
]);
const visible = computed(() => props[tab.value]);

const busy = ref<number | null>(null);
const answer = (booking: Booking, status: 'accepted' | 'declined') => {
    router.patch(
        respond(booking.id).url,
        { status },
        {
            preserveScroll: true,
            onStart: () => (busy.value = booking.id),
            onFinish: () => (busy.value = null),
        },
    );
};

const markDone = (booking: Booking) => {
    router.patch(
        complete(booking.id).url,
        {},
        {
            preserveScroll: true,
            onStart: () => (busy.value = booking.id),
            onFinish: () => (busy.value = null),
        },
    );
};

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const statusClass = {
    pending: 'bg-amber-100 text-amber-700',
    accepted: 'bg-emerald-100 text-emerald-700',
    declined: 'bg-rose-100 text-rose-700',
    completed: 'bg-blue-100 text-blue-700',
};
</script>

<template>
    <Head title="Booking requests" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-7xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <PageHeader
                title="Booking requests"
                description="Requests for your gigs, and the ones you sent."
            >
                <div
                    class="inline-flex rounded-full bg-slate-100 p-1 text-sm font-bold dark:bg-neutral-900"
                >
                    <button
                        v-for="option in tabs"
                        :key="option.value"
                        type="button"
                        class="rounded-full px-5 py-2 transition"
                        :class="
                            tab === option.value
                                ? 'bg-white shadow dark:bg-neutral-700'
                                : 'text-slate-500 dark:text-neutral-400'
                        "
                        :aria-pressed="tab === option.value"
                        @click="tab = option.value"
                    >
                        {{ option.label }}
                    </button>
                </div>
            </PageHeader>

            <ul v-if="visible.length" class="space-y-3">
                <li
                    v-for="booking in visible"
                    :key="booking.id"
                    class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-slate-200 p-5 dark:border-neutral-800"
                >
                    <div class="min-w-0 flex-1 basis-64">
                        <Link
                            v-if="booking.gig_id"
                            :href="showGig(booking.gig_id)"
                            class="font-bold hover:text-[#356df1]"
                        >
                            {{ booking.service }}
                        </Link>
                        <p v-else class="font-bold">{{ booking.service }}</p>
                        <p class="text-sm text-slate-500 dark:text-neutral-400">
                            {{ tab === 'received' ? 'From' : 'With' }}
                            {{ booking.person }} · {{ booking.date }}
                            <span v-if="booking.is_past">(date passed)</span>
                        </p>
                        <p
                            v-if="booking.message"
                            class="mt-2 text-sm break-words whitespace-pre-line"
                        >
                            {{ booking.message }}
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span class="font-extrabold">
                            {{ peso.format(booking.price) }}
                            <span class="text-xs font-normal">{{
                                booking.price_type
                            }}</span>
                        </span>
                        <span
                            class="rounded-full px-3 py-1 text-xs font-bold capitalize"
                            :class="statusClass[booking.status]"
                        >
                            {{ booking.status }}
                        </span>
                        <div
                            v-if="
                                tab === 'received' &&
                                booking.status === 'pending'
                            "
                            class="flex gap-2"
                        >
                            <button
                                type="button"
                                class="rounded-md border border-slate-300 px-4 py-2 text-sm font-bold disabled:opacity-50 dark:border-neutral-700"
                                :disabled="busy === booking.id"
                                @click="answer(booking, 'declined')"
                            >
                                Decline
                            </button>
                            <button
                                type="button"
                                class="rounded-md bg-[#356df1] px-4 py-2 text-sm font-bold text-white hover:bg-[#2757cc] disabled:opacity-50"
                                :disabled="busy === booking.id"
                                @click="answer(booking, 'accepted')"
                            >
                                Accept
                            </button>
                        </div>
                        <button
                            v-if="booking.can_complete"
                            type="button"
                            class="rounded-md bg-[#356df1] px-4 py-2 text-sm font-bold text-white hover:bg-[#2757cc] disabled:opacity-50"
                            :disabled="busy === booking.id"
                            @click="markDone(booking)"
                        >
                            Mark as done
                        </button>
                    </div>

                    <div v-if="booking.review" class="w-full border-t pt-4">
                        <p class="flex items-center gap-2 text-sm font-bold">
                            {{
                                tab === 'sent' ? 'Your rating' : 'Their rating'
                            }}
                            <Stars :value="booking.review.rating" />
                        </p>
                        <p
                            v-if="booking.review.comment"
                            class="mt-1 text-sm break-words"
                        >
                            {{ booking.review.comment }}
                        </p>
                    </div>
                    <RatingForm
                        v-else-if="
                            tab === 'sent' && booking.status === 'completed'
                        "
                        :booking-id="booking.id"
                    />
                </li>
            </ul>

            <div
                v-else
                class="flex flex-col items-center rounded-2xl border border-dashed border-slate-300 px-6 py-16 text-center dark:border-neutral-700"
            >
                <CalendarDays
                    class="size-12 text-[#356df1]"
                    aria-hidden="true"
                />
                <p class="mt-4 text-lg font-bold">
                    {{
                        tab === 'received'
                            ? 'No requests for your gigs yet'
                            : "You haven't booked anything yet"
                    }}
                </p>
                <Link
                    :href="browseGigs()"
                    class="mt-6 rounded-md bg-[#356df1] px-6 py-3 text-sm font-bold text-white hover:bg-[#2757cc]"
                >
                    Browse gigs
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
