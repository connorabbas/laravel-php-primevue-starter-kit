<script setup lang="ts">
import { RotateCcw } from '@lucide/vue'
import { ref, useId, watch } from 'vue'
import PaginationExampleLayout from '@/components/PaginationExampleLayout.vue'
import PaginationUserCards from '@/components/PaginationUserCards.vue'
import UserFilters from '@/components/UserFilters.vue'
import { usePaginatedQuery } from '@/composables/usePaginatedQuery'
import type { LengthAwarePaginator } from '@/types'
import { route } from '@/utils/route'
import { currentPageReportTemplate, pageSizes, paginatorTemplate, userSortOptions } from '@/utils/userPagination'

const props = defineProps<{
    users: LengthAwarePaginator<App.Data.UserData>
    query: App.Data.Users.UserIndexQueryData
    userFilterOptions: App.Data.FilterOptionData[]
}>()

const { query, errors, processing, controlFirst, controlRows, onPage, applyQuery, resetQuery } = usePaginatedQuery({
    route: route('pagination.cards'),
    serverQuery: () => props.query,
    paginator: () => props.users,
    only: ['users', 'query'],
})

const sortLabelId = useId()
const selectedSort = ref(query.value.sort)

watch(query, (confirmed) => {
    selectedSort.value = confirmed.sort
})

function setSort(sort: App.Enums.UserSort): void {
    selectedSort.value = sort
    applyQuery({ sort })
}
</script>

<template>
    <PaginationExampleLayout
        title="Advanced Paginator"
        :processing
    >
        <template #end>
            <UserFilters
                :query
                :options="userFilterOptions"
                :processing
                :errors
                :applyQuery
            />
            <Button
                label="Reset"
                severity="secondary"
                :disabled="processing"
                @click="resetQuery"
            >
                <template #icon>
                    <RotateCcw
                        :size="16"
                        aria-hidden="true"
                    />
                </template>
            </Button>
            <InputGroup class="w-auto!">
                <InputGroupAddon>
                    <span
                        :id="sortLabelId"
                        class="whitespace-nowrap"
                        >Sort by</span
                    >
                </InputGroupAddon>
                <Select
                    :ariaLabelledby="sortLabelId"
                    :modelValue="selectedSort"
                    :options="userSortOptions"
                    optionLabel="label"
                    optionValue="value"
                    class="min-w-36"
                    :disabled="processing"
                    @update:modelValue="setSort"
                />
            </InputGroup>
        </template>
        <PaginationUserCards
            :users="users.data"
            :processing
        />
        <Paginator
            :template="paginatorTemplate"
            :currentPageReportTemplate
            :first="controlFirst"
            :rows="controlRows"
            :totalRecords="users.total"
            :rowsPerPageOptions="pageSizes(controlRows)"
            @page="onPage"
        />
    </PaginationExampleLayout>
</template>
