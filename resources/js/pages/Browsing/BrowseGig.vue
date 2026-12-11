<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { MapPin, Search, Star } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import BookingForm from '@/components/BookingForm.vue';
import GigImage from '@/components/GigImage.vue';
import PageHeader from '@/components/PageHeader.vue';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { bookingList } from '@/routes';
import { edit as editGig } from '@/routes/gigs';

type Gig = {
    id: number;
    title: string;
    description: string;
    category: string | null;
    provider: string;
    barangay: string | null;
    price: number;
    price_type: string;
    availability: string;
    earliest_date: string;
    requested: boolean;
    rating: number;
    reviews: number;
    image_url: string | null;
    is_own: boolean;
};

const props = defineProps<{
    gigs: Gig[];
    categories: string[];
    barangays: string[];
    initialCategory: string;
}>();

const search = ref('');
const category = ref(props.categories.includes(props.initialCategory) ? props.initialCategory : '');
const barangay = ref('');
const maxPrice = ref<number | ''>('');
const selected = ref<Gig | null>(null);

const filtered = computed(() => {
    const q = search.value.trim().toLowerCase();

    return props.gigs.filter(
        (gig) =>
            (!q || [gig.title, gig.description, gig.provider].some((text) => text.toLowerCase().includes(q))) &&
            (!category.value || gig.category === category.value) &&
            (!barangay.value || gig.barangay === barangay.value) &&
            (maxPrice.value === '' || gig.price <= maxPrice.value),
    );
});

const hasFilters = computed(() => !!(search.value || category.value || barangay.value || maxPrice.value !== ''));

const clearFilters = () => {
    search.value = '';
    category.value = '';
    barangay.value = '';
    maxPrice.value = '';
};

const peso = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });

const field =
    'h-11 w-full rounded-md border border-slate-200 bg-white px-3 text-sm focus:border-[#356df1] focus:ring-2 focus:ring-[#356df1]/20 focus:outline-none dark:border-neutral-700 dark:bg-neutral-900';
</script>

<template>
    <Head title="Browse gigs" />

    <AppLayout>
        <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 text-slate-900 dark:text-neutral-100">
            <PageHeader title="Browse gigs" description="Find help offered by people around General Santos City." />

            <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr]">
                <label class="relative">
                    <span class="sr-only">Search</span>
                    <Search class="pointer-events-none absolute top-3.5 left-3 size-4 text-slate-400" aria-hidden="true" />
                    <input v-model="search" type="search" placeholder="Search gigs or providers" :class="field" class="pl-9" />
                </label>
                <select v-model="category" :class="field" aria-label="Category">
                    <option value="">All categories</option>
                    <option v-for="name in categories" :key="name" :value="name">{{ name }}</option>
                </select>
                <select v-model="barangay" :class="field" aria-label="Barangay">
                    <option value="">All barangays</option>
                    <option v-for="name in barangays" :key="name" :value="name">{{ name }}</option>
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

            <div class="flex items-center justify-between text-sm text-slate-500 dark:text-neutral-400">
                <p>{{ filtered.length }} {{ filtered.length === 1 ? 'gig' : 'gigs' }}</p>
                <button v-if="hasFilters" type="button" class="font-bold text-[#356df1]" @click="clearFilters">Clear filters</button>
            </div>

            <ul v-if="filtered.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="gig in filtered" :key="gig.id">
                    <button
                        type="button"
                        class="flex h-full w-full flex-col overflow-hidden rounded-2xl border border-slate-200 text-left transition hover:-translate-y-1 hover:shadow-xl dark:border-neutral-800"
                        @click="selected = gig"
                    >
                        <GigImage :src="gig.image_url" :category="gig.category" class="h-40 w-full" />
                        <span class="flex flex-1 flex-col p-5">
                            <span class="text-xs font-bold text-[#356df1]">{{ gig.category }}</span>
                            <span class="mt-1 text-lg font-bold">{{ gig.title }}</span>
                            <span class="mt-1 text-sm text-slate-500 dark:text-neutral-400">by {{ gig.is_own ? 'you' : gig.provider }}</span>
                            <span class="mt-3 line-clamp-2 text-sm text-slate-600 dark:text-neutral-300">{{ gig.description }}</span>
                            <span class="mt-auto flex items-end justify-between gap-3 pt-4">
                                <span class="flex items-center gap-1 text-sm text-slate-500 dark:text-neutral-400">
                                    <MapPin class="size-4" aria-hidden="true" />
                                    {{ gig.barangay ?? 'Not specified' }}
                                </span>
                                <span class="text-right">
                                    <span class="block font-extrabold">{{ peso.format(gig.price) }}</span>
                                    <span class="block text-xs text-slate-500 dark:text-neutral-400">{{ gig.price_type }}</span>
                                </span>
                            </span>
                        </span>
                    </button>
                </li>
            </ul>

            <div v-else class="rounded-2xl border border-dashed border-slate-300 p-12 text-center dark:border-neutral-700">
                <p class="font-bold">{{ gigs.length ? 'No gigs match your filters' : 'No gigs posted yet' }}</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-neutral-400">
                    {{ gigs.length ? 'Try another category or barangay.' : 'Check back soon, or post the first one from My gigs.' }}
                </p>
            </div>
        </div>

        <Dialog :open="selected !== null" @update:open="(open: boolean) => !open && (selected = null)">
            <DialogContent v-if="selected" class="max-h-[90vh] overflow-y-auto">
                <DialogHeader>
                    <DialogTitle>{{ selected.title }}</DialogTitle>
                    <DialogDescription>{{ selected.category }} · by {{ selected.provider }}</DialogDescription>
                </DialogHeader>
                <p class="text-sm whitespace-pre-line">{{ selected.description }}</p>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-muted-foreground">Price</dt>
                        <dd class="font-bold">{{ peso.format(selected.price) }} {{ selected.price_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Barangay</dt>
                        <dd class="font-bold">{{ selected.barangay ?? 'Not specified' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Availability</dt>
                        <dd class="font-bold">{{ selected.availability }}</dd>
                    </div>
                    <div v-if="selected.reviews">
                        <dt class="text-muted-foreground">Rating</dt>
                        <dd class="flex items-center gap-1 font-bold">
                            <Star class="size-4 fill-amber-400 text-amber-400" aria-hidden="true" />
                            {{ selected.rating.toFixed(1) }} ({{ selected.reviews }})
                        </dd>
                    </div>
                </dl>
                <Link
                    v-if="selected.is_own"
                    :href="editGig(selected.id)"
                    class="rounded-md bg-[#356df1] py-3 text-center text-sm font-bold text-white"
                >
                    Edit your gig
                </Link>
                <p v-else-if="selected.requested" class="rounded-md bg-muted p-3 text-center text-sm text-muted-foreground">
                    You sent a request for this gig.
                    <Link :href="bookingList()" class="font-bold text-[#356df1]">See its status</Link>
                </p>
                <BookingForm v-else :key="selected.id" :gig-id="selected.id" :earliest="selected.earliest_date" />
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
