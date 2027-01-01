---
paths:
  - 'bootstrap/app.php'
---

# Bootstrap

## Centralize Inertia error presentation
Keep status-specific error details and Lucide icon identifiers in `config/errors.php`. The exception responder renders the Inertia `Error` page with shared props for navigation errors, redirects back with `warn_message` for expired browser sessions (419), and returns `ErrorToastResponseData` for Inertia mutations handled by the toast branch. Keep that payload aligned with the global `httpException` listener in `AppRoot.vue` and preserve API, ordinary JSON, and debug-mode responses.
