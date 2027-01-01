---
paths:
  - 'bootstrap/app.php'
---

# Bootstrap

## Centralize Inertia error presentation
Keep status-specific error details in `config/errors.php`. The exception responder renders the Inertia `Error` page for navigation errors, redirects back with `warn_message` for expired sessions (419), and returns `ErrorToastResponseData` for Inertia mutations handled by the toast branch. Keep that payload aligned with the global `httpException` listener in `AppRoot.vue` and preserve debug-mode responses.
