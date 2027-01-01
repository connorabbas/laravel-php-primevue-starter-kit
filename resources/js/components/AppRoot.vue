<script setup lang="ts">
import { router } from '@inertiajs/vue3'
import {
    CircleAlert,
    ClockAlert,
    Construction,
    LogIn,
    SearchX,
    ServerCrash,
    ShieldAlert,
    Timer,
    TriangleAlert,
} from '@lucide/vue'
import type { ToastMessageOptions } from 'primevue/toast'
import { useToast } from 'primevue/usetoast'
import { onMounted, onUnmounted } from 'vue'
import { flashNotifications, flashPresentation } from '@/utils/flash'

const errorIcons = new Map([
    ['circle-alert', CircleAlert],
    ['clock-alert', ClockAlert],
    ['construction', Construction],
    ['log-in', LogIn],
    ['search-x', SearchX],
    ['server-crash', ServerCrash],
    ['shield-alert', ShieldAlert],
    ['timer', Timer],
    ['triangle-alert', TriangleAlert],
])

interface AppToastMessage extends ToastMessageOptions {
    errorIcon?: string
}

const toast = useToast()
let removeListeners: (() => void)[] = []

function toastIcon(message: AppToastMessage) {
    if (message.errorIcon) {
        return errorIcons.get(message.errorIcon) ?? TriangleAlert
    }

    switch (message.severity) {
        case 'success':
            return flashPresentation.success.icon
        case 'info':
            return flashPresentation.info.icon
        case 'warn':
            return flashPresentation.warn.icon
        case 'error':
            return flashPresentation.error.icon
        default:
            return flashPresentation.secondary.icon
    }
}

onMounted(() => {
    removeListeners = [
        router.on('flash', (event) => {
            for (const notification of flashNotifications(event.detail.flash, 'toast')) {
                toast.add({
                    severity: notification.severity,
                    summary: notification.title,
                    detail: notification.message,
                    life: 5000,
                })
            }
        }),
        router.on('httpException', (event) => {
            const response = event.detail.response
            const payload = response?.data as Partial<App.Data.ErrorToastResponseData> | undefined

            if (
                typeof payload?.status !== 'number' ||
                payload.status < 400 ||
                typeof payload.errorSummary !== 'string' ||
                typeof payload.errorDetail !== 'string' ||
                typeof payload.errorIcon !== 'string'
            ) {
                return
            }

            event.preventDefault()

            const message: AppToastMessage = {
                severity: payload.status >= 500 ? 'error' : 'warn',
                summary: payload.errorSummary,
                detail: payload.errorDetail,
                errorIcon: payload.errorIcon,
                life: 5000,
            }
            toast.add(message)
        }),
        router.on('networkError', (event) => {
            event.preventDefault()

            toast.add({
                severity: 'error',
                summary: 'Connection Error',
                detail: 'An unexpected error occurred while loading this page. Please try again.',
                life: 5000,
            })
        }),
    ]
})

onUnmounted(() => {
    removeListeners.forEach((removeListener) => removeListener())
})
</script>

<template>
    <div>
        <Toast position="bottom-right">
            <template #message="{ message }">
                <component
                    :is="toastIcon(message)"
                    class="p-toast-message-icon"
                    aria-hidden="true"
                />
                <div class="p-toast-message-text">
                    <div class="p-toast-summary">{{ message.summary }}</div>
                    <div
                        v-if="message.detail"
                        class="p-toast-detail"
                    >
                        {{ message.detail }}
                    </div>
                </div>
            </template>
        </Toast>
        <slot />
    </div>
</template>
