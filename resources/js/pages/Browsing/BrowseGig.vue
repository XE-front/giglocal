<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import GigCard from '@/components/GigCard.vue';
import type { GigCardData as Gig } from '@/components/GigCard.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps<{
    gigs: Gig[];
    categories: string[];
    barangays: string[];
    initialCategory: string;
}>();

const search = ref('');
const category = ref(
    props.categories.includes(props.initialCategory)
        ? props.initialCategory
        : '',
);
const barangay = ref('');
const maxPrice = ref<number | ''>('');

const filtered = computed(() => {
    const q = search.value.trim().toLowerCase();

    return props.gigs.filter(
        (gig) =>
            (!q ||
                [gig.title, gig.description, gig.provider].some((text) =>
                    text.toLowerCase().includes(q),
                )) &&
            (!category.value || gig.category === category.value) &&
            (!barangay.value || gig.barangay === barangay.value) &&
            (maxPrice.value === '' || gig.price <= maxPrice.value),
    );
});

const hasFilters = computed(
    () =>
        !!(
            search.value ||
            category.value ||
            barangay.value ||
            maxPrice.value !== ''
        ),
);

const clearFilters = () => {
    search.value = '';
    category.value = '';
    barangay.value = '';
    maxPrice.value = '';
};

const field =
    'h-11 w-full rounded-md border border-slate-200 bg-white px-3 text-sm focus:border-[#356df1] focus:ring-2 focus:ring-[#356df1]/20 focus:outline-none dark:border-neutral-700 dark:bg-neutral-900';
</script>

<template>
    <Head title="Browse gigs" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-7xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <PageHeader
                title="Browse gigs"
                description="Find help offered by people around General Santos City."
            />

            <section
                class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]"
            >
                <label class="relative">
                    <span class="sr-only">Search</span>
                    <Search
                        class="pointer-events-none absolute top-3.5 left-3 size-4 text-slate-400"
                        aria-hidden="true"
                    />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Search gigs or providers"
                        :class="field"
                        class="pl-9"
                    />
                </label>
                <select v-model="category" :class="field" aria-label="Category">
                    <option value="">All categories</option>
                    <option
                        v-for="name in categories"
                        :key="name"
                        :value="name"
                    >
                        {{ name }}
                    </option>
                </select>
                <select v-model="barangay" :class="field" aria-label="Barangay">
                    <option value="">All barangays</option>
                    <option v-for="name in barangays" :key="name" :value="name">
                        {{ name }}
                    </option>
                </select>
                <input
                    v-model.number="maxPrice"
                    type="number"
                    min="0"
                    placeholder="Max price (₱)"
                    aria-label="Maximum price in pesos"
                    :class="field"
                />
            </section>

            <div
                class="flex items-center justify-between text-sm text-slate-500 dark:text-neutral-400"
            >
                <p>
                    {{ filtered.length }}
                    {{ filtered.length === 1 ? 'gig' : 'gigs' }}
                </p>
                <button
                    v-if="hasFilters"
                    type="button"
                    class="font-bold text-[#356df1]"
                    @click="clearFilters"
                >
                    Clear filters
                </button>
            </div>

            <ul
                v-if="filtered.length"
                class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
            >
                <li v-for="gig in filtered" :key="gig.id">
                    <GigCard :gig="gig" />
                </li>
            </ul>

            <div
                v-else
                class="rounded-2xl border border-dashed border-slate-300 p-12 text-center dark:border-neutral-700"
            >
                <p class="font-bold">
                    {{
                        gigs.length
                            ? 'No gigs match your filters'
                            : 'No gigs posted yet'
                    }}
                </p>
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                    {{
                        gigs.length
                            ? 'Try another category or barangay.'
                            : 'Check back soon, or post the first one from My gigs.'
                    }}
                </p>
            </div>
        </div>
    </AppLayout>
</template>
