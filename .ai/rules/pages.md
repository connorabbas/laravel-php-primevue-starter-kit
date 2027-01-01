---
paths:
  - 'resources/js/pages/**/*.vue'
---

# Pages

## Match resource pages to actions
Organize new resource pages by resource and action, such as `users/Index.vue` or `settings/profile/Edit.vue`. The path relative to `resources/js/pages/` must match the component name passed to Inertia, including casing. Standalone and auth pages may use descriptive names.

## Type Inertia page props
Read shared state through the augmented `usePage()` when no page-specific generic is needed. Where this starter kit composes shared and local props explicitly, use `SharedPageProps<T>` from `@/types` instead of redeclaring shared fields. Use generated `App.Data.*` types for structured payloads and `LengthAwarePaginator<T>` for paginated Data objects.

## Reuse layouts and feedback
Compose an existing public, auth, app, or settings layout where appropriate. Show layout-matching PrimeVue `Skeleton` placeholders while deferred data is loading. Page callbacks may reset local state or provide client-only feedback; leave server-driven notifications to `AppRoot.vue` and `FlashMessages.vue`.

## Use DataTable for server-paginated tables
Use PrimeVue `DataTable` and `usePaginatedDataTable()` for genuinely tabular server-paginated data. Enable `lazy` when pagination, filtering, or sorting happens on the server, and wire the composable's state and handlers to the table. Put column filter controls in each `Column` component's `#filter` slot and use its `filterModel` and `filterCallback`.

## Use Paginator for server-paginated collections
For paginated, filtered, or sorted data that is not genuinely tabular, use `usePaginatedData()` with PrimeVue `Paginator`. Present results with PrimeVue components such as `Card`, use `Skeleton` placeholders that mirror the loaded layout while requests are processing, and place the paginator below the result collection. Use `pagination.value.rows` for placeholder counts, debounce text filtering with `debounceInputFilter(() => filter())`, and use `hardReset()` when clearing active filters or sorting.
