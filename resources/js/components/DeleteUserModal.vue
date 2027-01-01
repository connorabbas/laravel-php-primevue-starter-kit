<script setup lang="ts">
import { useId, useTemplateRef } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Password from 'primevue/password'
import InputErrors from '@/components/InputErrors.vue'
import { route } from '@/utils/route'

const visible = defineModel<boolean>('visible', { default: false })
const formId = useId()
const passwordId = useId()

type PasswordInputType = InstanceType<typeof Password> & { $el: HTMLElement }
const passwordInput = useTemplateRef<PasswordInputType>('password-input')

const form = useForm({
    password: '',
})

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => (visible.value = false),
        onError: () => {
            if (passwordInput.value && passwordInput.value?.$el) {
                const passwordInputElement = passwordInput.value.$el.querySelector('input')
                passwordInputElement?.focus()
            }
        },
        onFinish: () => form.reset(),
    })
}
</script>

<template>
    <Dialog
        v-model:visible="visible"
        class="w-160"
        position="center"
        header="Are you sure you want to delete your account?"
        :draggable="false"
        dismissableMask
        modal
        @hide="form.resetAndClearErrors()"
    >
        <div class="mb-6">
            <p class="m-0 text-muted-color">
                Once your account is deleted, all of its resources and data will be permanently deleted. Please enter
                your password to confirm you would like to permanently delete your account.
            </p>
        </div>

        <form
            :id="formId"
            class="flex flex-col gap-2"
            @submit.prevent="deleteUser"
        >
            <label :for="passwordId">Current password</label>
            <Password
                ref="password-input"
                v-model="form.password"
                :invalid="Boolean(form.errors?.password)"
                :feedback="false"
                :inputProps="{ autocomplete: 'current-password', autofocus: true }"
                :input-id="passwordId"
                toggleMask
                required
                fluid
            />
            <InputErrors :errors="form.errors?.password" />
        </form>

        <template #footer>
            <Button
                class="mr-2"
                label="Cancel"
                severity="secondary"
                text
                @click="visible = false"
            />
            <Button
                :form="formId"
                :loading="form.processing"
                label="Delete account"
                severity="danger"
                type="submit"
            />
        </template>
    </Dialog>
</template>
