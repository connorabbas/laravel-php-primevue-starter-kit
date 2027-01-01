import type { RequestPayload, VisitOptions } from '@inertiajs/core'

export interface AuthProps {
    user: App.Data.UserData | null
}

export type FlashProps = Partial<Record<`${string}_message` | `${string}_toast`, string | null>>

export interface ConfigProps {
    appName: string
    timezone: string
}

export type SharedPageProps = {
    colorScheme: 'auto' | 'light' | 'dark'
    currentRouteName: string | null
    auth: AuthProps
    config: ConfigProps
    queryParams: Record<string, unknown>
}

export type InertiaRouterFetchCallbacks<T extends RequestPayload = RequestPayload> = Pick<
    VisitOptions<T>,
    'onSuccess' | 'onError' | 'onFinish'
>

export type PaginatedDataVisitPayload = RequestPayload & {
    filters: any
    page: number
    rows: number
    sortField: string
    sortOrder: number
}
