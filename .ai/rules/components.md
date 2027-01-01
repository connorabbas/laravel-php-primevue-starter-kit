---
paths:
  - 'resources/js/components/**'
  - 'resources/js/layouts/**'
  - 'resources/js/composables/useAppLayout.ts'
---

# Components and layouts

## Centralize application feedback
Keep the shared PrimeVue `Toast` and client-side Inertia flash, HTTP exception, and network error listeners in `AppRoot.vue`. Render inline notices with `FlashMessages.vue` in app layouts, the auth layout, and the public home page, using the shared presentation in `utils/flash.ts`. Page callbacks may reset local UI state; leave server-driven feedback to the shared listeners. Use manual toasts for client-only actions such as copying to the clipboard.

## Reuse layouts and navigation
Layouts own the application chrome. Keep shared navigation and account items in `useAppLayout()` so the header and sidebar offer the same destinations. Log out with `POST`. Keep mobile navigation keyboard accessible, close it after navigation, and restore focus to a sensible element when dismissed.

## Preserve the PrimeVue menu wrappers
The hand-written templates in `resources/js/components/router-link-menus/` adapt PrimeVue menus, menubars, breadcrumbs, tabs, tiered menus, context menus, and panel menus. Keep `route` items on Inertia links and preserve the appropriate behavior for external links and action items. When editing a wrapper, check the underlying PrimeVue v4 slots and preserve active state, Lucide icons, keyboard interaction, and accessibility attributes.
