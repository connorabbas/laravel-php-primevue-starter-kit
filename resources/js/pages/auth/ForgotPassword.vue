<script setup lang="ts">
import { useTemplateRef, onMounted } from 'vue'
import { useForm, Link as InertiaLink } from '@inertiajs/vue3'
import GuestAuthLayout from '@/layouts/GuestAuthLayout.vue'
import InputErrors from '@/components/InputErrors.vue'
import InputText from 'primevue/inputtext'
import { route } from '@/utils/route'

type InputTextType = InstanceType<typeof InputText> & { $el: HTMLElement }
const emailInput = useTemplateRef<InputTextType>('email-input')

const forgotPasswordForm = useForm({
    email: '',
})

const submit = () => {
    forgotPasswordForm.post(route('password.email'))
}

onMounted(() => {
    if (emailInput.value) {
        emailInput.value.$el.focus()
    }
})
</script>

<template>
    <GuestAuthLayout
        title="Forgot password"
        description="Request a password reset link to regain access to your account."
    >
        <template #title>
            <div class="text-center">Forgot password</div>
        </template>

        <template #subtitle>
            <div class="text-center">Enter your email address to receive a password reset link</div>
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
                    v-model="forgotPasswordForm.email"
                    :invalid="Boolean(forgotPasswordForm.errors?.email)"
                    type="email"
                    autocomplete="username"
                    required
                    fluid
                />
                <InputErrors :errors="forgotPasswordForm.errors?.email" />
            </div>

            <div>
                <Button
                    :loading="forgotPasswordForm.processing"
                    type="submit"
                    label="Email password reset link"
                    fluid
                />
            </div>

            <div class="text-center">
                <span class="text-muted-color mr-1">Or, return to</span>
                <Button
                    :as="InertiaLink"
                    :href="route('login')"
                    class="p-0 no-underline"
                    variant="link"
                    label="log in"
                />
            </div>
        </form>
    </GuestAuthLayout>
</template>
