import type { DataTableSortEvent } from 'primevue/datatable'
import type { PageState } from 'primevue/paginator'
import { computed, shallowRef, watch } from 'vue'
import { type PaginatedQueryOptions, usePaginatedQuery } from '@/composables/usePaginatedQuery'
import { fromUserTableSort, toUserTableSort, type UserTableSort } from '@/utils/userPagination'

type TableQuery = App.Data.PaginatedData & Partial<App.Data.Users.UserIndexQueryData>
type User = App.Data.UserData

export function useDataTableQuery<TQuery extends TableQuery>(options: PaginatedQueryOptions<TQuery, User>) {
    const pagination = usePaginatedQuery<TableQuery, User>(options)
    const pendingSort = shallowRef<Partial<UserTableSort>>()
    const confirmedSort = computed(() => {
        const sort = pagination.query.value.sort
        return sort === undefined ? undefined : toUserTableSort(sort)
    })
    const visibleSort = computed(() => pendingSort.value ?? confirmedSort.value)
    const sortField = computed(() => visibleSort.value?.field)
    const sortOrder = computed(() => visibleSort.value?.order)

    watch(pagination.processing, (busy) => {
        if (!busy) {
            pendingSort.value = undefined
        }
    })

    function onPage(event: Pick<PageState, 'page' | 'rows'>): void {
        pendingSort.value = undefined
        pagination.onPage(event)
    }

    function onSort(event: DataTableSortEvent): void {
        if (!confirmedSort.value) {
            return
        }
        const sort = fromUserTableSort(event.sortField, event.sortOrder)
        if (sort === undefined) {
            return
        }

        // A cleared sort briefly has no indicator, even when the server default is unchanged.
        const requestedSort = event.sortOrder ? toUserTableSort(sort) : {}
        pendingSort.value = requestedSort
        pagination.applyQuery({ sort })
    }

    return {
        ...pagination,
        query: computed(() => pagination.query.value as TQuery),
        onPage,
        onSort,
        sortField,
        sortOrder,
    }
}
