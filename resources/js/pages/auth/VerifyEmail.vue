<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import GuestAuthLayout from '@/layouts/GuestAuthLayout.vue'
import { route } from '@/utils/route'

const sendVerificationForm = useForm({})
const submit = () => {
    sendVerificationForm.post(route('verification.send'))
}
const logoutForm = useForm({})
const logout = () => {
    logoutForm.post(route('logout'))
}
</script>

<template>
    <GuestAuthLayout
        title="Email verification"
        description="Verify your email address to activate and secure your account."
    >
        <template #title>
            <div class="text-center">Verify email</div>
        </template>

        <template #subtitle>
            <div class="text-center">
                Please verify your email address by clicking on the link we just emailed to you.
            </div>
        </template>

        <div class="space-y-6 sm:space-y-8">
            <form @submit.prevent="submit">
                <Button
                    :loading="sendVerificationForm.processing"
                    type="submit"
                    label="Resend verification email"
                    fluid
                />
            </form>
            <div class="text-center">
                <Button
                    :loading="logoutForm.processing"
                    class="p-0"
                    variant="link"
                    label="Log out"
                    @click="logout"
                />
            </div>
        </div>
    </GuestAuthLayout>
</template>
