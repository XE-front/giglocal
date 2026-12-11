<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    CalendarDays,
    Eye,
    FilePen,
    Plus,
    Search,
    Star,
    Store,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { browseGigs, bookingList, dashboard, myGigs } from '@/routes';
import { create as createGig, edit as editGig } from '@/routes/gigs';
import { drafts } from '@/routes/my-gigs';
import type { BreadcrumbItem } from '@/types';

type Props = {
    stats: {
        activeGigs: number;
        drafts: number;
        views: number;
        reviews: number;
    };
    recentGigs: {
        id: number;
        title: string;
        category: string | null;
        price: string | number;
        price_type: string;
        state: 'Active' | 'Paused' | 'Draft' | 'Archived';
    }[];
};

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard() },
];

const page = usePage();
const firstName = computed(() => page.props.auth.user?.name.split(' ')[0]);

const view = ref<'seeker' | 'provider'>('seeker');
const views = [
    { value: 'seeker', label: 'I need help' },
    { value: 'provider', label: 'I offer services' },
] as const;

const statCards = computed(() => [
    { label: 'Active gigs', value: props.stats.activeGigs, icon: Store },
    { label: 'Drafts', value: props.stats.drafts, icon: FilePen },
    { label: 'Gig views', value: props.stats.views, icon: Eye },
    { label: 'Reviews', value: props.stats.reviews, icon: Star },
]);

// Names mirror database/seeders/GigsCategories.php
const popular = [
    'Home Services',
    'Tutoring & Education',
    'Errand & Delivery',
    'Cleaning Services',
    'Tech & IT Services',
    'Beauty & Personal Care',
];

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const stateClass = {
    Active: 'bg-emerald-100 text-emerald-700',
    Paused: 'bg-amber-100 text-amber-700',
    Draft: 'bg-slate-100 text-slate-700',
    Archived: 'bg-slate-100 text-slate-500',
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="mx-auto flex w-full max-w-7xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <section
                class="relative overflow-hidden rounded-2xl bg-neutral-900 text-white"
            >
                <img
                    src="/images/hero.jpg"
                    alt=""
                    class="absolute inset-0 size-full object-cover opacity-40"
                />
                <div
                    class="relative flex flex-col items-start justify-between gap-6 p-6 sm:p-10 md:flex-row md:items-end"
                >
                    <div>
                        <h1
                            class="text-3xl font-extrabold tracking-tight sm:text-4xl"
                        >
                            Hi, {{ firstName }}
                        </h1>
                        <p class="mt-2 text-slate-200">
                            What would you like to do today?
                        </p>
                    </div>
                    <div
                        class="inline-flex rounded-full bg-white/15 p-1 text-sm font-bold backdrop-blur"
                    >
                        <button
                            v-for="option in views"
                            :key="option.value"
                            type="button"
                            class="rounded-full px-4 py-2 transition"
                            :class="
                                view === option.value
                                    ? 'bg-white text-slate-900'
                                    : 'text-white hover:bg-white/10'
                            "
                            :aria-pressed="view === option.value"
                            @click="view = option.value"
                        >
                            {{ option.label }}
                        </button>
                    </div>
                </div>
            </section>

            <template v-if="view === 'seeker'">
                <section class="grid gap-4 md:grid-cols-2">
                    <Link
                        :href="browseGigs()"
                        class="group rounded-2xl border border-slate-200 p-6 transition hover:shadow-lg dark:border-neutral-800"
                    >
                        <Search
                            class="size-8 text-[#356df1]"
                            aria-hidden="true"
                        />
                        <h2
                            class="mt-4 flex items-center gap-2 text-xl font-bold"
                        >
                            Find a service
                            <ArrowRight
                                class="size-5 transition group-hover:translate-x-1"
                                aria-hidden="true"
                            />
                        </h2>
                        <p class="mt-1 text-slate-500 dark:text-neutral-400">
                            Browse gigs offered near you.
                        </p>
                    </Link>
                    <Link
                        :href="bookingList()"
                        class="group rounded-2xl border border-slate-200 p-6 transition hover:shadow-lg dark:border-neutral-800"
                    >
                        <CalendarDays
                            class="size-8 text-[#356df1]"
                            aria-hidden="true"
                        />
                        <h2
                            class="mt-4 flex items-center gap-2 text-xl font-bold"
                        >
                            Booking requests
                            <ArrowRight
                                class="size-5 transition group-hover:translate-x-1"
                                aria-hidden="true"
                            />
                        </h2>
                        <p class="mt-1 text-slate-500 dark:text-neutral-400">
                            See requests you sent and received.
                        </p>
                    </Link>
                </section>

                <section
                    class="rounded-2xl border border-slate-200 p-6 dark:border-neutral-800"
                >
                    <h2 class="text-lg font-bold">Popular categories</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <Link
                            v-for="category in popular"
                            :key="category"
                            :href="browseGigs({ query: { category } })"
                            class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold hover:border-[#356df1] hover:text-[#356df1] dark:border-neutral-800"
                        >
                            {{ category }}
                        </Link>
                    </div>
                </section>
            </template>

            <template v-else>
                <ul class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    <li
                        v-for="stat in statCards"
                        :key="stat.label"
                        class="rounded-2xl border border-slate-200 p-5 dark:border-neutral-800"
                    >
                        <component
                            :is="stat.icon"
                            class="size-6 text-[#356df1]"
                            aria-hidden="true"
                        />
                        <p class="mt-3 text-3xl font-extrabold">
                            {{ stat.value }}
                        </p>
                        <p
                            class="text-sm font-semibold text-slate-500 dark:text-neutral-400"
                        >
                            {{ stat.label }}
                        </p>
                    </li>
                </ul>

                <section
                    class="rounded-2xl border border-slate-200 p-6 dark:border-neutral-800"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-3"
                    >
                        <h2 class="text-lg font-bold">Your latest gigs</h2>
                        <Link
                            :href="createGig()"
                            class="flex items-center gap-2 rounded-md bg-[#356df1] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#2757cc]"
                        >
                            <Plus class="size-4" aria-hidden="true" />
                            Add a gig
                        </Link>
                    </div>

                    <p
                        v-if="recentGigs.length === 0"
                        class="py-10 text-center text-slate-500 dark:text-neutral-400"
                    >
                        You have no gigs yet. Add your first one so neighbors
                        can find you.
                    </p>
                    <ul
                        v-else
                        class="mt-4 divide-y divide-slate-200 dark:divide-neutral-800"
                    >
                        <li v-for="gig in recentGigs" :key="gig.id">
                            <Link
                                :href="editGig(gig.id)"
                                class="flex items-center justify-between gap-4 py-4 hover:text-[#356df1]"
                            >
                                <span class="min-w-0">
                                    <span class="block truncate font-bold">{{
                                        gig.title
                                    }}</span>
                                    <span
                                        class="block text-sm text-slate-500 dark:text-neutral-400"
                                    >
                                        {{ gig.category }} ·
                                        {{ peso.format(Number(gig.price)) }}
                                        {{ gig.price_type }}
                                    </span>
                                </span>
                                <span
                                    class="shrink-0 rounded-full px-3 py-1 text-xs font-bold"
                                    :class="stateClass[gig.state]"
                                >
                                    {{ gig.state }}
                                </span>
                            </Link>
                        </li>
                    </ul>

                    <div
                        class="mt-4 flex gap-6 text-sm font-bold text-[#356df1]"
                    >
                        <Link :href="myGigs()">All my gigs</Link>
                        <Link :href="drafts()">Drafts</Link>
                    </div>
                </section>
            </template>
        </div>
    </AppLayout>
</template>
