import type { CancelToken, Errors } from '@inertiajs/core'
import { router } from '@inertiajs/vue3'
import type { PageState } from 'primevue/paginator'
import { computed, nextTick, onScopeDispose, ref, shallowRef, watch } from 'vue'
import type { LengthAwarePaginator } from '@/types'

type PaginatedQuery = App.Data.PaginatedData
type PagePosition = Pick<PageState, 'first' | 'rows'>
type QueryParam = string | number

export interface PaginatedQueryOptions<TQuery, TItem> {
    route: string
    serverQuery: () => TQuery
    paginator: () => LengthAwarePaginator<TItem>
    only: string[]
}

export function usePaginatedQuery<TQuery extends PaginatedQuery, TItem>(options: PaginatedQueryOptions<TQuery, TItem>) {
    const query = shallowRef(cloneQuery(options.serverQuery()))
    const processing = ref(false)
    const errors = shallowRef<Errors>({})
    const pendingPosition = shallowRef<PagePosition>()
    let visitSequence = 0
    let cancelToken: CancelToken | undefined

    const first = computed(() => (options.paginator().current_page - 1) * options.paginator().per_page)
    const controlFirst = computed(() => pendingPosition.value?.first ?? first.value)
    const controlRows = computed(() => pendingPosition.value?.rows ?? options.paginator().per_page)

    watch(options.serverQuery, (nextQuery) => {
        query.value = cloneQuery(nextQuery)
    })

    onScopeDispose(() => {
        visitSequence++
        cancelToken?.cancel()
    })

    function setPage(page: number): void {
        visit({ ...query.value, page }, false)
    }

    function setPerPage(perPage: number): void {
        visit({ ...query.value, perPage, page: 1 }, true)
    }

    function onPage(event: Pick<PageState, 'page' | 'rows'>): void {
        const { current_page, per_page } = options.paginator()

        if (event.rows !== per_page) {
            setPerPage(event.rows)
            return
        }

        const page = event.page + 1

        if (page !== current_page || processing.value) {
            setPage(page)
        }
    }

    function applyQuery(changes: Partial<TQuery>, onSuccess?: () => void): void {
        visit({ ...query.value, ...changes, page: 1 }, true, onSuccess)
    }

    function resetQuery(): void {
        visit(undefined, true)
    }

    function visit(nextQuery: TQuery | undefined, replace: boolean, onSuccess?: () => void): void {
        const visitId = ++visitSequence
        cancelToken?.cancel()
        cancelToken = undefined
        let started = false

        processing.value = true
        errors.value = {}
        pendingPosition.value = nextQuery
            ? { first: (nextQuery.page - 1) * nextQuery.perPage, rows: nextQuery.perPage }
            : undefined

        async function finish(): Promise<void> {
            // Flush the requested control values before restoring the confirmed props.
            // PrimeVue may have already mutated its internal values in the event handler.
            await nextTick()
            if (visitId === visitSequence) {
                query.value = cloneQuery(options.serverQuery())
                pendingPosition.value = undefined
                processing.value = false
                cancelToken = undefined
            }
        }

        router.get(options.route, serializeQuery(nextQuery), {
            only: options.only,
            preserveState: true,
            preserveScroll: true,
            replace,
            onCancelToken: (token) => {
                cancelToken = token
            },
            onStart: () => {
                started = true
            },
            onSuccess: () => {
                if (visitId === visitSequence) {
                    onSuccess?.()
                    window.scrollTo({ top: 0, behavior: 'instant' })
                }
            },
            onError: (validationErrors) => {
                if (visitId === visitSequence) {
                    errors.value = validationErrors
                }
            },
            onFinish: finish,
        })

        // A global Inertia before listener can veto the visit without firing finish.
        if (!started) {
            void finish()
        }
    }

    return {
        query,
        processing,
        errors,
        first,
        controlFirst,
        controlRows,
        onPage,
        setPage,
        setPerPage,
        applyQuery,
        resetQuery,
    }
}

function cloneQuery<TQuery extends PaginatedQuery>(query: TQuery): TQuery {
    return Object.fromEntries(
        Object.entries(query).map(([key, value]) => [key, Array.isArray(value) ? [...value] : value]),
    ) as TQuery
}

function serializeQuery(query: PaginatedQuery | undefined): Record<string, QueryParam | QueryParam[]> {
    const params: Record<string, QueryParam | QueryParam[]> = {}
    for (const [key, value] of Object.entries(query ?? {})) {
        if (Array.isArray(value)) {
            const items = value.map(serializeScalar).filter((item) => item !== undefined)
            if (items.length > 0) {
                params[key] = items
            }
            continue
        }

        const item = serializeScalar(value)
        if (item !== undefined) {
            params[key] = item
        }
    }
    return params
}

function serializeScalar(value: unknown): QueryParam | undefined {
    if (typeof value === 'boolean') {
        return value ? '1' : '0'
    }
    if (typeof value === 'number' || (typeof value === 'string' && value !== '')) {
        return value
    }
}
