# CRUD API Templates (Existing Model)

**Prerequisite:** `app/Models/{ModelName}/{ModelName}.php` and `{ModelName}Repository` exist.

Placeholders: `{Context}`, `{Module}`, `{Entity}`, `{entity}`, `{entities}`, `{ModelName}`, `{resource-plural}`

---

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

---

## Store Request

Derive rules from model `$fillable` + `$casts`.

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
            // 'name' => 'required|string|max:255',
            // 'is_active' => 'required|boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            // 'name' => __('attributes.name'),
        ];
    }
    // Add rule messages to lang/en/validation_custom.php and lang/ar/validation_custom.php
}
```

---

## Update Request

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
            // 'name' => 'sometimes|required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            // 'name' => __('attributes.name'),
        ];
    }
}
```

---

## DTO

One property per validated field from `$fillable`.

```php
<?php

namespace App\Domain\{Context}\{Module}\DTOs;

use App\Core\Interfaces\DTOInterface;

class {Entity}DTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        // add properties matching fillable fields
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
        ], fn ($v) => $v !== null);
    }
}
```

---

## Service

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
        return $this->repository->create($dto->toArray());
    }

    public function show(int $id)
    {
        return $this->repository->find($id);
    }

    public function update(int $id, {Entity}DTO $dto)
    {
        $model = $this->repository->find($id);
        $this->repository->update($model, $dto->toArray());
        return $model->fresh();
    }

    public function destroy(int $id): void
    {
        $model = $this->repository->find($id);
        $this->repository->delete($model);
    }
}
```

Add auth scoping in service methods when needed (see AddressService pattern).

---

## Resource

Map `$fillable` + id; exclude `$hidden`.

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
            // map fillable fields
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
```

---

## Fillable → validation mapping

| Cast / type | Store rule | Update rule |
|-------------|------------|-------------|
| `string` | `required\|string\|max:255` | `sometimes\|required\|string\|max:255` |
| `integer` | `required\|integer` | `sometimes\|required\|integer` |
| `boolean` | `required\|boolean` | `sometimes\|required\|boolean` |
| `array` (translatable) | `required\|array` | `sometimes\|required\|array` |
| `float` / decimal | `required\|numeric` | `sometimes\|required\|numeric` |
| foreign key | `required\|integer\|exists:{table},id` | `sometimes\|required\|integer\|exists:{table},id` |

Skip from requests: `id`, `created_at`, `updated_at`, and fields auto-set by service (e.g. `user_id`).

---

## Routes snippet

```php
use App\Domain\{Context}\{Module}\Http\Controllers\V1\{Entity}Controller;

Route::prefix('{resource-plural}')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [{Entity}Controller::class, 'index']);
    Route::post('/', [{Entity}Controller::class, 'store']);
    Route::get('/{id}', [{Entity}Controller::class, 'show']);
    Route::put('/{id}', [{Entity}Controller::class, 'update']);
    Route::delete('/{id}', [{Entity}Controller::class, 'destroy']);
});
```

---

## Example invocation

> Generate CRUD API for existing model `Faq` in Core context.

Agent should:
1. Read `app/Models/Faq/Faq.php` → fillable: question, answer, order, is_active
2. Confirm `FaqRepository` exists
3. Create files under `app/Domain/Core/Faq/` (or appropriate module)
4. Wire routes under the public/shared or admin group as appropriate
