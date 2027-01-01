---
paths:
  - 'routes/**'
---

# Routes

## Follow Laravel resource conventions
Use Laravel resource route names and URI conventions for new resources, including nested and singleton resources where applicable. Keep the existing `welcome` route as the named home destination.

## Regenerate named routes
Run `php artisan typescript:transform` after changing a named route's name or parameters. Include generated changes with the route changes and use `route` from `@/utils/route` in the frontend.
