---
paths:
  - 'resources/js/**'
---

# JavaScript and TypeScript

## Use the generated route helper
Import `route` from `@/utils/route` for named application routes. Use `/` for the home page in Vue; the server-side `index` route is excluded because the generator prepends a slash to every route. Do not use a global route helper, pass route tables as page props, or hand-edit the generated helper. Keep signed and emailed URLs server-generated and avoid prefetching token-bearing links. Run `php artisan typescript:transform` after route signature changes.

## Use the project menu item type
Type menu models as `MenuItem[]` using `MenuItem` from `@/types`, not `primevue/menuitem`. Use `route` for Inertia navigation, `lucideIcon` for Lucide component icons, `lucideIconClass` for icon classes, and `active` where a wrapper requires explicit active state.

## Reuse installed utilities and type definitions
Check existing helpers and `package.json` before writing utilities or relying on a transitive dependency. VueUse helpers that register cleanup need an active effect scope or explicit cleanup. Ask before adding dependencies. Put new handwritten shared types in the relevant domain file under `resources/js/types/`; use `App.Data.*` for generated contracts.

## Preserve Inertia SSR compatibility
Keep browser globals out of module scope and server-rendered setup. Start with deterministic state and initialize browser-only values after mount or in client-only handlers. For frontend changes, run `npm run format:check`, `npm run lint`, `npm run typecheck`, and the appropriate Vite Plus build. Use `npm run build:ssr` to check both bundles when changing SSR-sensitive code. Use `npm run format` and `npm run lint:fix` to apply fixes.
