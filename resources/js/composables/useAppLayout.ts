import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { usePage, useForm } from '@inertiajs/vue3'
import {
    LayoutGrid,
    House,
    Info,
    Settings,
    LogOut,
    ExternalLink,
    FileSearch,
    FolderGit2,
    ListOrdered,
    Table2,
} from '@lucide/vue'
import { MenuItem } from '@/types'
import { route } from '@/utils/route'

export function useAppLayout() {
    const page = usePage()
    const currentRoute = computed(() => page.props.currentRouteName)
    const paginationExamples = [
        { label: 'Basic DataTable', name: 'pagination.basic.table', icon: Table2 },
        { label: 'Basic Paginator', name: 'pagination.basic.cards', icon: LayoutGrid },
        { label: 'Advanced DataTable', name: 'pagination.table', icon: Table2 },
        { label: 'Advanced Paginator', name: 'pagination.cards', icon: LayoutGrid },
    ] as const

    // Menu items
    const menuItems = computed<MenuItem[]>(() => [
        {
            key: 'home',
            label: 'Home',
            lucideIcon: House,
            route: '/',
            active: currentRoute.value === 'index',
        },
        {
            key: 'dashboard',
            label: 'Dashboard',
            lucideIcon: LayoutGrid,
            route: route('dashboard'),
            active: currentRoute.value == 'dashboard',
        },
        ...(page.props.showPaginationExamples
            ? [
                  {
                      key: 'pagination',
                      label: 'Pagination',
                      lucideIcon: ListOrdered,
                      active: currentRoute.value?.startsWith('pagination.'),
                      items: paginationExamples.map(({ label, name, icon }) => ({
                          key: name,
                          label,
                          lucideIcon: icon,
                          route: route(name),
                          active: currentRoute.value === name,
                      })),
                  },
              ]
            : []),
        {
            key: 'resources',
            label: 'Resources',
            lucideIcon: Info,
            items: [
                {
                    key: 'resources-laravel',
                    label: 'Laravel PHP Docs',
                    url: 'https://laravel.com/php/docs/master',
                    target: '_blank',
                    lucideIcon: ExternalLink,
                },
                {
                    key: 'resources-primevue',
                    label: 'PrimeVue Docs',
                    url: 'https://v4.primevue.org/',
                    target: '_blank',
                    lucideIcon: ExternalLink,
                },
                {
                    key: 'resources-starter-docs',
                    label: 'Starter Kit Docs',
                    url: 'https://connorabbas.github.io/laravel-primevue-starter-kit-docs/',
                    target: '_blank',
                    lucideIcon: FileSearch,
                },
                {
                    key: 'resources-starter-repo',
                    label: 'Starter Kit Repo',
                    url: 'https://github.com/connorabbas/laravel-primevue-starter-kit',
                    target: '_blank',
                    lucideIcon: FolderGit2,
                },
            ],
        },
    ])

    // Check/set expanded PanelMenu items based on active status, for non-persistent layouts
    const expandedKeys = ref<Record<string, boolean>>({})
    const updateExpandedKeys = () => {
        const keys: Record<string, boolean> = {}
        const hasActiveChild = (item: MenuItem): boolean => {
            if (item.items) {
                for (const child of item.items) {
                    if (hasActiveChild(child)) {
                        if (item.key) keys[item.key] = true
                        return true
                    }
                }
            }
            return !!item.active
        }
        menuItems.value.forEach(hasActiveChild)
        expandedKeys.value = keys
    }
    watch(
        currentRoute,
        () => {
            updateExpandedKeys()
        },
        { immediate: true },
    )

    const logoutForm = useForm({})
    const logout = () => {
        logoutForm.post(route('logout'))
    }
    const userMenuItems: MenuItem[] = [
        {
            label: 'Settings',
            route: route('profile.edit'),
            lucideIcon: Settings,
        },
        {
            separator: true,
        },
        {
            label: 'Log out',
            lucideIcon: LogOut,
            command: () => logout(),
        },
    ]

    // Mobile drawer menu
    const mobileMenuOpen = ref(false)
    if (typeof window !== 'undefined') {
        const windowWidth = ref(window.innerWidth)
        const updateWidth = () => {
            windowWidth.value = window.innerWidth
        }
        onMounted(() => {
            window.addEventListener('resize', updateWidth)
        })
        onUnmounted(() => {
            window.removeEventListener('resize', updateWidth)
        })
        watch(windowWidth, (newWidth) => {
            if (newWidth > 1024) {
                mobileMenuOpen.value = false
            }
        })
    }

    return {
        currentRoute,
        menuItems,
        expandedKeys,
        userMenuItems,
        mobileMenuOpen,
        logout,
    }
}
