import type { SharedPageProps, FlashProps } from './'

// Extend ImportMeta interface for Vite...
declare global {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME?: string
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        errorValueType: string
        flashDataType: FlashProps
        sharedPageProps: SharedPageProps
    }
}
