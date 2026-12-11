<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { BadgeCheck, KeyRound, ShieldCheck } from 'lucide-vue-next';
import { computed } from 'vue';
import ReviewList from '@/components/ReviewList.vue';
import type { Reputation } from '@/components/ReviewList.vue';
import Stars from '@/components/Stars.vue';
import { getInitials } from '@/composables/useInitials';
import AppLayout from '@/layouts/AppLayout.vue';
import { edit as editProfile } from '@/routes/profile';
import { show as showProvider } from '@/routes/providers';
import { show as showTwoFactor } from '@/routes/two-factor';
import { edit as editPassword } from '@/routes/user-password';

const props = defineProps<{ reputation: Reputation }>();

const page = usePage();
const user = computed(() => page.props.auth.user);

const memberSince = computed(() =>
    new Date(user.value.created_at).toLocaleDateString('en-PH', {
        month: 'long',
        year: 'numeric',
    }),
);

const stats = computed(() => [
    {
        label: 'Average rating',
        value: props.reputation.rating?.toFixed(1) ?? '–',
    },
    { label: 'Reviews', value: props.reputation.count },
    { label: 'Jobs completed', value: props.reputation.completed },
]);

const security = [
    {
        title: 'Password',
        text: 'Use a long password you do not use anywhere else.',
        action: 'Change password',
        href: editPassword(),
        icon: KeyRound,
    },
    {
        title: 'Two-factor authentication',
        text: 'Ask for a code from your phone when you log in.',
        action: 'Manage two-factor',
        href: showTwoFactor(),
        icon: ShieldCheck,
    },
];

const card = 'rounded-2xl border border-slate-200 p-5 dark:border-neutral-800';
const outline =
    'rounded-md border border-slate-300 px-4 py-2.5 text-sm font-bold hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800';
</script>

<template>
    <Head title="Profile" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <header
                class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 py-4 dark:border-neutral-800"
            >
                <div class="flex min-w-0 items-center gap-5">
                    <span
                        class="flex size-20 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-[#356df1] to-[#7ea2ff] text-2xl font-bold text-white"
                    >
                        {{ getInitials(user.name) }}
                    </span>
                    <div class="min-w-0">
                        <h1
                            class="text-3xl font-extrabold tracking-tight break-words"
                        >
                            {{ user.name }}
                        </h1>
                        <p class="text-sm text-slate-500">
                            Member since {{ memberSince }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link :href="showProvider(user.id)" :class="outline">
                        View public profile
                    </Link>
                    <Link
                        :href="editProfile()"
                        class="rounded-md bg-[#356df1] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#2757cc]"
                    >
                        Edit profile
                    </Link>
                </div>
            </header>

            <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
                <div class="flex min-w-0 flex-col gap-6">
                    <ul class="grid grid-cols-3 gap-3">
                        <li
                            v-for="stat in stats"
                            :key="stat.label"
                            :class="card"
                        >
                            <p class="text-3xl font-extrabold">
                                {{ stat.value }}
                            </p>
                            <p class="text-sm font-semibold text-slate-500">
                                {{ stat.label }}
                            </p>
                        </li>
                    </ul>

                    <section>
                        <div
                            class="mb-3 flex flex-wrap items-center justify-between gap-2"
                        >
                            <h2 class="text-lg font-bold">
                                Reviews from your customers
                            </h2>
                            <Stars
                                v-if="reputation.rating !== null"
                                :value="reputation.rating"
                            />
                        </div>
                        <ReviewList :reviews="reputation.reviews" />
                    </section>
                </div>

                <aside class="flex flex-col gap-4">
                    <section :class="card">
                        <h2 class="text-lg font-bold">Account</h2>
                        <dl class="mt-3 space-y-3 text-sm">
                            <div>
                                <dt class="text-slate-500">Name</dt>
                                <dd class="font-bold break-words">
                                    {{ user.name }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Email</dt>
                                <dd class="font-bold break-all">
                                    {{ user.email }}
                                </dd>
                                <dd
                                    v-if="user.email_verified_at"
                                    class="mt-1 flex items-center gap-1 text-xs font-bold text-emerald-600"
                                >
                                    <BadgeCheck
                                        class="size-4"
                                        aria-hidden="true"
                                    />
                                    Verified
                                </dd>
                            </div>
                        </dl>
                        <p class="mt-3 text-xs text-slate-500">
                            Your email is not shown on your public profile.
                        </p>
                    </section>

                    <section :class="card">
                        <h2 class="text-lg font-bold">Security</h2>
                        <ul class="mt-3 space-y-4">
                            <li v-for="item in security" :key="item.title">
                                <p
                                    class="flex items-center gap-2 text-sm font-bold"
                                >
                                    <component
                                        :is="item.icon"
                                        class="size-4 text-[#356df1]"
                                        aria-hidden="true"
                                    />
                                    {{ item.title }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ item.text }}
                                </p>
                                <Link
                                    :href="item.href"
                                    class="mt-2 inline-block text-sm font-bold text-[#356df1]"
                                >
                                    {{ item.action }}
                                </Link>
                            </li>
                        </ul>
                    </section>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
