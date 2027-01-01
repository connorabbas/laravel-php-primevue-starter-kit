import { Check, CircleX, Info, Megaphone, TriangleAlert } from '@lucide/vue'
import type { FlashProps, PrimeVueUIColorSeverity } from '@/types'

export const flashPresentation = {
    success: { title: 'Success', icon: Check },
    info: { title: 'Information', icon: Info },
    warn: { title: 'Warning', icon: TriangleAlert },
    error: { title: 'Error', icon: CircleX },
    secondary: { title: 'Notice', icon: Megaphone },
}

function resolveFlashSeverity(key: string): PrimeVueUIColorSeverity {
    const [prefix] = key.split('_')

    switch (prefix) {
        case 'success':
        case 'info':
        case 'warn':
        case 'error':
            return prefix
        case 'warning':
            return 'warn'
        default:
            return 'secondary'
    }
}

export function flashNotifications(flash: FlashProps, placement: 'message' | 'toast') {
    return Object.entries(flash).flatMap(([key, value]) => {
        if (!key.endsWith(`_${placement}`) || typeof value !== 'string' || !value.trim()) {
            return []
        }

        const severity = resolveFlashSeverity(key)

        return [{ key, message: value.trim(), severity, ...flashPresentation[severity] }]
    })
}
