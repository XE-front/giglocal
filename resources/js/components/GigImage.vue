<script setup lang="ts">
import {
    Bike,
    BookOpen,
    HardHat,
    House,
    Laptop,
    Palette,
    PartyPopper,
    PawPrint,
    Scissors,
    Sparkles,
    Truck,
    Wrench,
} from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    src?: string | null;
    category?: string | null;
}>();

// Names mirror database/seeders/GigsCategories.php
const icons = {
    'Home Services': House,
    'Tutoring & Education': BookOpen,
    'Errand & Delivery': Bike,
    'Cleaning Services': Sparkles,
    'Tech & IT Services': Laptop,
    'Creative & Freelance': Palette,
    'Beauty & Personal Care': Scissors,
    'Construction & Labor': HardHat,
    'Transport & Moving': Truck,
    'Pet Services': PawPrint,
    'Event & Services': PartyPopper,
};

const icon = computed(
    () => icons[props.category as keyof typeof icons] ?? Wrench,
);

// Falls back to the icon when the file is missing or unreadable.
const failed = ref(false);
watch(
    () => props.src,
    () => (failed.value = false),
);
</script>

<template>
    <div
        class="flex items-center justify-center overflow-hidden bg-blue-50 text-[#3b55a0] dark:bg-neutral-800 dark:text-blue-300"
    >
        <img
            v-if="src && !failed"
            :src="src"
            alt=""
            loading="lazy"
            class="size-full object-cover"
            @error="failed = true"
        />
        <component
            :is="icon"
            v-else
            class="size-2/5 max-h-14 max-w-14"
            aria-hidden="true"
        />
    </div>
</template>
