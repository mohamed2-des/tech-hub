# DTO Templates

Replace `{Context}`, `{Module}`, `{Name}`.

---

## Standard DTO

`app/Domain/{Context}/{Module}/DTOs/{Name}DTO.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\DTOs;

use App\Core\Interfaces\DTOInterface;

class {Name}DTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?int $city_id = null,
        public ?bool $is_active = null,
        public array $items = [],
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            city_id: $data['city_id'] ?? null,
            is_active: $data['is_active'] ?? null,
            items: $data['items'] ?? [],
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'city_id' => $this->city_id,
            'is_active' => $this->is_active,
            'items' => $this->items,
        ], fn ($value) => $value !== null);
    }
}
```

---

## DTO with file upload

Reference: `app/Domain/Core/Auth/DTOs/UpdateProfileDTO.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\DTOs;

use App\Core\Interfaces\DTOInterface;
use Illuminate\Http\UploadedFile;

class {Name}DTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?UploadedFile $image = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            image: $data['image'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
        ], fn ($value) => $value !== null);
    }
}
```

Handle file separately in service — do not include `UploadedFile` in `toArray()`.

---

## Nested optional DTO

Reference: `app/Domain/Core/Auth/DTOs/DayDTO.php`

```php
public static function fromRequest(?array $data): ?self
{
    if (!$data) {
        return null;
    }

    return new self(
        from: $data['from'] ?? null,
        to: $data['to'] ?? null,
        is_active: isset($data['is_active']) ? (int) $data['is_active'] : null,
    );
}
```

---

## Service consumption

```php
public function store({Name}DTO $dto)
{
    return $this->repository->create($dto->toArray());
}

public function update(int $id, {Name}DTO $dto)
{
    $model = $this->repository->find($id);
    $this->repository->update($model, $dto->toArray());
    return $model->fresh();
}
```

---

## Generate from Form Request

Given Store Request rules:

```php
// StoreProductRequest
'name' => 'required|string|max:255',
'price' => 'required|numeric',
'category_id' => 'required|integer|exists:categories,id',
'is_active' => 'required|boolean',
```

Produce DTO:

```php
public function __construct(
    public ?string $name = null,
    public ?float $price = null,
    public ?int $category_id = null,
    public ?bool $is_active = null,
) {}
```

---

## Real examples

| DTO | Path | Notes |
|-----|------|-------|
| LoginDTO | `app/Domain/Core/Auth/DTOs/LoginDTO.php` | Minimal, named args |
| RegisterDTO | `app/Domain/Core/Auth/DTOs/RegisterDTO.php` | Many fields |
| RatingDTO | `app/Domain/Core/Rating/DTOs/RatingDTO.php` | Includes optional id |
| MessageDTO | `app/Domain/Core/Chat/DTOs/MessageDTO.php` | UploadedFile |
| LocationDTO | `app/Domain/Core/Auth/DTOs/LocationDTO.php` | Float coordinates |
| DayDTO | `app/Domain/Core/Auth/DTOs/DayDTO.php` | Nullable factory |

---

## DTOInterface

```php
// app/Core/Interfaces/DTOInterface.php
namespace App\Core\Interfaces;

interface DTOInterface
{
    public static function fromRequest(array $array);
}
```

Every DTO must `implements DTOInterface`. See [core-helpers](../core-helpers/SKILL.md).

Implement `fromRequest` with `: self` return type (stricter than interface — allowed in PHP).
