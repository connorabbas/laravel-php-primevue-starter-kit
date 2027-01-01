---
paths:
  - 'app/Data/**'
---

# Data

## Organize Data objects by domain
Use Spatie Data for structured application and frontend contracts, including new structured API payloads. Mirror the source model's namespace where applicable, for example `App\Models\Billing\Invoice` → `App\Data\Billing\InvoiceData`.

Return collections of item-level Data objects directly unless the enclosing payload has meaningful fields of its own. Transform paginated items with `through(...)` and document the result with PHPDoc generics such as `LengthAwarePaginator<int, InvoiceData>`.

## Generate frontend types
Mark frontend-facing Data classes with `#[TypeScript]`. Run `php artisan typescript:transform` after changing a frontend-facing Data contract and include the generated changes with the source changes.
