<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import GigForm from '@/components/GigForm.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{
    categories: { id: number; name: string }[];
    barangays: { id: number; name: string }[];
}>();
</script>

<template>
    <Head title="Add a gig" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <PageHeader
                title="Add a gig"
                description="Tell your neighbors what you offer. Fields marked * are required."
            />
            <GigForm :categories="categories" :barangays="barangays" />
        </div>
    </AppLayout>
</template>
