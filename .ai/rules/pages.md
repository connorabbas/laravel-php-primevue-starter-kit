---
paths:
  - 'resources/js/pages/**/*.vue'
---

# Pages

## Match resource pages to actions
Organize new resource pages by resource and action, such as `users/Index.vue` or `settings/profile/Edit.vue`. The path relative to `resources/js/pages/` must match the component name passed to Inertia, including casing. Standalone and auth pages may use descriptive names.

## Type Inertia page props
Read shared state through the augmented `usePage()`. Declare page-specific props separately with `defineProps`. Use generated `App.Data.*` types for structured payloads.

## Reuse layouts and feedback
Compose an existing public, auth, app, or settings layout where appropriate. Show layout-matching PrimeVue `Skeleton` placeholders while deferred data is loading. Page callbacks may reset local state or provide client-only feedback; leave server-driven notifications to `AppRoot.vue` and `FlashMessages.vue`.
