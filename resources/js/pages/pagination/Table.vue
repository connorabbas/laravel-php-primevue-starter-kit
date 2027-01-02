<script setup lang="ts">
import { RotateCcw } from '@lucide/vue'
import PaginationExampleLayout from '@/components/PaginationExampleLayout.vue'
import UserFilters from '@/components/UserFilters.vue'
import { useDataTableQuery } from '@/composables/useDataTableQuery'
import type { LengthAwarePaginator } from '@/types'
import { route } from '@/utils/route'
import { currentPageReportTemplate, pageSizes, paginatorTemplate } from '@/utils/userPagination'

const props = defineProps<{
    users: LengthAwarePaginator<App.Data.UserData>
    query: App.Data.Users.UserIndexQueryData
    userFilterOptions: App.Data.FilterOptionData[]
}>()

const {
    query,
    errors,
    processing,
    controlFirst,
    controlRows,
    onPage,
    onSort,
    sortField,
    sortOrder,
    applyQuery,
    resetQuery,
} = useDataTableQuery({
    route: route('pagination.table'),
    serverQuery: () => props.query,
    paginator: () => props.users,
    only: ['users', 'query'],
})
</script>

<template>
    <PaginationExampleLayout
        title="Advanced DataTable"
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
                    :sortField
                    :sortOrder
                    sortMode="single"
                    removableSort
                    :tableProps="{ 'aria-label': 'Users' }"
                    @page="onPage"
                    @sort="onSort"
                >
                    <template #header>
                        <div class="flex flex-wrap items-center gap-3">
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
                        </div>
                    </template>
                    <Column
                        field="name"
                        header="Name"
                        sortable
                    />
                    <Column
                        field="email"
                        header="Email"
                        sortable
                    />
                    <Column
                        field="verified"
                        header="Verified"
                    >
                        <template #body="{ data }">{{ data.emailVerifiedAt ? 'Yes' : 'No' }}</template>
                    </Column>
                    <Column
                        field="emailVerifiedAt"
                        header="Verified at"
                    >
                        <template #body="{ data }">
                            <time
                                v-if="data.emailVerifiedAt"
                                :datetime="data.emailVerifiedAt"
                                >{{ data.emailVerifiedAt.slice(0, 10) }}</time
                            >
                            <span v-else>—</span>
                        </template>
                    </Column>
                    <Column
                        field="createdAt"
                        header="Created"
                        sortable
                    >
                        <template #body="{ data }">
                            <time :datetime="data.createdAt">{{ data.createdAt.slice(0, 10) }}</time>
                        </template>
                    </Column>
                    <template #empty>No users match this query.</template>
                </DataTable>
            </template>
        </Card>
    </PaginationExampleLayout>
</template>
