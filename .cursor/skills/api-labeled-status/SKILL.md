---
name: api-labeled-status
description: >-
  Enforce API labeled values as {id, name} for status, type, and similar enum
  fields in Resources and responses. Use when creating or updating API Resources,
  enums, Auth responses, status fields, or when the user mentions status shape,
  labeled values, id/name, ApiLabeledValue, or status_label.
---

# API Labeled Status (`{ id, name }`)

Every returned status / type / enum-like field in API `data` must be an object:

```json
{ "id": 1, "name": "معلقة" }
```

Do **not** return a `label` key. Do **not** return bare ints or `status` + `status_label` pairs.

## Shape rules

| Field | Meaning |
|-------|---------|
| `id` | Enum backed value (`int` or `string`) |
| `name` | Translated display text for the current locale |

Optional (when enum defines them): `bg_color`, `f_color`.

Helper: `app/Core/Helpers/ApiLabeledValue.php`

```php
use App\Core\Helpers\ApiLabeledValue;
use App\Enums\Purchase\PurchaseEnum;
use App\Enums\User\RoleEnum;

'type' => ApiLabeledValue::fromEnum(RoleEnum::fromValue((int) $this->type)),
'status' => ApiLabeledValue::fromEnum(PurchaseEnum::fromValue((int) $this->status)),
```

`ApiLabeledValue::fromEnum()`:

1. `id` ← enum backed value
2. `name` ← `label()` if present, else `toString()`, else lowercased case name
3. `bg_color` / `f_color` ← `bgColor()` / `fontColor()` when present

Manual:

```php
ApiLabeledValue::make($id, $translatedName, $bgColor, $fontColor);
```

## Translatable strings

For Spatie / locale maps (not enums), use `ApiLocalizedValue`:

```php
use App\Core\Helpers\ApiLocalizedValue;

'name' => ApiLocalizedValue::fromModel($this->resource, 'name'),
```

## Enums

Enums live in `app/Enums/{Model}/` with namespace `App\Enums\{Model}`. Shared: `app/Enums/Shared/`.

When adding an enum used by API Resources:

1. Create `app/Enums/{Model}/{Name}Enum.php` as `enum {Name}Enum: int`
2. Add `fromValue()`, `getValues()`, and `label()` or `toString()` (translated)
3. In Resource, return `ApiLabeledValue::fromEnum(...)` only

## Anti-patterns

- `"status": 1` or `"status": { "id": 1, "name": "pending", "label": "معلقة" }`
- `"status_label": "Pending"` next to a bare `status`
- `"type": { "id": 2, "role": "client" }` — use `name`, not `role`
- Putting enums in `app/Core/Enums/` or flat `app/Enums/{Name}Enum.php`

## Related

- Core helpers overview: [core-helpers](../core-helpers/SKILL.md)
- Endpoint review: [review-api-endpoint](../review-api-endpoint/SKILL.md)
