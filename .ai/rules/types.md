---
paths:
  - 'resources/js/types/**'
---

# Types

## Organize handwritten types by domain
Keep handwritten types in the appropriate domain declaration file and re-export shared types from `types/index.d.ts`. Consume them through type imports from `@/types`. Use `global.d.ts` for global declarations and framework augmentation.

## Keep shared and generated TypeScript types aligned
Keep `SharedPageProps` and `FlashProps` in `inertia.d.ts` aligned with the server and the Inertia augmentation in `global.d.ts`. Inertia sends a single validation string per field by default. Use generated `App.Data.*` types for Data contracts and `LengthAwarePaginator<T>` from `@/types` for paginated props. Regenerate declarations and the transformer manifest with `php artisan typescript:transform`; do not hand-edit or redeclare generated contracts.
