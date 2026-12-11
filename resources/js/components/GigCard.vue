<script lang="ts">
export type GigCardData = {
    id: number;
    title: string;
    description: string;
    category: string | null;
    provider: string;
    barangay: string | null;
    price: number;
    price_type: string;
    rating: number;
    reviews: number;
    image_url: string | null;
    is_own: boolean;
};
</script>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { MapPin, Star } from 'lucide-vue-next';
import GigImage from '@/components/GigImage.vue';
import { show } from '@/routes/gigs';

defineProps<{ gig: GigCardData }>();

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});
</script>

<template>
    <Link
        :href="show(gig.id)"
        class="flex h-full w-full flex-col overflow-hidden rounded-2xl border border-slate-200 text-left transition hover:-translate-y-1 hover:shadow-xl dark:border-neutral-800"
    >
        <GigImage
            :src="gig.image_url"
            :category="gig.category"
            class="h-40 w-full"
        />
        <span class="flex flex-1 flex-col p-5">
            <span class="text-xs font-bold text-[#356df1]">{{
                gig.category
            }}</span>
            <span class="mt-1 text-lg font-bold">{{ gig.title }}</span>
            <span
                class="mt-1 flex flex-wrap items-center gap-x-2 text-sm text-slate-500 dark:text-neutral-400"
            >
                by {{ gig.is_own ? 'you' : gig.provider }}
                <span v-if="gig.reviews" class="flex items-center gap-1">
                    <Star
                        class="size-3.5 fill-amber-400 text-amber-400"
                        aria-hidden="true"
                    />
                    {{ gig.rating.toFixed(1) }} ({{ gig.reviews }})
                </span>
            </span>
            <span
                class="mt-3 line-clamp-2 text-sm text-slate-600 dark:text-neutral-300"
                >{{ gig.description }}</span
            >
            <span class="mt-auto flex items-end justify-between gap-3 pt-4">
                <span
                    class="flex items-center gap-1 text-sm text-slate-500 dark:text-neutral-400"
                >
                    <MapPin class="size-4" aria-hidden="true" />
                    {{ gig.barangay ?? 'Not specified' }}
                </span>
                <span class="text-right">
                    <span class="block font-extrabold">{{
                        peso.format(gig.price)
                    }}</span>
                    <span
                        class="block text-xs text-slate-500 dark:text-neutral-400"
                        >{{ gig.price_type }}</span
                    >
                </span>
            </span>
        </span>
    </Link>
</template>
