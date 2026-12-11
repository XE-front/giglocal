<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import GigForm from '@/components/GigForm.vue';
import type { EditableGig } from '@/components/GigForm.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';

defineProps<{
    categories: { id: number; name: string }[];
    barangays: { id: number; name: string }[];
    gig: EditableGig;
}>();
</script>

<template>
    <Head title="Edit gig" />

    <AppLayout>
        <div
            class="mx-auto flex w-full max-w-6xl flex-col gap-6 text-slate-900 dark:text-neutral-100"
        >
            <PageHeader
                :title="
                    gig.post_status === 'draft'
                        ? 'Finish your draft'
                        : 'Edit gig'
                "
                description="Fields marked * are required."
            />
            <GigForm
                :key="gig.id"
                :categories="categories"
                :barangays="barangays"
                :gig="gig"
            />
        </div>
    </AppLayout>
</template>
