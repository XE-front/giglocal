<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Star } from 'lucide-vue-next';
import InputError from '@/components/InputError.vue';
import { review } from '@/routes/bookings';

const props = defineProps<{ bookingId: number }>();

const form = useForm({ rating: 0, comment: '' });

const submit = () => {
    form.post(review(props.bookingId).url, { preserveScroll: true });
};
</script>

<template>
    <form class="w-full border-t pt-4" @submit.prevent="submit">
        <fieldset>
            <legend class="text-sm font-bold">How did it go?</legend>
            <div class="mt-1 flex">
                <label
                    v-for="star in 5"
                    :key="star"
                    class="cursor-pointer rounded p-1 has-focus-visible:ring-2 has-focus-visible:ring-[#356df1]"
                >
                    <input
                        v-model="form.rating"
                        type="radio"
                        :name="`rating-${bookingId}`"
                        :value="star"
                        class="sr-only"
                    />
                    <span class="sr-only">{{ star }} out of 5</span>
                    <Star
                        class="size-7"
                        :class="
                            star <= form.rating
                                ? 'fill-amber-400 text-amber-400'
                                : 'text-slate-300 dark:text-neutral-600'
                        "
                        aria-hidden="true"
                    />
                </label>
            </div>
        </fieldset>
        <InputError :message="form.errors.rating" />

        <label :for="`comment-${bookingId}`" class="sr-only">Comment</label>
        <textarea
            :id="`comment-${bookingId}`"
            v-model="form.comment"
            rows="2"
            maxlength="500"
            placeholder="Add a comment (optional). It will be public."
            class="mt-2 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-[#356df1] focus:outline-none"
        />
        <InputError :message="form.errors.comment" />

        <button
            type="submit"
            class="mt-2 rounded-md bg-[#356df1] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#2757cc] disabled:opacity-50"
            :disabled="!form.rating || form.processing"
        >
            {{ form.processing ? 'Sending…' : 'Send review' }}
        </button>
    </form>
</template>
