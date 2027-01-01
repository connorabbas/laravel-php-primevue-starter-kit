---
paths:
  - 'routes/**'
---

# Routes

## Follow Laravel resource conventions
Use Laravel resource route names and URI conventions for new resources, including nested and singleton resources where applicable. Keep `index` public and protect `dashboard` with `auth` and `verified`.

## Regenerate named routes
Run `php artisan typescript:transform` after changing a named route's name or parameters. Include generated changes with the route changes and use `route` from `@/utils/route` in the frontend.
