---
name: generate-dto
description: >-
  Generate a typed DTO class implementing App\Core\Interfaces\DTOInterface with
  fromRequest() for Mabiti domains. Use when creating a DTO, data transfer
  object, or mapping Form Request validated data to the service layer.
---

# Generate DTO

Generate a DTO class for this project. Read the matching Form Request or model `$fillable` to determine properties.

Contract: `app/Core/Interfaces/DTOInterface.php` — see [core-helpers](../core-helpers/SKILL.md).

## Requirements

- Implement `App\Core\Interfaces\DTOInterface`
- Constructor properties with strong typing
- `fromRequest(array $array): self` static factory (interface method name)
- `toArray()` only when service maps DTO → repository array directly

## Workflow

```
- [ ] 1. Read Store/Update Request rules or model $fillable
- [ ] 2. Resolve namespace: App\Domain\{Context}\{Module}\DTOs\
- [ ] 3. Create {Name}DTO implements DTOInterface
- [ ] 4. Implement fromRequest() with named arguments
- [ ] 5. Add toArray() only if service passes DTO fields directly to repository
- [ ] 6. Wire controller: {Name}DTO::fromRequest($request->validated())
```

## File location

```
app/Domain/{Context}/{Module}/DTOs/{Name}DTO.php
```

## Class structure

```php
<?php

namespace App\Domain\{Context}\{Module}\DTOs;

use App\Core\Interfaces\DTOInterface;

class {Name}DTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $email = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
        );
    }
}
```

| Part | Rule |
|------|------|
| Interface | Always `implements DTOInterface` |
| Properties | Promoted constructor params with explicit types |
| Defaults | Nullable `= null`; arrays default to `[]` |
| `fromRequest()` | Static, return `: self`, named arguments |
| `toArray()` | Optional — only for direct repository create/update arrays |

Phone/email in the DTO are already normalized/validated by Form Request (`PhoneHelper` / `StrictEmail`) — DTO does not re-validate.

## Strong typing map

| Request rule / field | PHP type |
|---------------------|----------|
| string | `?string` |
| integer | `?int` |
| numeric / decimal | `?float` |
| boolean | `?bool` |
| array / nested items | `array` |
| file upload | `?UploadedFile` |

Cast when needed:

```php
is_active: isset($data['is_active']) ? (int) $data['is_active'] : null,
```

## Controller usage

```php
$dto = {Name}DTO::fromRequest($request->validated());
$result = $this->service->store($dto);
```

Flow: `Controller → DTO → Service → Repository → Model`

## Anti-patterns

- Do **not** skip `DTOInterface`
- Do **not** use `fromArray()` — standard is `fromRequest()`
- Do **not** put DB queries, `PhoneHelper`, or validation in DTO
- Do **not** use untyped / `mixed` properties
- Do **not** omit `toArray()` when service passes data to repository as array without manual mapping

## Additional resources

- Full template: [reference.md](reference.md)
- [core-helpers](../core-helpers/SKILL.md)
- [generate-crud-api](../generate-crud-api/SKILL.md)
- [review-architecture](../review-architecture/SKILL.md)
