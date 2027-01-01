<script setup lang="ts">
import { Head as InertiaHead, usePage } from '@inertiajs/vue3'

const props = withDefaults(
    defineProps<{
        title: string
        description?: string
    }>(),
    {
        description: 'A Laravel starter kit with Inertia, Vue, TypeScript and PrimeVue.',
    },
)

const page = usePage()
</script>

<template>
    <InertiaHead :title="props.title">
        <meta
            head-key="og:title"
            property="og:title"
            :content="props.title || page.props.config.appName"
        />
        <meta
            head-key="description"
            name="description"
            :content="props.description"
        />
        <meta
            head-key="og:description"
            property="og:description"
            :content="props.description"
        />
        <slot />
    </InertiaHead>
</template>
