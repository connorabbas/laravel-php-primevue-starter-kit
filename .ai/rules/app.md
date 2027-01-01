---
paths:
  - 'app/**'
---

# App

## Use typed objects between application layers
Use typed Data objects or value objects for internal structured payloads; do not pass associative arrays between application layers. Flat or list arrays are allowed when documented with generics, for example `array<int, FooData>`. Associative arrays are allowed only at framework boundaries that require them, such as `Inertia::render(...)` props, Form Request rules and messages, configuration maps, and validation maps.

## Delegate business logic and persistence
For new work, keep controllers, jobs, Artisan commands, and listeners focused on their entry-point responsibilities. Delegate business decisions, Eloquent queries, and writes to focused services or existing actions. Pass request-derived state as typed arguments or Data objects. Return typed results, scalars, or `void` as appropriate.
