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
    showPaginationExamples: boolean
    auth: AuthProps
    config: ConfigProps
}
