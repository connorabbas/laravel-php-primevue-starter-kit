---
paths:
  - 'tests/**'
---

# Tests

## Use Pest for application tests
Follow the existing Pest feature and unit test patterns. Feature tests use the Laravel test case configured in `tests/Pest.php`. Assert Inertia props, validation, and flash payloads when changing those contracts. Verify keyboard interaction, focus, and navigation in a browser when changing wrapper behavior; client and SSR builds do not exercise those interactions.
