---
name: generate-crud-api
description: >-
  Generate a full CRUD API (Controller, Store/Update Requests, DTO, Service,
  Resource) for an existing Mabiti model and repository. Use when the user
  asks for CRUD endpoints, REST API, or API layer for a model that already
  exists in app/Models/.
---

# Generate CRUD API

Generate a complete CRUD API for an **existing** model. The model and repository must already exist at `app/Models/{ModelName}/`.

## Generate

- Controller
- Requests
- DTO
- Service
- Resource

## Use

Controller -> DTO -> Service -> Repository -> Model

## Workflow

```
- [ ] 1. Read existing model: fillable, casts, hidden, relationships
- [ ] 2. Confirm repository exists at app/Models/{ModelName}/
- [ ] 3. Resolve bounded context + module path (read sibling domains)
- [ ] 4. Generate Controller, Store/Update Requests, DTO, Service, Resource
- [ ] 5. Register CRUD routes in routes/api.php under v1
- [ ] 6. Update lang files (attributes.php, validation_custom.php in en + ar)
- [ ] 7. Update API docs if present under `docs/`
- [ ] 8. Verify DTO flows through every store/update action
```

## Step 1 — Read the existing model

Before generating files, read:

| Source | Used for |
|--------|----------|
| `$fillable` | DTO properties, Request rules, Resource fields |
| `$casts` | Validation types (boolean, integer, array, date) |
| `$hidden` | Exclude from Resource |
| `$translatable` | Array validation for localized fields |
| Relationships | Resource nesting, service eager loading |

If repository is missing, use [create-repository](../create-repository/SKILL.md) first.

## Step 2 — File layout

```
app/Domain/{Context}/{Module}/
├── DTOs/{Entity}DTO.php
├── Http/
│   ├── Controllers/V1/{Entity}Controller.php
│   ├── Requests/V1/Store{Entity}Request.php
│   ├── Requests/V1/Update{Entity}Request.php
│   └── Resources/V1/{Entity}Resource.php
└── Services/V1/{Entity}Service.php
```

Do **not** recreate the model or repository.

## Step 3 — Data flow (every write action)

```
Store{Entity}Request → validated array → {Entity}DTO::fromRequest() → Service → Repository → Model
```

Controller never passes raw arrays to the service on store/update.

## Step 4 — CRUD methods

| Action | Controller | Service | Repository |
|--------|------------|---------|------------|
| `index` | `Resource::collection` | `index()` | `get()` or custom list method |
| `store` | `DTO::fromRequest` | `store(DTO)` | `create()` |
| `show` | `new Resource` | `show($id)` | `find($id)` |
| `update` | `DTO::fromRequest` | `update($id, DTO)` | `update($model, $data)` |
| `destroy` | empty object response | `destroy($id)` | `delete($model)` |

### Controller responses

```php
return responseSuccess({Entity}Resource::collection($items), getLogicLang('retrieve_success'));
return responseSuccess(new {Entity}Resource($item), getLogicLang('create_success'));
return responseSuccess((object)[], getLogicLang('delete_success'));
```

Never use `response()->json()`.

### Service rules

- Inject `{ModelName}Repository` interface only — no direct Eloquent
- Map DTO properties to array before `create()` / `update()`
- Put authorization scoping here (e.g. filter by `Auth::id()`)

### Request rules

Derive from model `$fillable` (exclude auto-set fields like `user_id`):

- **Store:** `required` rules matching cast types
- **Update:** `sometimes|required` for partial updates
- Follow [generate-form-request](../generate-form-request/SKILL.md): `attributes()`, `validation_custom.php`, optional `withValidator()`

Skip `$fillable` fields set by service (timestamps, foreign keys from auth).

### DTO

- Implement `App\Core\Interfaces\DTOInterface`
- One property per validated input field
- `fromRequest(array $data): self` with named arguments

### Resource

- Map `$fillable` fields + `id` + formatted timestamps
- Exclude `$hidden` fields
- Use `?->toDateTimeString()` for dates

## Step 5 — Routes

Add inside `routes/api.php` → `Route::prefix('v1')` → appropriate context group:

```php
Route::prefix('{resource-plural}')->group(function () {
    Route::get('/', [{Entity}Controller::class, 'index']);
    Route::post('/', [{Entity}Controller::class, 'store']);
    Route::get('/{id}', [{Entity}Controller::class, 'show']);
    Route::put('/{id}', [{Entity}Controller::class, 'update']);
    Route::delete('/{id}', [{Entity}Controller::class, 'destroy']);
});
```

Apply `auth:sanctum` middleware when the sibling routes in the same group use it.

## Step 6 — API documentation

When adding or changing endpoints, update docs under `docs/` if present (SRS: `docs/SRS_Mabiti.docx`).

## Reference implementation

Best patterns: `app/Domain/Core/Auth/` (DTO + Form Request) and `app/Domain/Core/Faq/` / `app/Models/Faq/` (CRUD + repository).

## Anti-patterns

- Do **not** skip DTO on store/update
- Do **not** access Eloquent in controller or service — use repository
- Do **not** put enums outside `app/Enums/{Model}/`
- Do **not** inline `$request->validate()` — use Form Request classes
- Do **not** return raw models without Resource wrapper

## Additional resources

- Full CRUD templates: [reference.md](reference.md)
- New model + repository: [create-repository](../create-repository/SKILL.md)
- Full domain scaffold: [create-domain-module](../create-domain-module/SKILL.md)
- Architecture review: [review-architecture](../review-architecture/SKILL.md)
