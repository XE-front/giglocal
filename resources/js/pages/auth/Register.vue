<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Check, Circle } from 'lucide-vue-next';
import { ref, computed } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthBase from '@/layouts/auth/AuthSplitLayout.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';

const password = ref('');
// Mirrors app/Concerns/PasswordValidationRules.php
const rules = computed(() => [
    { label: '9+ characters', met: password.value.length >= 9 },
    {
        label: 'Upper and lowercase',
        met: /\p{Lu}/u.test(password.value) && /\p{Ll}/u.test(password.value),
    },
    { label: 'A number', met: /\d/.test(password.value) },
    { label: 'A symbol', met: /[^A-Za-z0-9]/.test(password.value) },
]);
</script>

<template>
    <AuthBase
        title="Create your account"
        description="Find help nearby or start offering your own skill."
        image="/images/about-woodwork.jpg"
        headline="Turn your skill into local work"
        :points="[
            'Post a gig and set your price',
            'Charge per hour, day or project',
            'Reach neighbors in your barangay',
        ]"
    >
        <Head title="Register" />

        <Form
            v-bind="store.form()"
            :reset-on-success="['password', 'password_confirmation']"
            v-slot="{ errors, processing }"
            class="flex flex-col gap-6"
        >
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input
                        id="name"
                        class="h-11"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="name"
                        name="name"
                        placeholder="Full name"
                    />
                    <InputError :message="errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        class="h-11"
                        type="email"
                        required
                        :tabindex="2"
                        autocomplete="email"
                        name="email"
                        placeholder="email@example.com"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <PasswordInput
                        id="password"
                        class="h-11"
                        required
                        :tabindex="3"
                        autocomplete="new-password"
                        name="password"
                        placeholder="Password"
                        v-model="password"
                    />
                    <InputError :message="errors.password" />
                    <ul class="mt-1 grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
                        <li
                            v-for="rule in rules"
                            :key="rule.label"
                            class="flex items-center gap-1.5"
                            :class="
                                rule.met
                                    ? 'text-green-600'
                                    : 'text-muted-foreground'
                            "
                        >
                            <Check
                                v-if="rule.met"
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            <Circle
                                v-else
                                class="size-3.5"
                                aria-hidden="true"
                            />
                            {{ rule.label }}
                            <span class="sr-only">{{
                                rule.met ? '(met)' : '(not met)'
                            }}</span>
                        </li>
                    </ul>
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm password</Label>
                    <PasswordInput
                        id="password_confirmation"
                        class="h-11"
                        required
                        :tabindex="4"
                        autocomplete="new-password"
                        name="password_confirmation"
                        placeholder="Confirm password"
                    />
                    <InputError :message="errors.password_confirmation" />
                </div>

                <Button
                    type="submit"
                    class="mt-2 h-11 w-full bg-[#356df1] text-base font-bold text-white hover:bg-[#2757cc]"
                    tabindex="5"
                    :disabled="processing"
                    data-test="register-user-button"
                >
                    <Spinner v-if="processing" />
                    Create account
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Already have an account?
                <TextLink
                    :href="login()"
                    class="underline underline-offset-4"
                    :tabindex="6"
                    >Log in</TextLink
                >
            </div>
        </Form>
    </AuthBase>
</template>
