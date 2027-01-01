---
paths:
  - 'app/Providers/FortifyServiceProvider.php'
---

# Providers

## Keep Fortify workflow notifications scoped
Fortify's provider may call `Inertia::flash()` for framework workflow notifications such as two-factor setup. Keep this exception narrow and preserve session `status` for Fortify's authentication and verification state.
