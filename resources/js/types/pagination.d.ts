export interface LengthAwarePaginator<T> {
    data: T[]
    current_page: number
    per_page: number
    last_page: number
    total: number
    from: number | null
    to: number | null
    path: string
    first_page_url: string
    last_page_url: string
    next_page_url: string | null
    prev_page_url: string | null
    links: {
        url: string | null
        label: string
        active: boolean
        page?: number | null
    }[]
}
