<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pause, Pencil, Play, Plus, Search, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import GigImage from '@/components/GigImage.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    create as createGig,
    destroy,
    edit as editGig,
    status as gigStatus,
} from '@/routes/gigs';
import { drafts } from '@/routes/my-gigs';

type Gig = {
    id: number;
    title: string;
    category: string | null;
    barangay: string | null;
    price: string | number;
    price_type: string;
    status: 'active' | 'paused';
    archived: boolean;
    created_at: string;
    image_url: string | null;
};

const props = defineProps<{ gigs: Gig[] }>();

const search = ref('');
const filter = ref<'all' | Gig['status']>('all');
const filters = [
    { value: 'all', label: 'All' },
    { value: 'active', label: 'Active' },
    { value: 'paused', label: 'Paused' },
] as const;

const filtered = computed(() => {
    const q = search.value.trim().toLowerCase();

    return props.gigs.filter(
        (gig) =>
            (filter.value === 'all' || gig.status === filter.value) &&
            (!q ||
                gig.title.toLowerCase().includes(q) ||
                (gig.category ?? '').toLowerCase().includes(q)),
    );
});

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

const toggleStatus = (gig: Gig) => {
    router.patch(gigStatus(gig.id).url, {}, { preserveScroll: true });
};

const deleteGig = (gig: Gig) => {
    if (!confirm(`Delete "${gig.title}"? This cannot be undone.`)) return;

    router.delete(destroy(gig.id).url, { preserveScroll: true });
};

const action =
    'inline-flex items-center gap-1.5 rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800';
</script>

<template>
    <Head title="My gigs" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-7xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <PageHeader
                title="My gigs"
                description="Manage the services you offer."
            >
                <div class="flex gap-3">
                    <Link
                        :href="drafts()"
                        class="rounded-md border border-slate-300 px-5 py-3 text-sm font-bold hover:bg-slate-50 dark:border-neutral-700 dark:hover:bg-neutral-800"
                    >
                        Drafts
                    </Link>
                    <Link
                        :href="createGig()"
                        class="inline-flex items-center gap-2 rounded-md bg-[#356df1] px-5 py-3 text-sm font-bold text-white hover:bg-[#2757cc]"
                    >
                        <Plus class="size-4" aria-hidden="true" />
                        Add a gig
                    </Link>
                </div>
            </PageHeader>

            <section
                class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"
            >
                <div
                    class="inline-flex self-start rounded-full bg-slate-100 p-1 text-sm font-bold dark:bg-neutral-900"
                >
                    <button
                        v-for="option in filters"
                        :key="option.value"
                        type="button"
                        class="rounded-full px-4 py-2"
                        :class="
                            filter === option.value
                                ? 'bg-white shadow dark:bg-neutral-700'
                                : 'text-slate-500'
                        "
                        :aria-pressed="filter === option.value"
                        @click="filter = option.value"
                    >
                        {{ option.label }}
                    </button>
                </div>
                <label class="relative sm:w-72">
                    <span class="sr-only">Search your gigs</span>
                    <Search
                        class="pointer-events-none absolute top-3.5 left-3 size-4 text-slate-400"
                        aria-hidden="true"
                    />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search by title or category"
                        class="h-11 w-full rounded-md border border-slate-200 bg-white pr-3 pl-9 text-sm focus:border-[#356df1] focus:ring-2 focus:ring-[#356df1]/20 focus:outline-none dark:border-neutral-700 dark:bg-neutral-900"
                    />
                </label>
            </section>

            <ul v-if="filtered.length" class="space-y-3">
                <li
                    v-for="gig in filtered"
                    :key="gig.id"
                    class="flex flex-col gap-4 rounded-2xl border border-slate-200 p-4 md:flex-row md:items-center dark:border-neutral-800"
                >
                    <GigImage
                        :src="gig.image_url"
                        :category="gig.category"
                        class="h-40 w-full shrink-0 rounded-xl md:size-24"
                    />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-lg font-bold">
                                {{ gig.title }}
                            </h2>
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-bold"
                                :class="
                                    gig.status === 'active'
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-amber-100 text-amber-700'
                                "
                            >
                                {{
                                    gig.status === 'active'
                                        ? 'Active'
                                        : 'Paused'
                                }}
                            </span>
                            <span
                                v-if="gig.archived"
                                class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600"
                            >
                                Archived
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 dark:text-neutral-400">
                            {{
                                [
                                    gig.category,
                                    gig.barangay,
                                    `Created ${gig.created_at}`,
                                ]
                                    .filter(Boolean)
                                    .join(' · ')
                            }}
                        </p>
                        <p class="mt-1 font-extrabold">
                            {{ peso.format(Number(gig.price)) }}
                            <span
                                class="text-sm font-semibold text-slate-500 dark:text-neutral-400"
                                >{{ gig.price_type }}</span
                            >
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            :class="action"
                            @click="toggleStatus(gig)"
                        >
                            <Pause
                                v-if="gig.status === 'active'"
                                class="size-4"
                                aria-hidden="true"
                            />
                            <Play v-else class="size-4" aria-hidden="true" />
                            {{ gig.status === 'active' ? 'Pause' : 'Activate' }}
                        </button>
                        <Link :href="editGig(gig.id)" :class="action">
                            <Pencil class="size-4" aria-hidden="true" />
                            Edit
                        </Link>
                        <button
                            type="button"
                            :class="action"
                            class="text-rose-600"
                            @click="deleteGig(gig)"
                        >
                            <Trash2 class="size-4" aria-hidden="true" />
                            Delete
                        </button>
                    </div>
                </li>
            </ul>

            <div
                v-else
                class="rounded-2xl border border-dashed border-slate-300 p-12 text-center dark:border-neutral-700"
            >
                <p class="font-bold">
                    {{ gigs.length ? 'No gigs match' : 'You have no gigs yet' }}
                </p>
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                    {{
                        gigs.length
                            ? 'Try another filter or search.'
                            : 'Add your first gig so neighbors can find you.'
                    }}
                </p>
            </div>
        </div>
    </AppLayout>
</template>
