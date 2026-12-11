<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Bike,
    BookOpen,
    Building2,
    HardHat,
    House,
    Laptop,
    LayoutGrid,
    MapPin,
    Palette,
    PartyPopper,
    PawPrint,
    Scissors,
    Sparkles,
    Tag,
    Truck,
    Wrench,
} from 'lucide-vue-next';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { browseGigs, dashboard, login, register } from '@/routes';
import { create as createGig } from '@/routes/gigs';

type Props = {
    canRegister: boolean;
};

defineProps<Props>();

// Mirrors database/seeders/GigsCategories.php
const categories = [
    { name: 'Home Services', hint: 'Repairs and upkeep', icon: House },
    {
        name: 'Tutoring & Education',
        hint: 'Lessons and study help',
        icon: BookOpen,
    },
    { name: 'Errand & Delivery', hint: 'Pickups and drop-offs', icon: Bike },
    { name: 'Cleaning Services', hint: 'Homes and offices', icon: Sparkles },
    {
        name: 'Tech & IT Services',
        hint: 'Computer fixes and setup',
        icon: Laptop,
    },
    {
        name: 'Creative & Freelance',
        hint: 'Design, writing, photos',
        icon: Palette,
    },
    {
        name: 'Beauty & Personal Care',
        hint: 'Hair, makeup, spa',
        icon: Scissors,
    },
    {
        name: 'Construction & Labor',
        hint: 'Building and renovation',
        icon: HardHat,
    },
    {
        name: 'Transport & Moving',
        hint: 'Hauling and lipat-bahay',
        icon: Truck,
    },
    { name: 'Pet Services', hint: 'Grooming and sitting', icon: PawPrint },
    {
        name: 'Event & Services',
        hint: 'Planning and catering',
        icon: PartyPopper,
    },
    { name: 'Others', hint: 'Everything else', icon: Wrench },
];

// Mirrors database/seeders/BarangaySeeder.php
const barangays = [
    'Apopong',
    'Baluan',
    'Batomelong',
    'Buayan',
    'Bula',
    'Calumpang',
    'City Heights',
    'Conel',
    'Dadiangas East',
    'Dadiangas North',
    'Dadiangas South',
    'Dadiangas West',
    'Fatima',
    'Katangawan',
    'Labangal',
    'Lagao',
    'Ligaya',
    'Mabuhay',
    'Olympog',
    'San Isidro',
    'San Jose',
    'Siguel',
    'Sinawal',
    'Tambler',
    'Upper Labay',
];

const steps = [
    {
        title: 'Look around',
        body: 'Browse services by category and see who offers them near your barangay.',
    },
    {
        title: 'Compare',
        body: 'Check the description, price and availability before you decide.',
    },
    {
        title: 'Book',
        body: 'Choose the neighbor who fits the job and your budget.',
    },
];

const stats = [
    { value: categories.length, label: 'Service categories', icon: LayoutGrid },
    { value: barangays.length, label: 'Barangays listed', icon: MapPin },
    { value: 3, label: 'Ways to price a gig', icon: Tag },
    { value: 1, label: 'City: General Santos', icon: Building2 },
];

const samples = [
    {
        title: 'Math tutor for grade school',
        category: 'Tutoring & Education',
        barangay: 'Lagao',
        price: '₱200',
        unit: 'per hour',
        image: '/images/sample-tutor.jpg',
    },
    {
        title: 'Deep cleaning for small homes',
        category: 'Cleaning Services',
        barangay: 'Calumpang',
        price: '₱800',
        unit: 'per day',
        image: '/images/sample-cleaning.jpg',
    },
    {
        title: 'Laptop checkup and setup',
        category: 'Tech & IT Services',
        barangay: 'City Heights',
        price: '₱500',
        unit: 'per project',
        image: '/images/sample-laptop.jpg',
    },
];

// Photo sources are listed in public/images/CREDITS.txt
const heroBackground =
    "linear-gradient(rgb(9 14 32 / 0.62), rgb(9 14 32 / 0.78)), url('/images/hero.jpg'), linear-gradient(135deg, #3b55a0, #0b1228)";

const year = new Date().getFullYear();
</script>

<template>
    <Head title="Local services on demand">
        <link
            rel="shortcut icon"
            href="/Icons/GigLocalIcon.ico"
            type="image/x-icon"
        />
        <link
            href="https://fonts.bunny.net/css?family=hanken-grotesk:400,500,600,700,800"
            rel="stylesheet"
        />
    </Head>

    <div
        class="min-h-screen bg-white font-['Hanken_Grotesk',sans-serif] text-slate-900 dark:bg-neutral-950 dark:text-neutral-100"
    >
        <div
            class="flex items-stretch justify-between bg-black text-xs font-medium text-white sm:text-sm"
        >
            <p class="flex items-center gap-2 bg-[#356df1] px-5 py-2.5">
                <MapPin class="size-4" aria-hidden="true" />
                General Santos City
            </p>
            <Link
                :href="createGig()"
                class="flex items-center px-5 hover:text-blue-300"
                >Offer your service</Link
            >
        </div>

        <header
            class="sticky top-0 z-50 bg-white shadow-sm dark:bg-neutral-900"
        >
            <nav
                class="mx-auto flex h-20 max-w-6xl items-center justify-between px-5"
            >
                <a href="#top" class="flex items-center gap-2">
                    <img
                        src="/logo/GigLocalIcon.png"
                        alt=""
                        class="size-10 object-contain"
                    />
                    <span
                        class="hidden text-2xl font-extrabold tracking-tight min-[420px]:inline"
                        >GigLocal</span
                    >
                </a>

                <div class="hidden items-center gap-10 font-semibold md:flex">
                    <a href="#about" class="hover:text-[#356df1]">About</a>
                    <a href="#categories" class="hover:text-[#356df1]"
                        >Categories</a
                    >
                    <a href="#services" class="hover:text-[#356df1]"
                        >Services</a
                    >
                    <a href="#how-it-works" class="hover:text-[#356df1]"
                        >How it works</a
                    >
                </div>

                <div
                    class="flex items-center gap-2 font-semibold whitespace-nowrap sm:gap-4"
                >
                    <ThemeToggle />
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="rounded-md bg-[#356df1] px-5 py-2.5 text-white hover:bg-[#2757cc]"
                    >
                        Dashboard
                    </Link>
                    <template v-else>
                        <Link :href="login()" class="hover:text-[#356df1]"
                            >Log in</Link
                        >
                        <Link
                            v-if="canRegister"
                            :href="register()"
                            class="rounded-md bg-[#356df1] px-5 py-2.5 text-white hover:bg-[#2757cc]"
                        >
                            Sign up
                        </Link>
                    </template>
                </div>
            </nav>
        </header>

        <main id="top">
            <section
                class="bg-cover bg-center px-5 pt-24 pb-40 text-center text-white sm:pt-32"
                :style="{ backgroundImage: heroBackground }"
            >
                <p
                    class="inline-flex items-center gap-3 rounded-full border border-white/40 p-1 pr-4 text-sm"
                >
                    <span
                        class="rounded-full bg-white px-4 py-1.5 font-bold text-slate-900"
                        >GigLocal</span
                    >
                    Services on demand
                </p>
                <h1
                    class="mx-auto mt-8 max-w-4xl text-4xl leading-tight font-extrabold text-balance uppercase sm:text-6xl"
                >
                    Find the help you need in your barangay
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-200">
                    Find neighbors who tutor, fix, clean, deliver and more. Or
                    offer your own skill and earn close to home.
                </p>
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    <Link
                        :href="createGig()"
                        class="rounded-md bg-[#356df1] px-8 py-4 font-bold hover:bg-[#2757cc]"
                    >
                        Offer your service
                    </Link>
                    <Link
                        :href="browseGigs()"
                        class="rounded-md bg-white px-8 py-4 font-bold text-slate-900 hover:bg-blue-50"
                    >
                        Find a service
                    </Link>
                </div>
            </section>

            <ul
                class="relative mx-auto -mt-20 grid max-w-6xl grid-cols-2 gap-4 px-5 lg:grid-cols-4"
            >
                <li
                    v-for="stat in stats"
                    :key="stat.label"
                    class="flex flex-col items-start gap-3 rounded-xl bg-white p-6 shadow-xl sm:flex-row sm:items-center dark:bg-neutral-900"
                >
                    <span
                        class="flex size-14 shrink-0 items-center justify-center rounded-lg bg-[#0b1d46] text-white"
                    >
                        <component
                            :is="stat.icon"
                            class="size-7"
                            aria-hidden="true"
                        />
                    </span>
                    <span>
                        <span class="block text-3xl font-extrabold">{{
                            stat.value
                        }}</span>
                        <span
                            class="block text-sm font-semibold text-slate-600 dark:text-neutral-400"
                            >{{ stat.label }}</span
                        >
                    </span>
                </li>
            </ul>

            <section
                id="about"
                class="mx-auto grid max-w-6xl scroll-mt-20 items-center gap-12 px-5 py-24 lg:grid-cols-2"
            >
                <div class="grid h-96 grid-cols-2 grid-rows-2 gap-4">
                    <img
                        src="/images/about-delivery.jpg"
                        alt="Delivery rider on a motorcycle"
                        loading="lazy"
                        class="row-span-2 size-full min-h-0 rounded-2xl object-cover"
                    />
                    <img
                        src="/images/about-woodwork.jpg"
                        alt="Carpenter marking a wooden board"
                        loading="lazy"
                        class="size-full min-h-0 rounded-2xl object-cover"
                    />
                    <img
                        src="/images/about-cleaning.jpg"
                        alt="Cleaner vacuuming upholstery"
                        loading="lazy"
                        class="size-full min-h-0 rounded-2xl object-cover"
                    />
                </div>
                <div>
                    <p class="font-bold text-[#356df1]">Welcome to GigLocal</p>
                    <h2
                        class="mt-3 text-4xl font-extrabold tracking-tight sm:text-5xl"
                    >
                        Local skills, local jobs
                    </h2>
                    <div class="mt-8 space-y-6">
                        <div>
                            <h3 class="text-xl font-bold">For customers</h3>
                            <p
                                class="mt-1 text-slate-600 dark:text-neutral-400"
                            >
                                Find someone nearby for the job, and compare
                                price and availability first.
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">
                                For service providers
                            </h3>
                            <p
                                class="mt-1 text-slate-600 dark:text-neutral-400"
                            >
                                Post your skill, set your price and let your
                                neighbors find you.
                            </p>
                        </div>
                    </div>
                    <Link
                        :href="browseGigs()"
                        class="mt-8 inline-block rounded-md bg-[#356df1] px-7 py-3.5 font-bold text-white hover:bg-[#2757cc]"
                    >
                        Get started
                    </Link>
                </div>
            </section>

            <section
                id="categories"
                class="scroll-mt-20 bg-slate-50 px-5 py-24 dark:bg-neutral-900"
            >
                <div class="mx-auto max-w-6xl">
                    <div class="flex flex-wrap items-end justify-between gap-6">
                        <div>
                            <p class="font-bold text-[#356df1]">
                                What do you need done?
                            </p>
                            <h2
                                class="mt-3 text-4xl font-extrabold tracking-tight sm:text-5xl"
                            >
                                Explore our categories
                            </h2>
                        </div>
                        <Link
                            :href="browseGigs()"
                            class="rounded-md bg-[#356df1] px-7 py-3.5 font-bold text-white hover:bg-[#2757cc]"
                        >
                            Browse services
                        </Link>
                    </div>
                    <ul
                        class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4"
                    >
                        <li v-for="category in categories" :key="category.name">
                            <Link
                                :href="
                                    browseGigs({
                                        query: { category: category.name },
                                    })
                                "
                                class="group flex h-full flex-col items-center rounded-xl bg-white p-6 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-xl dark:bg-neutral-950"
                            >
                                <component
                                    :is="category.icon"
                                    class="size-10 text-slate-700 group-hover:text-[#356df1] dark:text-neutral-300"
                                    aria-hidden="true"
                                />
                                <span class="mt-4 font-bold">{{
                                    category.name
                                }}</span>
                                <span
                                    class="mt-1 text-sm text-slate-500 dark:text-neutral-400"
                                    >{{ category.hint }}</span
                                >
                            </Link>
                        </li>
                    </ul>
                </div>
            </section>

            <section
                id="services"
                class="mx-auto max-w-6xl scroll-mt-20 px-5 py-24 text-center"
            >
                <p
                    class="inline-block rounded-full bg-[#356df1] px-5 py-2 text-sm font-bold text-white"
                >
                    Sample listings
                </p>
                <h2
                    class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl"
                >
                    See what a gig looks like
                </h2>
                <ul class="mt-12 grid gap-6 text-left md:grid-cols-3">
                    <li
                        v-for="sample in samples"
                        :key="sample.title"
                        class="rounded-2xl bg-white p-3 shadow-xl dark:bg-neutral-900"
                    >
                        <div
                            class="relative flex h-44 items-center justify-center rounded-xl bg-[#0b1d46] dark:bg-neutral-800"
                        >
                            <img
                                :src="sample.image"
                                alt=""
                                loading="lazy"
                                class="absolute inset-0 size-full rounded-xl object-cover"
                            />
                            <p
                                class="absolute right-3 bottom-3 rounded-md bg-[#356df1] px-3 py-1.5 text-sm font-bold text-white"
                            >
                                {{ sample.price }} {{ sample.unit }}
                            </p>
                        </div>
                        <div class="p-3">
                            <p
                                class="inline-block rounded bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#356df1] dark:bg-neutral-800"
                            >
                                {{ sample.category }}
                            </p>
                            <h3 class="mt-3 text-xl font-bold">
                                {{ sample.title }}
                            </h3>
                            <p
                                class="mt-4 flex items-center gap-2 border-t border-slate-200 pt-4 text-sm text-slate-600 dark:border-neutral-800 dark:text-neutral-400"
                            >
                                <MapPin class="size-4" aria-hidden="true" />
                                {{ sample.barangay }}
                            </p>
                        </div>
                    </li>
                </ul>
            </section>

            <section
                id="how-it-works"
                class="scroll-mt-20 bg-slate-50 px-5 py-24 text-center dark:bg-neutral-900"
            >
                <div class="mx-auto max-w-6xl">
                    <p
                        class="inline-block rounded-full bg-[#356df1] px-5 py-2 text-sm font-bold text-white"
                    >
                        How it works
                    </p>
                    <h2
                        class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl"
                    >
                        Three simple steps
                    </h2>
                    <ol class="mt-12 grid gap-6 md:grid-cols-3">
                        <li
                            v-for="(step, index) in steps"
                            :key="step.title"
                            class="rounded-xl bg-white p-8 shadow-sm dark:bg-neutral-950"
                        >
                            <span
                                class="mx-auto flex size-12 items-center justify-center rounded-lg bg-[#0b1d46] text-lg font-extrabold text-white"
                            >
                                {{ index + 1 }}
                            </span>
                            <h3 class="mt-5 text-xl font-bold">
                                {{ step.title }}
                            </h3>
                            <p
                                class="mt-2 text-slate-600 dark:text-neutral-400"
                            >
                                {{ step.body }}
                            </p>
                        </li>
                    </ol>
                </div>
            </section>

            <section class="mx-auto max-w-6xl px-5 py-24 text-center">
                <p
                    class="inline-block rounded-full bg-[#356df1] px-5 py-2 text-sm font-bold text-white"
                >
                    Close to home
                </p>
                <h2
                    class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl"
                >
                    Barangays we cover
                </h2>
                <ul class="mt-10 flex flex-wrap justify-center gap-3">
                    <li
                        v-for="barangay in barangays"
                        :key="barangay"
                        class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold dark:border-neutral-800"
                    >
                        {{ barangay }}
                    </li>
                </ul>
            </section>

            <section class="mx-auto max-w-6xl px-5 pb-24">
                <div
                    class="rounded-2xl bg-[#0b1d46] p-10 text-white md:p-14 dark:bg-neutral-900"
                >
                    <p class="font-semibold text-blue-300">
                        Join the community
                    </p>
                    <h2
                        class="mt-3 max-w-xl text-3xl font-extrabold tracking-tight sm:text-4xl"
                    >
                        Share your skill and earn from your own neighborhood
                    </h2>
                    <Link
                        :href="createGig()"
                        class="mt-8 inline-flex items-center gap-2 rounded-md bg-[#356df1] px-7 py-3.5 font-bold hover:bg-[#2757cc]"
                    >
                        Post a gig
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
            </section>
        </main>

        <footer class="bg-black text-slate-400">
            <div
                class="mx-auto flex max-w-6xl flex-col justify-between gap-6 px-5 py-14 sm:flex-row"
            >
                <div>
                    <p class="text-2xl font-extrabold text-white">GigLocal</p>
                    <p class="mt-2">Local services on demand</p>
                </div>
                <div class="flex flex-wrap items-center gap-8 font-semibold">
                    <a href="#about" class="hover:text-white">About</a>
                    <a href="#categories" class="hover:text-white"
                        >Categories</a
                    >
                    <a href="#services" class="hover:text-white">Services</a>
                    <a href="#how-it-works" class="hover:text-white"
                        >How it works</a
                    >
                </div>
            </div>
            <p class="border-t border-white/10 py-5 text-center text-sm">
                © {{ year }} GigLocal
            </p>
        </footer>
    </div>
</template>
