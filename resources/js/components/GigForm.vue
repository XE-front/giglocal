<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { ImagePlus, MapPin, X } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref } from 'vue';
import Calendar from '@/components/Calendar.vue';
import GigImage from '@/components/GigImage.vue';
import InputError from '@/components/InputError.vue';
import { myGigs } from '@/routes';
import { store, update } from '@/routes/gigs';
import { draft as storeDraft } from '@/routes/gigs/store';
import { draft as updateDraft } from '@/routes/gigs/update';

export type EditableGig = {
    id: number;
    title: string;
    category_id: number;
    description: string;
    street: string | null;
    barangay: string | null;
    price: string | number;
    price_type: string;
    availability: string | null;
    status: 'active' | 'inactive';
    post_status: string;
    image_url: string | null;
};

const props = defineProps<{
    categories: { id: number; name: string }[];
    barangays: { id: number; name: string }[];
    // Leave out to create a new gig.
    gig?: EditableGig;
}>();

const isDraft = props.gig?.post_status === 'draft';
const isPublished = !!props.gig && !isDraft;

const priceTypes = ['per hour', 'per day', 'per project'] as const;

const form = useForm({
    title: props.gig?.title ?? '',
    category_id: (props.gig?.category_id ?? '') as number | '',
    description: props.gig?.description ?? '',
    street: props.gig?.street ?? '',
    barangay: props.gig?.barangay ?? '',
    price: (props.gig ? Number(props.gig.price) : '') as number | '',
    price_type: props.gig?.price_type ?? 'per hour',
    availability: props.gig?.availability ?? '',
    status: props.gig?.status ?? 'active',
    image: null as File | null,
    post_status: props.gig?.post_status ?? 'posted',
});

const options = { forceFormData: true, preserveScroll: 'errors' } as const;

const submit = () => {
    if (startsLater.value && !form.availability) {
        form.setError('availability', 'Pick a start date.');
        return;
    }

    // Publishing a new gig or a draft posts it; other gigs keep their state.
    if (!isPublished) form.post_status = 'posted';
    form.post(props.gig ? update(props.gig.id).url : store().url, options);
};

const saveDraft = () => {
    form.post_status = 'draft';
    form.post(
        props.gig ? updateDraft(props.gig.id).url : storeDraft().url,
        options,
    );
};

// Photo picker with a local preview. 2 MB matches the server rule.
const fileInput = ref<HTMLInputElement | null>(null);
const previewUrl = ref<string | null>(null);
const dragging = ref(false);

const setImage = (file: File | null) => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = null;
    form.image = null;
    form.clearErrors('image');
    if (fileInput.value) fileInput.value.value = '';

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        form.setError('image', 'Choose an image file, such as a JPG or PNG.');
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        form.setError(
            'image',
            'That photo is over 2 MB. Choose a smaller one.',
        );
        return;
    }

    form.image = file;
    previewUrl.value = URL.createObjectURL(file);
};

const onPick = (event: Event) => {
    setImage((event.target as HTMLInputElement).files?.[0] ?? null);
};

const onDrop = (event: DragEvent) => {
    dragging.value = false;
    setImage(event.dataTransfer?.files?.[0] ?? null);
};

onBeforeUnmount(() => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
});

const categoryName = computed(
    () =>
        props.categories.find((category) => category.id === form.category_id)
            ?.name,
);

const peso = new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
});

// A start date only matters when it is still ahead. Otherwise the gig is
// simply available now.
const day = 24 * 60 * 60 * 1000;
const today = new Date().toLocaleDateString('en-CA');
const tomorrow = new Date(Date.now() + day).toLocaleDateString('en-CA');
const startsLater = ref(form.availability > today);
if (!startsLater.value) form.availability = '';

const setStartsLater = (later: boolean) => {
    startsLater.value = later;
    if (!later) form.availability = '';
};

const field =
    'mt-1.5 w-full rounded-md border border-slate-200 bg-white px-3 py-2.5 text-sm focus:border-[#356df1] focus:ring-2 focus:ring-[#356df1]/20 focus:outline-none dark:border-neutral-700 dark:bg-neutral-900';
const card =
    'rounded-2xl border border-slate-200 p-5 sm:p-6 dark:border-neutral-800';
const hint = 'mt-1.5 text-xs text-slate-500 dark:text-neutral-400';
</script>

<template>
    <form
        class="grid items-start gap-6 lg:grid-cols-[1fr_20rem]"
        @submit.prevent="submit"
    >
        <div class="flex flex-col gap-6">
            <p
                v-if="form.hasErrors"
                role="alert"
                class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300"
            >
                Please check the highlighted fields below.
            </p>

            <section :class="card">
                <h2 class="text-lg font-bold">About your service</h2>
                <div class="mt-4 grid gap-5">
                    <div>
                        <label for="title" class="text-sm font-semibold"
                            >Gig title *</label
                        >
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            maxlength="255"
                            required
                            placeholder="e.g. House cleaning for a 2-bedroom home"
                            :class="field"
                        />
                        <InputError :message="form.errors.title" class="mt-1" />
                    </div>
                    <div>
                        <label for="category" class="text-sm font-semibold"
                            >Category *</label
                        >
                        <select
                            id="category"
                            v-model="form.category_id"
                            required
                            :class="field"
                        >
                            <option value="" disabled>Select a category</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.id"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.category_id"
                            class="mt-1"
                        />
                    </div>
                    <div>
                        <label for="description" class="text-sm font-semibold"
                            >Description *</label
                        >
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="5"
                            required
                            placeholder="What is included, how long it takes, and what the customer should prepare."
                            :class="field"
                        />
                        <InputError
                            :message="form.errors.description"
                            class="mt-1"
                        />
                    </div>
                </div>
            </section>

            <section :class="card">
                <h2 class="text-lg font-bold">Price and schedule</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="text-sm font-semibold"
                            >Price *</label
                        >
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute top-4 left-3 text-sm text-slate-500"
                                >₱</span
                            >
                            <input
                                id="price"
                                v-model.number="form.price"
                                type="number"
                                min="0"
                                step="0.01"
                                required
                                placeholder="0.00"
                                :class="field"
                                class="pl-8"
                            />
                        </div>
                        <InputError :message="form.errors.price" class="mt-1" />
                    </div>
                    <fieldset>
                        <legend class="text-sm font-semibold">Charged *</legend>
                        <div
                            class="mt-1.5 grid grid-cols-3 gap-1 rounded-md bg-slate-100 p-1 dark:bg-neutral-900"
                        >
                            <label
                                v-for="type in priceTypes"
                                :key="type"
                                class="cursor-pointer rounded px-1 py-1.5 text-center text-xs font-semibold has-focus-visible:ring-2 has-focus-visible:ring-[#356df1]"
                                :class="
                                    form.price_type === type
                                        ? 'bg-white shadow dark:bg-neutral-700'
                                        : 'text-slate-500 dark:text-neutral-400'
                                "
                            >
                                <input
                                    v-model="form.price_type"
                                    type="radio"
                                    name="price_type"
                                    :value="type"
                                    class="sr-only"
                                />
                                {{ type }}
                            </label>
                        </div>
                        <InputError
                            :message="form.errors.price_type"
                            class="mt-1"
                        />
                    </fieldset>
                    <fieldset class="sm:col-span-2">
                        <legend class="text-sm font-semibold">
                            When can you start?
                        </legend>
                        <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
                            <label class="flex items-center gap-2 text-sm">
                                <input
                                    type="radio"
                                    name="start"
                                    class="accent-[#356df1]"
                                    :checked="!startsLater"
                                    @change="setStartsLater(false)"
                                />
                                I'm available now
                            </label>
                            <label class="flex items-center gap-2 text-sm">
                                <input
                                    type="radio"
                                    name="start"
                                    class="accent-[#356df1]"
                                    :checked="startsLater"
                                    @change="setStartsLater(true)"
                                />
                                From a later date
                            </label>
                        </div>
                        <Calendar
                            v-if="startsLater"
                            v-model="form.availability"
                            :min="tomorrow"
                            label="Start date"
                            class="mt-3"
                        />
                        <InputError
                            :message="form.errors.availability"
                            class="mt-1"
                        />
                    </fieldset>
                </div>
            </section>

            <section v-if="isPublished" :class="card">
                <h2 class="text-lg font-bold">Visibility</h2>
                <label for="status" class="sr-only">Status</label>
                <select id="status" v-model="form.status" :class="field">
                    <option value="active">Active: customers can see it</option>
                    <option value="inactive">
                        Paused: hidden from Browse gigs
                    </option>
                </select>
                <InputError :message="form.errors.status" class="mt-1" />
            </section>

            <section :class="card">
                <h2 class="text-lg font-bold">Location</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="barangay" class="text-sm font-semibold"
                            >Barangay</label
                        >
                        <select
                            id="barangay"
                            v-model="form.barangay"
                            :class="field"
                        >
                            <option value="">Select a barangay</option>
                            <option
                                v-for="barangay in barangays"
                                :key="barangay.id"
                                :value="barangay.name"
                            >
                                {{ barangay.name }}
                            </option>
                        </select>
                        <p :class="hint">Helps nearby customers find you.</p>
                        <InputError
                            :message="form.errors.barangay"
                            class="mt-1"
                        />
                    </div>
                    <div>
                        <label for="street" class="text-sm font-semibold"
                            >Street</label
                        >
                        <input
                            id="street"
                            v-model="form.street"
                            type="text"
                            maxlength="255"
                            :class="field"
                        />
                        <p :class="hint">Not shown on Browse gigs.</p>
                        <InputError
                            :message="form.errors.street"
                            class="mt-1"
                        />
                    </div>
                </div>
            </section>

            <section :class="card">
                <h2 class="text-lg font-bold">Cover photo</h2>
                <label
                    class="mt-4 flex cursor-pointer flex-col items-center rounded-xl border-2 border-dashed px-4 py-8 text-center has-focus-visible:ring-2 has-focus-visible:ring-[#356df1]"
                    :class="
                        dragging
                            ? 'border-[#356df1] bg-blue-50 dark:bg-neutral-900'
                            : 'border-slate-300 dark:border-neutral-700'
                    "
                    @dragover.prevent="dragging = true"
                    @dragleave="dragging = false"
                    @drop.prevent="onDrop"
                >
                    <ImagePlus
                        class="size-8 text-[#356df1]"
                        aria-hidden="true"
                    />
                    <span class="mt-2 text-sm font-semibold">
                        {{
                            form.image
                                ? form.image.name
                                : gig?.image_url
                                  ? 'Drop a new photo to replace the current one'
                                  : 'Drop a photo here, or click to choose'
                        }}
                    </span>
                    <span :class="hint">Optional. JPG or PNG, up to 2 MB.</span>
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/*"
                        class="sr-only"
                        @change="onPick"
                    />
                </label>
                <button
                    v-if="form.image"
                    type="button"
                    class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-rose-600"
                    @click="setImage(null)"
                >
                    <X class="size-4" aria-hidden="true" />
                    {{
                        gig?.image_url
                            ? 'Keep the current photo'
                            : 'Remove photo'
                    }}
                </button>
                <InputError :message="form.errors.image" class="mt-2" />
            </section>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-20">
            <div
                class="overflow-hidden rounded-2xl border border-slate-200 dark:border-neutral-800"
            >
                <GigImage
                    :src="previewUrl ?? gig?.image_url"
                    :category="categoryName"
                    class="h-40 w-full"
                />
                <div class="p-5">
                    <p class="text-xs font-bold text-[#356df1]">
                        {{ categoryName ?? 'Category' }}
                    </p>
                    <p class="mt-1 text-lg font-bold break-words">
                        {{ form.title || 'Your gig title' }}
                    </p>
                    <p
                        class="mt-2 line-clamp-3 text-sm break-words text-slate-600 dark:text-neutral-300"
                    >
                        {{
                            form.description ||
                            'Your description will appear here.'
                        }}
                    </p>
                    <div class="mt-4 flex items-end justify-between gap-3">
                        <span
                            class="flex items-center gap-1 text-sm text-slate-500 dark:text-neutral-400"
                        >
                            <MapPin class="size-4" aria-hidden="true" />
                            {{ form.barangay || 'Barangay' }}
                        </span>
                        <span class="text-right">
                            <span class="block font-extrabold">{{
                                peso.format(Number(form.price) || 0)
                            }}</span>
                            <span
                                class="block text-xs text-slate-500 dark:text-neutral-400"
                                >{{ form.price_type }}</span
                            >
                        </span>
                    </div>
                </div>
            </div>

            <button
                type="submit"
                class="rounded-md bg-[#356df1] py-3 text-sm font-bold text-white hover:bg-[#2757cc] disabled:opacity-60"
                :disabled="form.processing"
            >
                {{
                    form.processing
                        ? 'Saving…'
                        : isPublished
                          ? 'Save changes'
                          : 'Post gig'
                }}
            </button>
            <button
                v-if="!isPublished"
                type="button"
                class="rounded-md border border-slate-300 py-3 text-sm font-bold hover:bg-slate-50 disabled:opacity-60 dark:border-neutral-700 dark:hover:bg-neutral-800"
                :disabled="form.processing"
                @click="saveDraft"
            >
                Save as draft
            </button>
            <p
                v-if="!isPublished"
                class="text-center text-xs text-slate-500 dark:text-neutral-400"
            >
                A draft also needs a title, category, description and price.
            </p>
            <Link
                :href="myGigs()"
                class="text-center text-sm font-semibold text-slate-500 hover:underline"
                >Cancel</Link
            >
        </aside>
    </form>
</template>
