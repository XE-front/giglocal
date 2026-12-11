<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut, Settings } from 'lucide-vue-next';
import { AnimatePresence, MotionConfig, motion } from 'motion-v';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { getInitials } from '@/composables/useInitials';
import { logout, profilePage } from '@/routes';

// The avatar button and the open card share a layout id, so Motion morphs
// one into the other.
const page = usePage();
const user = computed(() => page.props.auth.user);

const open = ref(false);
const root = ref<HTMLElement | null>(null);

const spring = { type: 'spring', bounce: 0.15, visualDuration: 0.25 } as const;

const fade = {
    initial: { opacity: 0, filter: 'blur(8px)' },
    animate: {
        opacity: 1,
        filter: 'blur(0px)',
        transition: { delay: 0.15 },
    },
    exit: { opacity: 0, filter: 'blur(8px)' },
};

const show = async () => {
    open.value = true;
    await nextTick();
    root.value?.querySelector<HTMLElement>('[data-menu-item]')?.focus();
};

const hide = async (restoreFocus = false) => {
    open.value = false;

    if (restoreFocus) {
        await nextTick();
        root.value?.querySelector<HTMLElement>('[data-trigger]')?.focus();
    }
};

const onKeydown = (event: KeyboardEvent) => {
    if (event.key === 'Escape' && open.value) hide(true);
};

const onPointerDown = (event: PointerEvent) => {
    if (open.value && !root.value?.contains(event.target as Node)) hide();
};

// Close when keyboard focus moves somewhere else on the page.
const onFocusOut = (event: FocusEvent) => {
    const next = event.relatedTarget as Node | null;

    if (next && !root.value?.contains(next)) hide();
};

onMounted(() => {
    window.addEventListener('keydown', onKeydown);
    document.addEventListener('pointerdown', onPointerDown);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    document.removeEventListener('pointerdown', onPointerDown);
});

const avatar =
    'flex size-10 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-[#356df1] to-[#7ea2ff] text-sm font-bold text-white select-none';
const surface =
    'absolute top-0 right-0 overflow-hidden bg-[#f7f7f8] shadow-lg ring-1 ring-black/10 dark:bg-neutral-800 dark:ring-white/10';
const item =
    'flex h-9 w-full cursor-pointer items-center gap-2 rounded-lg px-3 text-sm font-medium outline-none hover:bg-slate-100 focus-visible:bg-slate-100 dark:hover:bg-neutral-800 dark:focus-visible:bg-neutral-800';
</script>

<template>
    <div ref="root" class="relative size-10 shrink-0" @focusout="onFocusOut">
        <MotionConfig reduced-motion="user" :transition="spring">
            <AnimatePresence>
                <motion.button
                    v-if="!open"
                    key="closed"
                    type="button"
                    layout-id="user-menu"
                    :style="{ borderRadius: '99px' }"
                    :class="surface"
                    class="size-10 cursor-pointer focus-visible:ring-2 focus-visible:ring-[#356df1]"
                    aria-label="Open account menu"
                    aria-expanded="false"
                    data-trigger
                    @click="show"
                >
                    <motion.span layout-id="user-menu-avatar" :class="avatar">
                        {{ getInitials(user?.name) }}
                    </motion.span>
                </motion.button>

                <motion.div
                    v-else
                    key="open"
                    layout-id="user-menu"
                    :style="{ borderRadius: '16px' }"
                    :class="surface"
                    class="w-60 p-0.5"
                >
                    <div class="flex flex-col items-center gap-3 p-4">
                        <motion.span
                            layout-id="user-menu-avatar"
                            :class="avatar"
                        >
                            {{ getInitials(user?.name) }}
                        </motion.span>
                        <motion.div
                            v-bind="fade"
                            class="w-full text-center text-slate-900 dark:text-white"
                        >
                            <p class="truncate text-sm font-semibold">
                                {{ user?.name }}
                            </p>
                            <p class="truncate text-xs opacity-70">
                                {{ user?.email }}
                            </p>
                        </motion.div>
                    </div>
                    <motion.div
                        v-bind="fade"
                        class="flex flex-col gap-0.5 rounded-2xl bg-white p-1 text-slate-800 dark:bg-neutral-900 dark:text-neutral-100"
                    >
                        <Link
                            :href="profilePage()"
                            :class="item"
                            data-menu-item
                            @click="hide()"
                        >
                            <Settings class="size-4" aria-hidden="true" />
                            Manage account
                        </Link>
                        <Link
                            :href="logout()"
                            as="button"
                            :class="item"
                            data-menu-item
                            data-test="logout-button"
                            @click="router.flushAll()"
                        >
                            <LogOut class="size-4" aria-hidden="true" />
                            Sign out
                        </Link>
                    </motion.div>
                </motion.div>
            </AnimatePresence>
        </MotionConfig>
    </div>
</template>
