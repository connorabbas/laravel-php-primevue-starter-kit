<script setup lang="ts">
import type { Errors } from '@inertiajs/core'
import { Funnel } from '@lucide/vue'
import { computed, useId, useTemplateRef } from 'vue'
import InputErrors from '@/components/InputErrors.vue'
import { type UserFilters, useUserFilters } from '@/composables/useUserFilters'
import { verificationOptions } from '@/utils/userPagination'

type UserQuery = App.Data.Users.UserIndexQueryData

const props = defineProps<{
    query: UserQuery
    options: App.Data.FilterOptionData[]
    processing: boolean
    errors: Errors
    applyQuery: (filters: UserFilters, onSuccess: () => void) => void
}>()

const { visible, draft, activeFilterCount, showErrors, open, apply, clear } = useUserFilters(
    () => props.query,
    (filters, onSuccess) => props.applyQuery(filters, onSuccess),
)

const id = useId()
const filterControls = useTemplateRef<HTMLElement>('filter-controls')
const fieldErrors = computed<Errors>(() => (showErrors.value ? props.errors : {}))
const userIdsError = computed(
    () =>
        fieldErrors.value.userIds ??
        Object.entries(fieldErrors.value).find(([field]) => field.startsWith('userIds.'))?.[1],
)

function restoreFocus(): void {
    filterControls.value?.querySelector('button')?.focus()
}
</script>

<template>
    <div ref="filter-controls">
        <Button
            :label="activeFilterCount ? `Filter (${activeFilterCount})` : 'Filter'"
            aria-haspopup="dialog"
            :aria-expanded="visible"
            :aria-controls="visible ? `${id}-drawer` : undefined"
            severity="secondary"
            :disabled="processing"
            @click="open"
        >
            <template #icon>
                <Funnel
                    :size="16"
                    aria-hidden="true"
                />
            </template>
        </Button>
        <Drawer
            :id="`${id}-drawer`"
            v-model:visible="visible"
            header="Filter users"
            aria-label="Filter users"
            position="right"
            blockScroll
            :showCloseIcon="!processing"
            :dismissable="!processing"
            :closeOnEscape="!processing"
            class="w-full! sm:w-md!"
            @after-hide="restoreFocus"
        >
            <form
                :id="`${id}-form`"
                class="flex flex-col gap-4"
                @submit.prevent="apply"
            >
                <div class="flex flex-col gap-1">
                    <label :for="`${id}-search`">Name or email</label>
                    <InputText
                        :id="`${id}-search`"
                        v-model="draft.search"
                        :maxlength="100"
                        :invalid="!!fieldErrors.search"
                        :disabled="processing"
                        autofocus
                    />
                    <InputErrors :errors="fieldErrors.search" />
                </div>

                <div class="flex flex-col gap-1">
                    <label :for="`${id}-users`">Users (up to 20)</label>
                    <MultiSelect
                        v-model="draft.userIds"
                        :inputId="`${id}-users`"
                        :options
                        optionLabel="label"
                        optionValue="value"
                        placeholder="Any user"
                        :selectionLimit="20"
                        :maxSelectedLabels="2"
                        :invalid="!!userIdsError"
                        :disabled="processing"
                        filter
                        showClear
                        :showToggleAll="false"
                    />
                    <InputErrors :errors="userIdsError" />
                </div>

                <div class="flex flex-col gap-1">
                    <label :for="`${id}-status`">Verification status</label>
                    <Select
                        v-model="draft.verified"
                        :inputId="`${id}-status`"
                        :options="verificationOptions"
                        optionLabel="label"
                        optionValue="value"
                        placeholder="Any status"
                        :invalid="!!fieldErrors.verified"
                        :disabled="processing"
                    />
                    <InputErrors :errors="fieldErrors.verified" />
                </div>

                <div class="flex flex-col gap-1">
                    <label :for="`${id}-verified-at`">Verification date</label>
                    <DatePicker
                        v-model="draft.verifiedAt"
                        :inputId="`${id}-verified-at`"
                        dateFormat="yy-mm-dd"
                        :invalid="!!fieldErrors.verifiedAt"
                        :disabled="processing"
                        :manualInput="false"
                        showButtonBar
                        showClear
                    />
                    <InputErrors :errors="fieldErrors.verifiedAt" />
                </div>

                <fieldset class="grid gap-3 sm:grid-cols-2">
                    <legend class="mb-1">Creation date range</legend>
                    <div class="flex min-w-0 flex-col gap-1">
                        <label :for="`${id}-created-from`">From</label>
                        <DatePicker
                            v-model="draft.createdFrom"
                            :inputId="`${id}-created-from`"
                            dateFormat="yy-mm-dd"
                            :invalid="!!fieldErrors.createdFrom"
                            :disabled="processing"
                            :manualInput="false"
                            showButtonBar
                            showClear
                        />
                        <InputErrors :errors="fieldErrors.createdFrom" />
                    </div>
                    <div class="flex min-w-0 flex-col gap-1">
                        <label :for="`${id}-created-until`">Through</label>
                        <DatePicker
                            v-model="draft.createdUntil"
                            :inputId="`${id}-created-until`"
                            dateFormat="yy-mm-dd"
                            :invalid="!!fieldErrors.createdUntil"
                            :disabled="processing"
                            :manualInput="false"
                            showButtonBar
                            showClear
                        />
                        <InputErrors :errors="fieldErrors.createdUntil" />
                    </div>
                </fieldset>
            </form>
            <template #footer>
                <div class="flex flex-wrap justify-end gap-3">
                    <Button
                        type="button"
                        label="Cancel"
                        severity="secondary"
                        :disabled="processing"
                        @click="visible = false"
                    />
                    <Button
                        type="button"
                        label="Clear filters"
                        severity="secondary"
                        :disabled="processing"
                        @click="clear"
                    />
                    <Button
                        type="submit"
                        :form="`${id}-form`"
                        label="Apply filters"
                        :loading="processing"
                    />
                </div>
            </template>
        </Drawer>
    </div>
</template>
