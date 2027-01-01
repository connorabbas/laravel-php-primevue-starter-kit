<script setup lang="ts">
import { useTemplateRef, onMounted } from 'vue'
import { useForm, Link as InertiaLink } from '@inertiajs/vue3'
import GuestAuthLayout from '@/layouts/GuestAuthLayout.vue'
import InputErrors from '@/components/InputErrors.vue'
import InputText from 'primevue/inputtext'
import { route } from '@/utils/route'

const props = defineProps<{
    canResetPassword: boolean
    canRegister: boolean
}>()

type InputTextType = InstanceType<typeof InputText> & { $el: HTMLElement }
const emailInput = useTemplateRef<InputTextType>('email-input')

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
})

const submit = () => {
    loginForm.post(route('login.store'), {
        onFinish: () => loginForm.reset('password'),
    })
}

onMounted(() => {
    if (emailInput.value) {
        emailInput.value.$el.focus()
    }
})
</script>

<template>
    <GuestAuthLayout
        title="Log in"
        description="Log in to access your account, dashboard, and application workspace."
    >
        <template #title>
            <div class="text-center">Log in to your account</div>
        </template>

        <template #subtitle>
            <div class="text-center">Enter your email and password below to log in</div>
        </template>

        <form
            class="space-y-6 sm:space-y-8"
            @submit.prevent="submit"
        >
            <div class="flex flex-col gap-2">
                <label for="email">Email address</label>
                <InputText
                    id="email"
                    ref="email-input"
                    v-model="loginForm.email"
                    :invalid="Boolean(loginForm.errors?.email)"
                    type="email"
                    autocomplete="username"
                    required
                    fluid
                />
                <InputErrors :errors="loginForm.errors?.email" />
            </div>

            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <label for="password">Password</label>
                    <Button
                        v-if="props.canResetPassword"
                        :as="InertiaLink"
                        :href="route('password.request')"
                        class="p-0 no-underline"
                        variant="link"
                        label="Forgot your password?"
                    />
                </div>
                <Password
                    v-model="loginForm.password"
                    :invalid="Boolean(loginForm.errors?.password)"
                    :feedback="false"
                    :inputProps="{ autocomplete: 'current-password' }"
                    inputId="password"
                    toggleMask
                    required
                    fluid
                />
                <InputErrors :errors="loginForm.errors?.password" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <Checkbox
                            v-model="loginForm.remember"
                            class="mr-2"
                            inputId="remember"
                            :binary="true"
                        />
                        <label for="remember">Remember me</label>
                    </div>
                </div>
            </div>

            <div>
                <Button
                    :loading="loginForm.processing"
                    type="submit"
                    label="Log in"
                    fluid
                />
            </div>

            <div
                v-if="props.canRegister"
                class="text-center"
            >
                <span class="text-muted-color mr-1">Don't have an account?</span>
                <Button
                    :as="InertiaLink"
                    :href="route('register')"
                    class="p-0 no-underline"
                    variant="link"
                    label="Sign up"
                />
            </div>
        </form>
    </GuestAuthLayout>
</template>
