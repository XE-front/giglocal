<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Menu, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import UserMenu from '@/components/UserMenu.vue';
import { browseGigs, bookingList, dashboard, myGigs } from '@/routes';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const page = usePage<{ flash?: { success?: string } }>();
const successMessage = computed(() => page.props.flash?.success);

const navItems = [
    { label: 'Dashboard', href: dashboard().url },
    { label: 'Browse gigs', href: browseGigs().url },
    { label: 'Booking requests', href: bookingList().url },
    { label: 'My gigs', href: myGigs().url },
];

const isActive = (href: string) => {
    const path = page.url.split('?')[0];

    return path === href || path.startsWith(`${href}/`);
};

const isMenuOpen = ref(false);
</script>

<template>
    <Head>
        <link
            href="https://fonts.bunny.net/css?family=hanken-grotesk:400,500,600,700,800"
            rel="stylesheet"
        />
    </Head>

    <div
        class="min-h-screen bg-white font-['Hanken_Grotesk',sans-serif] dark:bg-neutral-950"
    >
        <header
            class="sticky top-0 z-50 border-b border-slate-200 bg-white dark:border-neutral-800 dark:bg-neutral-900"
        >
            <div
                class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4"
            >
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        class="flex size-9 items-center justify-center rounded-md border border-slate-200 text-slate-700 md:hidden dark:border-neutral-700 dark:text-neutral-200"
                        :aria-expanded="isMenuOpen"
                        aria-label="Toggle menu"
                        @click="isMenuOpen = !isMenuOpen"
                    >
                        <X v-if="isMenuOpen" class="size-5" />
                        <Menu v-else class="size-5" />
                    </button>
                    <Link :href="dashboard()" class="flex items-center gap-2">
                        <img
                            src="/logo/GigLocalIcon.png"
                            alt=""
                            class="size-9 object-contain"
                        />
                        <span
                            class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white"
                            >GigLocal</span
                        >
                    </Link>
                </div>

                <nav class="hidden h-full items-center gap-8 md:flex">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        class="flex h-full items-center border-b-2 text-sm font-semibold transition-colors"
                        :class="
                            isActive(item.href)
                                ? 'border-[#356df1] text-[#356df1]'
                                : 'border-transparent text-slate-600 hover:text-slate-900 dark:text-neutral-300 dark:hover:text-white'
                        "
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="flex items-center gap-3">
                    <ThemeToggle />
                    <UserMenu />
                </div>
            </div>

            <nav
                v-if="isMenuOpen"
                class="border-t border-slate-200 px-4 py-2 md:hidden dark:border-neutral-800"
            >
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="block rounded-md px-3 py-2.5 text-sm font-semibold"
                    :class="
                        isActive(item.href)
                            ? 'bg-blue-50 text-[#356df1] dark:bg-neutral-800'
                            : 'text-slate-700 dark:text-neutral-200'
                    "
                    @click="isMenuOpen = false"
                >
                    {{ item.label }}
                </Link>
            </nav>
        </header>

        <div
            v-if="successMessage"
            class="border-b border-emerald-200 bg-emerald-50 px-4 py-2 text-sm text-emerald-800"
        >
            {{ successMessage }}
        </div>

        <main
            class="flex h-full flex-1 flex-col gap-6 bg-white p-4 dark:bg-neutral-950"
        >
            <slot />
        </main>
    </div>
</template>
