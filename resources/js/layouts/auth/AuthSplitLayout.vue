<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { home } from '@/routes';

defineProps<{
    title: string;
    description: string;
    image: string;
    headline: string;
    points: string[];
}>();
</script>

<template>
    <Head>
        <link
            href="https://fonts.bunny.net/css?family=hanken-grotesk:400,500,600,700,800"
            rel="stylesheet"
        />
    </Head>

    <div
        class="grid min-h-svh bg-background font-['Hanken_Grotesk',sans-serif] text-foreground lg:grid-cols-2"
    >
        <aside
            class="relative hidden overflow-hidden bg-[#0b1d46] text-white lg:block"
        >
            <img
                :src="image"
                alt=""
                class="absolute inset-0 size-full object-cover"
            />
            <div
                class="absolute inset-0 bg-gradient-to-t from-[#0b1228] via-[#0b1228]/70 to-[#0b1228]/30"
            />
            <div class="relative flex h-full flex-col justify-end p-12 xl:p-16">
                <h2
                    class="max-w-md text-4xl leading-tight font-extrabold text-balance"
                >
                    {{ headline }}
                </h2>
                <ul class="mt-6 space-y-3 text-slate-200">
                    <li
                        v-for="point in points"
                        :key="point"
                        class="flex items-center gap-3"
                    >
                        <span
                            class="size-2 shrink-0 rounded-full bg-[#356df1]"
                            aria-hidden="true"
                        />
                        {{ point }}
                    </li>
                </ul>
            </div>
        </aside>

        <div class="flex flex-col px-6 py-8">
            <div class="flex items-center justify-between">
                <Link :href="home()" class="flex items-center gap-2">
                    <img
                        src="/logo/GigLocalIcon.png"
                        alt=""
                        class="size-9 object-contain"
                    />
                    <span class="text-xl font-extrabold tracking-tight"
                        >GigLocal</span
                    >
                </Link>
                <div class="flex items-center gap-4">
                    <Link
                        :href="home()"
                        class="flex items-center gap-1.5 text-sm font-semibold text-muted-foreground hover:text-foreground"
                    >
                        <ArrowLeft class="size-4" aria-hidden="true" />
                        Home
                    </Link>
                    <ThemeToggle />
                </div>
            </div>

            <main class="m-auto w-full max-w-sm py-10">
                <h1 class="text-3xl font-extrabold tracking-tight">
                    {{ title }}
                </h1>
                <p class="mt-2 mb-8 text-muted-foreground">{{ description }}</p>
                <slot />
            </main>
        </div>
    </div>
</template>
