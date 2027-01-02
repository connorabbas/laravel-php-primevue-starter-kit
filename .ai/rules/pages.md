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

## Use server-driven pagination
- Follow the examples in `resources/js/pages/pagination/`. Validate the GET query with a Spatie Data DTO, apply filters and allow-listed sorting in Laravel, and return the effective `query` and a length-aware paginator of Data objects as deferred props. Keep ordering stable with an ID tie-breaker.
- Use `usePaginatedQuery` for a standalone PrimeVue `Paginator` or `useDataTableQuery` for a lazy `DataTable`. Bind their page controls and native `CurrentPageReport`; let the composables convert PrimeVue's zero-based page and reconcile failed visits.
- Use the named route and reload only the result and query props. Keep drawer edits in a separate draft until Apply. Page changes push history; size, filter, and sort changes replace the current entry and reset to page 1. Send flat query fields and serialize calendar dates as `Y-m-d`.
