<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { flashNotifications } from '@/utils/flash'

const page = usePage()
const dismissedMessageKeys = ref<string[]>([])

const visibleFlashMessages = computed(() =>
    flashNotifications(page.flash, 'message').filter(({ key }) => !dismissedMessageKeys.value.includes(key)),
)

const dismissMessage = (key: string): void => {
    if (!dismissedMessageKeys.value.includes(key)) {
        dismissedMessageKeys.value.push(key)
    }
}

watch(
    () => page.flash,
    () => {
        dismissedMessageKeys.value = []
    },
    { deep: true },
)
</script>

<template>
    <div
        v-if="visibleFlashMessages.length"
        class="mb-6 grid gap-3"
    >
        <Message
            v-for="flashMessage in visibleFlashMessages"
            :key="flashMessage.key"
            :severity="flashMessage.severity"
            closable
            @close="dismissMessage(flashMessage.key)"
        >
            <template #icon>
                <component
                    :is="flashMessage.icon"
                    aria-hidden="true"
                />
            </template>
            {{ flashMessage.message }}
        </Message>
    </div>
</template>
