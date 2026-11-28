---
name: create-domain-module
description: >-
  Create a complete Laravel domain module (Controller, Store/Update Requests,
  Resource, DTO, Service) following Mabiti DDD architecture. Use when adding a
  new domain module, entity CRUD, bounded context, or when the user asks to
  scaffold domain files following project architecture.
---

# Create Domain Module

Generate a complete domain module for this project. Read an existing module in the same bounded context first (e.g. `app/Domain/Core/ContactUs/` for Core API modules, `app/Domain/Dashboard/FAQs/` for Filament admin modules). Spec reference: `docs/SRS_Mabiti_extracted.txt`.

## Rules

- Controller contains no business logic.
- Use DTO for data transfer.
- Use Service layer.
- Use Repository pattern.
- Use responseSuccess helper.
- Follow existing namespace structure.

## Workflow

Copy this checklist and track progress:

```
- [ ] 1. Identify inputs: bounded context, module name, entity/model name, fields
- [ ] 2. Read a sibling module for naming and style conventions
- [ ] 3. Create model + repository (if not exists): php artisan make:m_model {ModelName}
- [ ] 4. Create domain HTTP layer files (Controller, Requests, Resource, DTO, Service)
- [ ] 5. Register routes in routes/api.php under v1 prefix
- [ ] 6. Update lang files (errors.php, logic.php, attributes in en + ar)
- [ ] 7. Add PHP enums under `app/Enums/{Model}/` for status/type columns (see below)
- [ ] 8. Verify namespaces, imports, and PSR-12 formatting
```

### Step 1 — Resolve names

| Input | Example | Resolves to |
|-------|---------|-------------|
| Bounded context | `Core` | `App\Domain\Core\...` |
| Module | `ContactUs` | `app/Domain/Core/ContactUs/` |
| Entity / Model | `ContactUs` | `App\Models\ContactUs\...` |

Nested domains use path segments: `Core/Auth` → `App\Domain\Core\Auth\...`.

For artisan scaffolding: `php artisan make:domain Core_ContactUs --entity=ContactUs` creates domain folders (models live separately in `app/Models/`).

### Enums (status / type columns)

Same layout as Angz: **mini-folders under `app/Enums/`** (one folder per model). Shared flags go in `Shared/`:

```
app/Enums/
├── Property/
│   ├── PropertyStatusEnum.php
│   └── GuestTypeEnum.php
├── User/
│   ├── RoleEnum.php
│   └── GenderEnum.php
├── Purchase/
│   ├── PurchaseEnum.php
│   └── PaymentMethodEnum.php
├── SystemNotification/
│   └── NotificationEnum.php
└── Shared/
    ├── StatusEnum.php
    ├── LangEnum.php
    └── WeekEnum.php
```

- Path: `app/Enums/{Model}/{Name}Enum.php`
- Namespace: `App\Enums\{Model}` — e.g. `App\Enums\Property\PropertyStatusEnum`
- Backed int enums: `enum {Name}Enum: int`
- Typical methods: `fromValue()`, `getValues()`, `toString()` / `label()`
- Migration: `unsignedTinyInteger` + `->comment('0=..., 1=...')` + default `EnumCase::VALUE->value`
- Do **not** use `app/Core/Enums/` or flat `app/Enums/{Name}Enum.php`

### Step 2 — Directory layout

```
app/Domain/{Context}/{Module}/
├── DTOs/{Entity}DTO.php
├── Http/
│   ├── Controllers/V1/{Entity}Controller.php
│   ├── Requests/V1/Store{Entity}Request.php
│   ├── Requests/V1/Update{Entity}Request.php
│   └── Resources/V1/{Entity}Resource.php
└── Services/V1/{Entity}Service.php

app/Models/{ModelName}/
├── {ModelName}.php
├── {ModelName}Repository.php
└── Eloquent/Eloquent{ModelName}Repository.php
```

Repositories live in `app/Models/{ModelName}/`, **not** inside `Domain/`. `RepositoryProvider` auto-binds them.

Model accessors and computed attributes go in traits — see [model-accessors](../model-accessors/SKILL.md).

### Step 3 — Layer responsibilities

| Layer | Responsibility | Must NOT |
|-------|----------------|----------|
| **Controller** | Inject service, validate via Form Request, map to DTO, return `responseSuccess` | Business logic, direct model/repository access |
| **Form Request** | `authorize()`, `rules()`, `attributes()`, optional `prepareForValidation()` + `withValidator()` | Business logic, inline `messages()` duplicating lang files |
| **DTO** | Typed properties, `fromRequest(array $data): self`, implement `DTOInterface` | Database access |
| **Service** | Business rules, orchestration, transactions | HTTP concerns |
| **Repository** | Data access only | Business rules |
| **Resource** | API response shape | Business logic |

### Step 4 — Controller pattern

Reference: `app/Domain/Core/Auth/Http/Controllers/V1/AuthController.php`

```php
public function store(Store{Entity}Request $request)
{
    ${entity} = $this->service->store({Entity}DTO::fromRequest($request->validated()));
    return responseSuccess(new {Entity}Resource(${entity}), getLogicLang('create_success'));
}
```

Standard CRUD messages: `retrieve_success`, `create_success`, `update_success`, `delete_success`.

Delete returns empty object: `responseSuccess((object)[], getLogicLang('delete_success'))`.

Paginated lists: pass `responsePagination($paginator)` as the 4th argument to `responseSuccess`.

### Step 5 — DTO pattern

Reference: `app/Domain/Core/Auth/DTOs/LoginDTO.php`

- Implement `App\Core\Interfaces\DTOInterface`
- Use promoted constructor properties with nullable defaults
- Static factory: `fromRequest(array $data): self` with named arguments
- Phone/email already handled by Form Request helpers — see [core-helpers](../core-helpers/SKILL.md)

### Step 6 — Service pattern

- Inject `{ModelName}Repository` from `App\Models\{ModelName}\`
- Accept DTOs (preferred) or validated arrays from controller
- All business logic and authorization checks belong here
- Use `DB::transaction()` for multi-step writes
- Spatie media: `$model->addMedia($file)->toMediaCollection('collection_name')`
- Throw `\Exception(getLogicLang('key'))` for business rule failures (API returns 422)

### Step 7 — Request pattern

Use [generate-form-request](../generate-form-request/SKILL.md) and [core-helpers](../core-helpers/SKILL.md) for phone (`PhoneHelper`), email (`StrictEmail`), and OTP (`OtpHelper` in services).

### Step 8 — Resource pattern

- Extend `JsonResource`
- Enums/status: `ApiLabeledValue::fromEnum(...)` — [api-labeled-status](../api-labeled-status/SKILL.md)
- Translatable attrs: `ApiLocalizedValue::fromModel(...)` — [core-helpers](../core-helpers/SKILL.md)
- Format dates with `?->toDateTimeString()`

### Step 9 — Routes

Add to `routes/api.php` inside the `v1` prefix group:

```php
Route::prefix('{resource}')->group(function () {
    Route::get('/', [{Entity}Controller::class, 'index']);
    Route::post('/', [{Entity}Controller::class, 'store']);
    Route::get('/{id}', [{Entity}Controller::class, 'show']);
    Route::put('/{id}', [{Entity}Controller::class, 'update']);
    Route::delete('/{id}', [{Entity}Controller::class, 'destroy']);
});
```

## Anti-patterns

- Do **not** put validation, queries, or conditionals in controllers (except Form Request delegation)
- Do **not** call `response()->json()` — always use `responseSuccess` / `responseError`
- Do **not** access Eloquent models directly in controllers
- Do **not** create repositories inside `app/Domain/` — use `app/Models/{ModelName}/`
- Do **not** skip DTOs when passing data from controller to service
- Do **not** put enums outside `app/Enums/{Model}/`

## Additional resources

- Full file templates: [reference.md](reference.md)
- Form Request validation: [generate-form-request](../generate-form-request/SKILL.md)
- Core helpers: [core-helpers](../core-helpers/SKILL.md)
- API labeled status: [api-labeled-status](../api-labeled-status/SKILL.md)
