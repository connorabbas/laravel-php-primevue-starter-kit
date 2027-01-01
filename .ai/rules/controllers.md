---
paths:
  - 'app/Http/Controllers/**'
---

# Controllers

## Keep controllers focused on HTTP transport
Read validated input, call an injected service or existing action, and return a response. Use standard resource actions for new controllers (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`). Split distinct resources rather than adding unrelated actions to a controller. Inject collaborators through the constructor or action parameters instead of resolving or constructing them inside an action.

## Transform controller response data
Convert models and structured props to Data objects before passing them to `Inertia::render(...)`. Simple scalars and lists may remain in the prop map. For paginated props, follow the [Data rules](data.md#organize-data-objects-by-domain).

## Use Inertia flash and centralized error handling
Use `Inertia::flash()` with `<severity>_toast` for global toasts and `<severity>_message` for inline messages. Use `success`, `info`, `warn`, or `error`; unknown prefixes fall back to `secondary`. Avoid ad hoc Inertia notification props or session keys, and leave Fortify's session `status` to Fortify. Abort or throw for HTTP errors so `bootstrap/app.php` handles presentation.
