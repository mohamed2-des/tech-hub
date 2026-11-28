# Mabiti — Senior Backend Developer Guide

Mabiti (مبيتي) is a Laravel API + Filament admin platform for short-term rental management (owners, workers, admin). This file is the authoritative guide for all code generation, review, and architecture decisions in this repo.

---

## Architecture — DDD Layers

Every request flows through exactly this chain:

```
Controller → Form Request → DTO → Service → Repository → Model
                              ↓
                          Resource → responseSuccess
```

### Layer responsibilities

| Layer | Do | Do NOT |
|-------|----|--------|
| **Controller** | Inject service, delegate to Form Request, map to DTO, return `responseSuccess(new Resource(...), getLogicLang(...))` | Business `if`s, Eloquent, `$request->validate()`, `DB::`, `response()->json()` |
| **Form Request** | `rules()`, `prepareForValidation()`, `withValidator()`, `attributes()` | Business rules, service/repo calls, inline `messages()` |
| **DTO** | Typed promoted props, `DTOInterface::fromRequest(array $data)` | DB, HTTP, validation |
| **Service** | Business rules, transactions, repository calls | HTTP responses, request objects |
| **Repository** | Queries and persistence only under `app/Models/{Model}/` | Auth, pricing, domain decisions |
| **Resource** | Shape API data | Queries, business logic |
| **Model** | Relations, casts, scopes, accessor traits | Fat inline accessors, queries without eager-load scopes |

### Canonical controller pattern

```php
public function store(Store{Entity}Request $request)
{
    $entity = $this->service->store(EntityDTO::fromRequest($request->validated()));
    return responseSuccess(new EntityResource($entity), getLogicLang('create_success'));
}

// Delete
return responseSuccess((object)[], getLogicLang('delete_success'));

// Paginated list
return responseSuccess(EntityResource::collection($items), getLogicLang('retrieve_success'), 200, responsePagination($paginator));
```

Never use `response()->json()`.

---

## Directory Structure

```
app/
├── Domain/
│   ├── Web/             ← Web frontend API (current work) — all new web endpoints go here
│   │   └── {Module}/
│   │       ├── DTOs/{Entity}DTO.php
│   │       ├── Http/
│   │       │   ├── Controllers/V1/{Entity}Controller.php
│   │       │   ├── Requests/V1/Store{Entity}Request.php
│   │       │   ├── Requests/V1/Update{Entity}Request.php
│   │       │   └── Resources/V1/{Entity}Resource.php
│   │       └── Services/V1/{Entity}Service.php
│   ├── Core/            ← shared code used by more than one consumer (Web, later User / Provider)
│   └── Dashboard/       ← Filament admin dashboard only
├── Models/
│   └── {ModelName}/
│       ├── {ModelName}.php
│       ├── {ModelName}Repository.php          ← interface
│       └── Eloquent/Eloquent{ModelName}Repository.php
├── Enums/
│   ├── Shared/          ← StatusEnum, LangEnum, WeekEnum …
│   ├── User/            ← RoleEnum, GenderEnum …
│   ├── Property/        ← PropertyStatusEnum …
│   └── {Model}/         ← one mini-folder per model
└── Core/
    ├── Helpers/         ← PhoneHelper, OtpHelper, ApiLabeledValue …
    ├── Interfaces/      ← DTOInterface
    ├── Rules/           ← StrictEmail
    └── Traits/          ← shared reusable logic (EvaluatesShiftHours …)
```

Repositories **always** live in `app/Models/{ModelName}/` — never inside `app/Domain/`.

### Bounded contexts — one folder per API consumer

- Each API consumer gets its **own top-level folder** under `app/Domain/`, and that folder *is* its API. Today: `Web/` (the web frontend). Later, if needed: `Provider/`, `User/`. Never a generic `API/` folder.
- `Core/` holds only code shared by more than one consumer (models logic, services, DTOs used by Web + Provider + User …). The current contents of `Core/` will be reworked by the team; don't move or refactor existing Core modules unless asked.
- `Dashboard/` is the Filament admin only.
- Inside every module the layering is exactly the chain above (Controller → Form Request → DTO → Service → Repository → Resource).
- Before writing a new Web endpoint, check `Core/` for a service/DTO to reuse; if logic is needed by more than one consumer, put it in `Core/`.

---

## Core Helpers — Use These, Never Reinvent

### DTOInterface — `app/Core/Interfaces/DTOInterface.php`

Every DTO implements it. Factory is always `fromRequest()`, not `fromArray()`.

```php
class EntityDTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?string $phone = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
        );
    }
}
```

### PhoneHelper — `app/Core/Helpers/PhoneHelper.php`

Saudi mobile only. Store form: `5XXXXXXXX`.

```php
// In prepareForValidation():
$this->merge(['phone' => PhoneHelper::normalize($this->input('phone'))]);

// In withValidator() — after early-return if errors exist:
if ($this->filled('phone') && ! PhoneHelper::isValidSaudiMobile($this->input('phone'))) {
    $validator->errors()->add('phone', getVdLang('phone_must_be_valid_saudi_number'));
}
```

Method is `isValidSaudiMobile`, not `isValid`. Never write a parallel phone regex.

### StrictEmail — `app/Core/Rules/StrictEmail.php`

```php
'email' => ['required', 'string', 'max:255', 'unique:users,email', new StrictEmail()],
```

Never use bare `email` rule alone when this field is the project standard.

### OtpHelper — `app/Core/Helpers/OtpHelper.php`

TTL = 60 seconds. Use in services only — never hardcode `addMinute()` or `60`.

```php
$user->otp_expire_at = OtpHelper::expireAt();
OtpHelper::isActive($user->otp_expire_at);
OtpHelper::remainingSeconds($user->otp_expire_at);
```

### ApiLabeledValue — Resources (enum/status/type fields)

Every status/type/enum field in an API response must be `{ id, name }`. Never return a bare int or `status_label`.

```php
'status' => ApiLabeledValue::fromEnum(PropertyStatusEnum::fromValue((int) $this->status)),
'type'   => ApiLabeledValue::fromEnum(RoleEnum::fromValue((int) $this->type)),
```

### ApiLocalizedValue — Resources (translatable fields)

```php
'name'  => ApiLocalizedValue::fromModel($this->resource, 'name'),
'title' => ApiLocalizedValue::resolve($this->title),
```

Never hand-roll `$model->getTranslation(...)` in a Resource.

### UnifiedNotificationData — notifications + FCM

```php
// API Resource:
'data' => UnifiedNotificationData::normalize($this->data),

// FCM send:
$fcmData = UnifiedNotificationData::forFcm(['property_id' => $id, 'status' => $status]);
```

When adding a new payload field: update `keys()` first, then all producers.

---

## Enums

One mini-folder per model under `app/Enums/`. Namespace: `App\Enums\{Model}`.

```
app/Enums/Property/PropertyStatusEnum.php   → App\Enums\Property\PropertyStatusEnum
app/Enums/User/RoleEnum.php                 → App\Enums\User\RoleEnum
app/Enums/Shared/StatusEnum.php             → App\Enums\Shared\StatusEnum
```

- Backed int enums: `enum {Name}Enum: int`
- Required methods: `fromValue()`, `getValues()`, `label()` or `toString()` (translated)
- Migration column: `unsignedTinyInteger` with `->default(EnumCase::VALUE->value)->comment('1=..., 2=...')`
- Never: `app/Core/Enums/` or flat `app/Enums/{Name}Enum.php`

---

## Form Requests

Read a sibling request in the same bounded context first.

```php
class StoreEntityRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        if ($this->filled('phone')) {
            $this->merge(['phone' => PhoneHelper::normalize($this->input('phone'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'string', new StrictEmail()],
            'phone'  => ['required', 'string'],
            'status' => ['required', 'integer', Rule::in(PropertyStatusEnum::getValues())],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) return;
            if ($this->filled('phone') && ! PhoneHelper::isValidSaudiMobile($this->input('phone'))) {
                $validator->errors()->add('phone', getVdLang('phone_must_be_valid_saudi_number'));
            }
        });
    }

    public function attributes(): array
    {
        return [
            'phone' => __('attributes.phone'),
            'email' => __('attributes.email'),
        ];
    }
}
```

**Lang file decision tree:**

| Message type | File | Helper |
|---|---|---|
| Standard rule messages | `lang/{locale}/validation_custom.php` | auto |
| Field labels | `lang/{locale}/attributes.php` | `attributes()` |
| Custom `withValidator` errors | `lang/{locale}/errors.php` | `getVdLang('key')` |
| Service / business messages | `lang/{locale}/logic.php` | `getLogicLang('key')` |

Always update **both** `lang/en/` and `lang/ar/`.

---

## Repositories

Scaffold: `php artisan make:m_model {ModelName}` — then customize.

```
app/Models/{ModelName}/
├── {ModelName}.php
├── {ModelName}Repository.php          ← interface extends BaseRepository
└── Eloquent/Eloquent{ModelName}Repository.php   ← extends EloquentBaseRepository
```

`RepositoryProvider` auto-binds every folder under `app/Models/` — no manual registration needed.

**Standard admin methods** (declare in interface + implement):

| Method | Purpose |
|--------|---------|
| `adminIndex()` | Query builder for admin listing |
| `adminShow($id)` | `findOrFail` optionally with relations |
| `adminCreate($data)` | `$this->model::create($data)` |
| `adminUpdate($model, $data)` | fill + save + return |
| `adminDelete($model)` | delete model instance |
| `adminUpdateMany($ids, $data)` | bulk update |
| `adminDeleteMany($ids)` | bulk delete |

Do not re-declare inherited `create`, `update`, `delete`, `find`, `get` from base unless overriding.

---

## Migrations

Read a sibling migration in `database/migrations/` first. Always use anonymous class.

```php
return new class extends Migration {
    public function up(): void { ... }
    public function down(): void { ... }  // always reversible
};
```

- Prefer `foreignId()->constrained()->cascadeOnDelete()`
- Status columns: `unsignedTinyInteger` + `->comment('1=active, 2=inactive')`
- Soft-deletes: `$table->softDeletes()` only when model uses `SoftDeletes` trait
- Never `migrate:fresh` unless the user explicitly asks (see **Database protection** below)

**Create-table checklist:**
- `$table->id()`
- Foreign keys with `onDelete` behavior
- `->comment()` on status/type/enum fields
- `$table->timestamps()`
- `softDeletes()` if applicable
- Indexes on FKs and frequently queried columns
- Reversible `down()`

---

## Model Accessors

Never leave non-trivial accessor logic inline in the model class. Extract to traits.

| Trait type | Location |
|---|---|
| Reusable helper logic | `app/Core/Traits/` |
| Model-specific accessor | `app/Models/{Model}/Traits/` |

When an accessor is used in a list endpoint: add `scopeWith{Name}()` on the trait and call it in the repository query. Prefer `relationLoaded()` inside the accessor.

---

## API Response Shape

```json
// Success
{ "status": true, "message": "...", "data": {}, "pagination": null }

// Error
{ "status": false, "message": "...", "data": {} }
```

HTTP status conventions:
- `200` — all success (project default; create does not use 201)
- `401` — auto via `auth:sanctum`
- `403` — auto via `AuthorizationException`
- `404` — auto via `findOrFail()` / `ModelNotFoundException`
- `422` — Form Request failures or `abort(422, getLogicLang(...))` in service
- `500` — `responseError()`

---

## Routes

All routes under `v1` prefix in `routes/api.php`. Paths are kebab-case, resources plural.

```php
Route::prefix('properties')->group(function () {
    Route::get('/',      [PropertyController::class, 'index']);
    Route::post('/',     [PropertyController::class, 'store']);
    Route::get('/{id}',  [PropertyController::class, 'show']);
    Route::put('/{id}',  [PropertyController::class, 'update']);
    Route::delete('/{id}', [PropertyController::class, 'destroy']);
});
```

Apply `auth:sanctum` when sibling routes in the same group use it.

---

## Database Protection

**Never run these without an explicit user request in that prompt:**

- `php artisan migrate:fresh` / `migrate:fresh --seed`
- `php artisan db:wipe` / `schema:fresh`
- `php artisan db:seed` / full DatabaseSeeder reseed

**Allowed without explicit ask:**

- `php artisan migrate` for a new forward migration
- A specific seeder only when the user named it
- `RefreshDatabase` in tests (test DB only)

---

## Code Quality Rules

- **PSR-12**, typed properties/params/returns, early returns over deep nesting
- **Match siblings** in the same domain before inventing a new pattern
- **Reuse** Core helpers — never duplicate phone, email, OTP, labeled status, locale, or notification shaping
- **One job per class/method** — extract only when a real second responsibility appears
- **Name for intent** — `$property`, `store()`, `PropertyStatusEnum` — not `$data2`, `handle()`, `Status`
- Delete dead code you replace; never leave commented-out blocks
- Lang keys always in `en` + `ar` together

**Anti-patterns:**
- Over-engineer: no extra interfaces, factories, events, or base classes "for later"
- Mix layers (Eloquent in controllers, HTTP in services, business logic in Resources)
- Hardcode magic strings/numbers that belong in enums or lang files
- Expand scope beyond the request — no drive-by refactors of unrelated files
- Invent parallel helpers when Core helpers already cover the case

---

## Scaffolding Commands

| Task | Command |
|---|---|
| New model + repository | `php artisan make:m_model {ModelName}` |
| New domain scaffold | `php artisan make:domain Core_{Module} --entity={Entity}` |
| New migration | `php artisan make:migration create_{table}_table` |
| Run migrations | `php artisan migrate` |

---

## Reference Modules

| Pattern | Example path |
|---|---|
| Thin controller + Resource | `app/Domain/Core/Faq/` |
| DTO in controller | `app/Domain/Core/Auth/` |
| Modern Form Request | `app/Domain/Core/Auth/Http/Requests/V1/` |
| Repository interface | `app/Models/Faq/` |
| Model accessor trait | `app/Models/Salon/Traits/HasSalonOpenState.php` |

Spec document: `docs/SRS_Mabiti.docx` / `docs/SRS_Mabiti_extracted.txt`
