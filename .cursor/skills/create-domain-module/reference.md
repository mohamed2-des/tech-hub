# Domain Module Templates

Replace placeholders:
- `{Context}` — bounded context (`Client`, `Core`, `Courier`)
- `{Module}` — module folder name (`Address`, `Order`, `Faq`)
- `{Entity}` — entity class name (`UserAddress`, `Order`, `Faq`)
- `{entity}` — camelCase variable (`userAddress`, `order`, `faq`)
- `{ModelName}` — model/repository namespace name (often same as `{Entity}`)
- `{table}` — database table name (`user_addresses`)

## Controller

`app/Domain/{Context}/{Module}/Http/Controllers/V1/{Entity}Controller.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\Http\Controllers\V1;

use App\Domain\{Context}\{Module}\DTOs\{Entity}DTO;
use App\Domain\{Context}\{Module}\Http\Requests\V1\Store{Entity}Request;
use App\Domain\{Context}\{Module}\Http\Requests\V1\Update{Entity}Request;
use App\Domain\{Context}\{Module}\Http\Resources\V1\{Entity}Resource;
use App\Domain\{Context}\{Module}\Services\V1\{Entity}Service;
use App\Http\Controllers\Controller;

class {Entity}Controller extends Controller
{
    public function __construct(
        protected {Entity}Service $service
    ) {}

    public function index()
    {
        ${entities} = $this->service->index();
        return responseSuccess({Entity}Resource::collection(${entities}), getLogicLang('retrieve_success'));
    }

    public function store(Store{Entity}Request $request)
    {
        ${entity} = $this->service->store({Entity}DTO::fromRequest($request->validated()));
        return responseSuccess(new {Entity}Resource(${entity}), getLogicLang('create_success'));
    }

    public function show(int $id)
    {
        ${entity} = $this->service->show($id);
        return responseSuccess(new {Entity}Resource(${entity}), getLogicLang('retrieve_success'));
    }

    public function update(Update{Entity}Request $request, int $id)
    {
        ${entity} = $this->service->update($id, {Entity}DTO::fromRequest($request->validated()));
        return responseSuccess(new {Entity}Resource(${entity}), getLogicLang('update_success'));
    }

    public function destroy(int $id)
    {
        $this->service->destroy($id);
        return responseSuccess((object)[], getLogicLang('delete_success'));
    }
}
```

## Store Request

`app/Domain/{Context}/{Module}/Http/Requests/V1/Store{Entity}Request.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class Store{Entity}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'field' => 'required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            // 'field' => __('attributes.field'),
        ];
    }
    // Add rule messages to lang/en/validation_custom.php and lang/ar/validation_custom.php
}
```

## Update Request

`app/Domain/{Context}/{Module}/Http/Requests/V1/Update{Entity}Request.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class Update{Entity}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'field' => 'sometimes|required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            // 'field' => __('attributes.field'),
        ];
    }
    // Add rule messages to lang/en/validation_custom.php and lang/ar/validation_custom.php
}
```

## Resource

`app/Domain/{Context}/{Module}/Http/Resources/V1/{Entity}Resource.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class {Entity}Resource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            // 'field' => $this->field,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
```

## DTO

`app/Domain/{Context}/{Module}/DTOs/{Entity}DTO.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\DTOs;

use App\Core\Interfaces\DTOInterface;

class {Entity}DTO implements DTOInterface
{
    public function __construct(
        public ?int $id = null,
        // public ?string $field = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            // field: $data['field'] ?? null,
        );
    }
}
```

## Service

`app/Domain/{Context}/{Module}/Services/V1/{Entity}Service.php`

```php
<?php

namespace App\Domain\{Context}\{Module}\Services\V1;

use App\Domain\{Context}\{Module}\DTOs\{Entity}DTO;
use App\Models\{ModelName}\{ModelName}Repository;

class {Entity}Service
{
    public function __construct(
        private {ModelName}Repository $repository,
    ) {}

    public function index()
    {
        return $this->repository->get();
    }

    public function store({Entity}DTO $dto)
    {
        return $this->repository->create([
            // map $dto properties to array
        ]);
    }

    public function show(int $id)
    {
        return $this->repository->find($id);
    }

    public function update(int $id, {Entity}DTO $dto)
    {
        $model = $this->repository->find($id);
        $this->repository->update($model, [
            // map $dto properties to array
        ]);
        return $model->fresh();
    }

    public function destroy(int $id): void
    {
        $model = $this->repository->find($id);
        $this->repository->delete($model);
    }
}
```

## Model scaffold

Run: `php artisan make:m_model {ModelName}`

Then customize:
- `$fillable` on the model
- Custom methods on `{ModelName}Repository` interface
- Implementations in `Eloquent{ModelName}Repository`

Repository binding is automatic via `app/Providers/RepositoryProvider.php` when the model folder exists under `app/Models/`.

## Quick commands

```bash
# Domain HTTP layer scaffold
php artisan make:domain {Context}_{Module} --entity={Entity} --no-repository

# Model + repository scaffold
php artisan make:m_model {ModelName}
```

After scaffolding, **replace generated stubs** to match project conventions (especially `responseSuccess`, DTOs, and repository namespace).

## Enum template

`app/Enums/{Model}/{Name}Enum.php` — e.g. `app/Enums/Property/PropertyStatusEnum.php`  
(Same mini-folder layout as Angz `app/Enum/{Model}/`, but Mabiti uses plural `Enums`.)

```php
<?php

namespace App\Enums\Property;

enum PropertyStatusEnum: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
    case UNDER_MANAGEMENT = 3;

    public static function fromValue(int $value): self
    {
        return match ($value) {
            1 => self::ACTIVE,
            2 => self::INACTIVE,
            3 => self::UNDER_MANAGEMENT,
            default => self::ACTIVE,
        };
    }

    public function toValue(): int
    {
        return $this->value;
    }

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => __('dashboard.property.status_active'),
            self::INACTIVE => __('dashboard.property.status_inactive'),
            self::UNDER_MANAGEMENT => __('dashboard.property.status_under_management'),
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }

    public static function options(): array
    {
        return [
            self::ACTIVE->value => __('dashboard.property.status_active'),
            self::INACTIVE->value => __('dashboard.property.status_inactive'),
            self::UNDER_MANAGEMENT->value => __('dashboard.property.status_under_management'),
        ];
    }
}
```

Import as `use App\Enums\{Model}\{Name}Enum;` — never `App\Core\Enums` or flat `App\Enums\{Name}Enum`.
