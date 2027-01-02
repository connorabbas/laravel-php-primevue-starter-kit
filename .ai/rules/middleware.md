---
paths:
  - 'app/Http/Middleware/**'
---

# Middleware

## Keep shared Inertia auth props aligned
The shared Inertia `auth.user` prop is `App\Data\UserData|null`. Keep `HandleInertiaRequests` and the frontend Inertia type declarations aligned when the authenticated user payload changes.
