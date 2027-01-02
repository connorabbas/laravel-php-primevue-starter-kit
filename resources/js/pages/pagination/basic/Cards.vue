<script setup lang="ts">
import { RotateCcw } from '@lucide/vue'
import PaginationExampleLayout from '@/components/PaginationExampleLayout.vue'
import PaginationUserCards from '@/components/PaginationUserCards.vue'
import { usePaginatedQuery } from '@/composables/usePaginatedQuery'
import type { LengthAwarePaginator } from '@/types'
import { route } from '@/utils/route'
import { currentPageReportTemplate, pageSizes, paginatorTemplate } from '@/utils/userPagination'

const props = defineProps<{
    users: LengthAwarePaginator<App.Data.UserData>
    query: App.Data.PaginatedData
}>()

const { controlFirst, controlRows, processing, onPage, resetQuery } = usePaginatedQuery({
    route: route('pagination.basic.cards'),
    serverQuery: () => props.query,
    paginator: () => props.users,
    only: ['users', 'query'],
})
</script>

<template>
    <PaginationExampleLayout
        title="Basic Paginator"
        :processing
    >
        <template #end>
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
