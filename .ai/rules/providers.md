---
paths:
  - 'app/Providers/FortifyServiceProvider.php'
---

# Providers

## Keep Fortify workflow notifications scoped
Use `Inertia::flash()` in Fortify's successful verification resend, password reset, and two-factor response handlers. Delegate to the original response so JSON and the framework's session `status` retain their behavior. Display server-driven notifications through the layouts and `AppRoot.vue`.
