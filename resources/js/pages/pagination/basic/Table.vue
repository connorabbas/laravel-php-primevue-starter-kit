<script setup lang="ts">
import { RotateCcw } from '@lucide/vue'
import PaginationExampleLayout from '@/components/PaginationExampleLayout.vue'
import { useDataTableQuery } from '@/composables/useDataTableQuery'
import type { LengthAwarePaginator } from '@/types'
import { route } from '@/utils/route'
import { currentPageReportTemplate, pageSizes, paginatorTemplate } from '@/utils/userPagination'

const props = defineProps<{
    users: LengthAwarePaginator<App.Data.UserData>
    query: App.Data.PaginatedData
}>()

const { controlFirst, controlRows, processing, onPage, resetQuery } = useDataTableQuery({
    route: route('pagination.basic.table'),
    serverQuery: () => props.query,
    paginator: () => props.users,
    only: ['users', 'query'],
})
</script>

<template>
    <PaginationExampleLayout
        title="Basic DataTable"
        :processing
    >
        <Card>
            <template #content>
                <DataTable
                    lazy
                    paginator
                    :paginatorTemplate
                    :currentPageReportTemplate
                    dataKey="id"
                    :value="users.data"
                    :first="controlFirst"
                    :rows="controlRows"
                    :totalRecords="users.total"
                    :rowsPerPageOptions="pageSizes(controlRows)"
                    :loading="processing"
                    :tableProps="{ 'aria-label': 'Users' }"
                    @page="onPage"
                >
                    <template #header>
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
                    <Column
                        field="name"
                        header="Name"
                    />
                    <Column
                        field="email"
                        header="Email"
                    />
                    <template #empty>No users to display.</template>
                </DataTable>
            </template>
        </Card>
    </PaginationExampleLayout>
</template>
