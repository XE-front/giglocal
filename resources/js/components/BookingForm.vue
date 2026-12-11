<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import Calendar from '@/components/Calendar.vue';
import InputError from '@/components/InputError.vue';
import { store } from '@/routes/bookings';

const props = defineProps<{ gigId: number; earliest: string }>();

const form = useForm({ date: '', message: '' });

const submit = () => {
    form.post(store(props.gigId).url, { preserveScroll: true });
};
</script>

<template>
    <form class="flex flex-col gap-3 border-t pt-4" @submit.prevent="submit">
        <p class="text-sm font-bold">Pick a date</p>
        <Calendar
            v-model="form.date"
            :min="earliest"
            label="Booking date"
            class="self-center"
        />
        <InputError :message="form.errors.date" />

        <label for="booking-message" class="text-sm font-bold">
            Message (optional)
        </label>
        <textarea
            id="booking-message"
            v-model="form.message"
            rows="3"
            maxlength="500"
            placeholder="What you need, a preferred time, and how to reach you."
            class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-[#356df1] focus:outline-none"
        />
        <InputError :message="form.errors.message" />

        <button
            type="submit"
            class="rounded-md bg-[#356df1] py-3 text-sm font-bold text-white hover:bg-[#2757cc] disabled:opacity-50"
            :disabled="!form.date || form.processing"
        >
            {{ form.processing ? 'Sending…' : 'Send booking request' }}
        </button>
    </form>
</template>
