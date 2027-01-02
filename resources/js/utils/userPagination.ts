type UserSort = App.Enums.UserSort
type UserSortField = keyof Pick<App.Data.UserData, 'createdAt' | 'name' | 'email'>
type SortOrder = 1 | -1

export const defaultUserSort: UserSort = 'newest'
export const paginatorTemplate =
    'FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport RowsPerPageDropdown'
export const currentPageReportTemplate = 'Showing {first} to {last} of {totalRecords} records'
export const verificationOptions = [
    { label: 'Any status', value: null },
    { label: 'Verified', value: true },
    { label: 'Unverified', value: false },
]
const standardPageSizes = [10, 25, 50]

export function pageSizes(currentRows: number): number[] {
    return standardPageSizes.includes(currentRows)
        ? standardPageSizes
        : [...standardPageSizes, currentRows].sort((left, right) => left - right)
}
export const userSortOptions = [
    { value: 'newest', label: 'Newest' },
    { value: 'oldest', label: 'Oldest' },
    { value: 'name_asc', label: 'Name (A-Z)' },
    { value: 'name_desc', label: 'Name (Z-A)' },
    { value: 'email_asc', label: 'Email (A-Z)' },
    { value: 'email_desc', label: 'Email (Z-A)' },
] satisfies { value: UserSort; label: string }[]

export interface UserTableSort {
    field: UserSortField
    order: SortOrder
}

const tableSorts: Record<UserSort, UserTableSort> = {
    newest: { field: 'createdAt', order: -1 },
    oldest: { field: 'createdAt', order: 1 },
    name_asc: { field: 'name', order: 1 },
    name_desc: { field: 'name', order: -1 },
    email_asc: { field: 'email', order: 1 },
    email_desc: { field: 'email', order: -1 },
}

export function toUserTableSort(sort: UserSort): UserTableSort {
    return tableSorts[sort]
}

export function fromUserTableSort(field: unknown, order: unknown): UserSort | undefined {
    if (order == null || order === 0) {
        return defaultUserSort
    }

    return userSortOptions.find(({ value }) => tableSorts[value].field === field && tableSorts[value].order === order)
        ?.value
}
