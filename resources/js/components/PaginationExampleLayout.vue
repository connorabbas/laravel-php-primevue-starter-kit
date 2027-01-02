<script setup lang="ts">
import PageTitleSection from '@/components/PageTitleSection.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { route } from '@/utils/route'

const props = defineProps<{
    title: string
    processing: boolean
}>()

const breadcrumbs = [{ label: 'Dashboard', route: route('dashboard') }, { label: props.title }]
</script>

<template>
    <div>
        <AppLayout
            :title
            :breadcrumbs
            description="Server-side pagination with Laravel, Inertia and PrimeVue."
        >
            <section
                class="flex flex-col gap-4"
                :aria-label="title"
                :aria-busy="processing"
            >
                <PageTitleSection>
                    <template #title>{{ title }}</template>
                    <template
                        v-if="$slots.end"
                        #end
                    >
                        <div class="flex flex-wrap items-center justify-end gap-3">
                            <slot name="end" />
                        </div>
                    </template>
                </PageTitleSection>
                <slot />
            </section>
        </AppLayout>
    </div>
</template>
