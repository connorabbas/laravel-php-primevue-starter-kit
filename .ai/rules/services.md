---
paths:
  - 'app/Services/**'
---

# Services

## Keep services focused and independent of entry points
Organize services around cohesive use cases or queries. Preserve transaction boundaries and reuse shared predicates; avoid generic base services or repositories without a concrete need. Inject collaborators and pass request-derived values or the acting user explicitly. Avoid reading the request, session, or authenticated user from inside a service. Infrastructure facades such as `DB`, `Cache`, and `Log` are suitable for infrastructure work.

## Enforce business rules at the right boundary
Validate external input in Form Requests or standalone validators. Enforce business invariants and atomic state checks in the service. Report failures through domain exceptions the caller can translate instead of rendering, redirecting, flashing, or throwing HTTP or validation exceptions from the service.
