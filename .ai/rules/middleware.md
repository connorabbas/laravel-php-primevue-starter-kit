---
paths:
  - 'app/Http/Middleware/**'
---

# Middleware

## Keep shared Inertia auth and query props aligned
The shared Inertia `auth.user` prop is `App\Data\UserData|null`. Keep `HandleInertiaRequests` and the frontend Inertia type declarations aligned when the authenticated user payload changes. Keep the `queryParams` shared prop available because the starter kit's pagination composables use it to initialize and reset request state.
