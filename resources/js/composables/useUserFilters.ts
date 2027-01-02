import { computed, ref } from 'vue'

type UserQuery = App.Data.Users.UserIndexQueryData
export type UserFilters = Omit<UserQuery, 'page' | 'perPage' | 'sort'>

export interface UserFilterDraft {
    search: string
    userIds: string[] | null
    verified: boolean | null
    verifiedAt: Date | null
    createdFrom: Date | null
    createdUntil: Date | null
}

const emptyFilters: UserFilters = {
    search: null,
    userIds: null,
    verified: null,
    verifiedAt: null,
    createdFrom: null,
    createdUntil: null,
}

export function useUserFilters(
    applied: () => UserQuery,
    applyQuery: (filters: UserFilters, onSuccess: () => void) => void,
) {
    const visible = ref(false)
    const draft = ref(toDraft(emptyFilters))
    const showErrors = ref(false)

    const activeFilterCount = computed(() => {
        const filters = applied()
        return [
            filters.search,
            filters.userIds?.length,
            filters.verified !== null,
            filters.verifiedAt,
            filters.createdFrom || filters.createdUntil,
        ].filter(Boolean).length
    })

    function open(): void {
        draft.value = toDraft(applied())
        showErrors.value = false
        visible.value = true
    }

    function submit(filters: UserFilters): void {
        showErrors.value = true
        applyQuery(filters, () => {
            visible.value = false
        })
    }

    function apply(): void {
        const { search, userIds, verified, verifiedAt, createdFrom, createdUntil } = draft.value
        submit({
            search: search.trim() || null,
            userIds: userIds?.length ? [...userIds] : null,
            verified,
            verifiedAt: toCalendarString(verifiedAt),
            createdFrom: toCalendarString(createdFrom),
            createdUntil: toCalendarString(createdUntil),
        })
    }

    function clear(): void {
        submit(emptyFilters)
    }

    return { visible, draft, activeFilterCount, showErrors, open, apply, clear }
}

function toDraft(filters: UserFilters): UserFilterDraft {
    return {
        search: filters.search ?? '',
        userIds: [...(filters.userIds ?? [])],
        verified: filters.verified,
        verifiedAt: fromCalendarString(filters.verifiedAt),
        createdFrom: fromCalendarString(filters.createdFrom),
        createdUntil: fromCalendarString(filters.createdUntil),
    }
}

function fromCalendarString(value: string | null): Date | null {
    if (value === null) {
        return null
    }

    return new Date(`${value}T00:00:00`)
}

function toCalendarString(date: Date | null): string | null {
    if (date === null) {
        return null
    }

    const year = String(date.getFullYear()).padStart(4, '0')
    const month = String(date.getMonth() + 1).padStart(2, '0')
    const day = String(date.getDate()).padStart(2, '0')

    return `${year}-${month}-${day}`
}
