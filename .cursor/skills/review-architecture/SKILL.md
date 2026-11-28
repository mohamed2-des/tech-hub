---
name: review-architecture
description: >-
  Review Laravel domain code against Mabiti DDD architecture. Checks controllers
  for business logic, DTO usage, direct model access, Resource responses, SOLID
  and repository pattern violations. Use when reviewing pull requests, code
  changes, refactors, or when the user asks for an architecture review.
---

# Review Architecture

Review changed or requested files against this project's layered architecture:

```
Controller → Form Request → DTO → Service → Repository → Model
                              ↓
                          Resource → responseSuccess
```

Read sibling files in the same domain before judging conventions.

## Check

- Business logic inside controller.
- Missing DTO usage.
- Direct model access.
- Missing Resource responses.
- SOLID violations.
- Repository pattern violations.
- Enums placed outside `app/Enums/{Model}/` or using deprecated `App\Core\Enums` / flat `App\Enums\{Name}Enum` namespace.
- Missing `ApiLabeledValue` for status/type in Resources (bare int / `status_label`).
- Phone/email/OTP logic not using `PhoneHelper` / `StrictEmail` / `OtpHelper`.
- DTO missing `DTOInterface` or `fromRequest()`.
- Notification payloads bypassing `UnifiedNotificationData`.

## Review workflow

```
- [ ] 1. Identify changed files and their layer (Controller, Service, Repository, etc.)
- [ ] 2. Run each check below against every file
- [ ] 3. Report findings with severity and concrete fix
- [ ] 4. Suggest fixes (code snippets or file moves)
```

## Layer rules

| Layer | Allowed | Violation |
|-------|---------|-----------|
| **Controller** | Inject service, delegate to Form Request, map to DTO, wrap in Resource, `responseSuccess` | Queries, conditionals with business rules, `$request->validate()`, `DB::`, direct model/repository calls |
| **Form Request** | `authorize()`, `rules()`, `attributes()`, `prepareForValidation()`, `withValidator()` with `getVdLang()` for custom errors only | Business logic, inline `messages()` duplicating `validation_custom.php` |
| **DTO** | Typed properties, `fromRequest()`, implements `DTOInterface` | DB access, HTTP concerns |
| **Service** | Business rules, orchestration, transactions, repository calls | HTTP responses, request objects |
| **Repository** | Data access, query building | Business rules, authorization |
| **Resource** | Response shape transformation | Business logic, queries |
| **Model** | Relationships, casts, scopes, trait-composed accessors | Fat accessors, DB queries without eager-load scopes in list paths |

## Check details

### Business logic inside controller

Flag when controller contains:
- `$request->validate([...])` instead of a Form Request class
- `if/else` branches implementing domain rules (e.g. empty-check business decisions — prefer service)
- `DB::transaction`, `abort()`, calculations, authorization beyond middleware
- Direct service orchestration of multiple domain steps that belong in one service method

**Good:** `AddressController` — calls service, returns Resource.

**Fix:** Extract logic to service method; create Form Request for validation.

### Missing DTO usage

Flag when controller passes raw arrays deeper than the service boundary:
- `$this->service->store($request->validated())` without DTO when other modules use DTOs
- Service accepts `array $data` where a typed DTO exists or should exist

**Good:** `AuthController` — `LoginDTO::fromRequest($data)` before service call.

**Fix:** Create `{Entity}DTO implements DTOInterface` with `fromRequest()`; update controller and service signatures.

### Direct model access

Flag Eloquent/static calls outside repositories:
- `Model::find()`, `Model::where()`, `Model::create()` in controllers or services
- Injecting Eloquent models instead of repository interfaces

**Pragmatic exception:** trivial read-only queries in shared services (e.g. `Category::query()->active()`) when no repository method exists yet.

Repositories live at `app/Models/{ModelName}/{ModelName}Repository.php`.

**Fix:** Add method to repository interface + Eloquent implementation; inject repository in service.

### Missing Resource responses

Flag when controller returns:
- Raw models/collections/arrays without a Resource wrapper
- `response()->json()` instead of `responseSuccess`
- Unstructured arrays where a dedicated Resource exists

**Pragmatic exception:** auth action endpoints returning empty data — `responseSuccess((object)[], getLogicLang('salon_register_success'))`.

**Good:** `responseSuccess(new AddressResource($address), getLogicLang('create_success'))`

**Fix:** Create `{Entity}Resource`; wrap single items with `new`, collections with `::collection()`.

### SOLID violations

| Principle | Watch for | Fix |
|-----------|-----------|-----|
| **S** Single responsibility | Controller/service doing multiple unrelated jobs | Split into focused classes |
| **O** Open/closed | Giant switch/if chains for entity types | Strategy, polymorphism, enums |
| **L** Liskov | Repository impl breaking interface contract | Align return types and behavior |
| **I** Interface segregation | Fat repository with unused methods | Split interfaces or scope methods |
| **D** Dependency inversion | `new EloquentXRepository()` or concrete model injection | Inject `{Model}Repository` interface |

### Model accessor violations

Flag when:
- Non-trivial `getXxxAttribute()` logic lives inline in the model class
- Computed attributes used in list endpoints without eager-load scope + repository `with()` call
- Accessor queries columns/relations not verified against migrations

**Good:** `Salon` uses `HasSalonOpenState` trait; `getNearestSalons()` calls `->withTodayShiftTimes()`.

**Fix:** Extract to `app/Models/{Model}/Traits/Has{Feature}.php`; shared helpers in `app/Core/Traits/`. See [model-accessors](../model-accessors/SKILL.md).

### Repository pattern violations

Flag when:
- Repository contains business logic (validation, authorization, side effects beyond data)
- Repositories created under `app/Domain/` instead of `app/Models/{ModelName}/`
- Service bypasses repository with direct Eloquent
- Interface does not extend `BaseRepository`
- Implementation does not extend `EloquentBaseRepository`

## Reporting format

Group findings by file. Use severity:

- **Critical** — Must fix (architecture break, logic in wrong layer)
- **Suggestion** — Should fix (missing DTO/Resource, inconsistent with siblings)
- **Nice to have** — Optional polish (naming, PSR-12)

For each finding:

```
[Critical] AddressController.php:37 — passes validated array instead of DTO
Fix: Create AddressDTO::fromRequest($request->validated()) and update AddressService::store(AddressDTO $dto)
```

## Suggest fixes

Always pair a violation with an actionable fix:
1. State what to move or create
2. Name the target layer and file
3. Provide a minimal before/after snippet when helpful

Do not only list problems — include the corrected pattern.

## Reference modules

| Pattern | Example |
|---------|---------|
| Thin controller + Resource | `app/Domain/Core/Faq/` |
| DTO in controller | `app/Domain/Core/Auth/` |
| Form Request (modern) | `app/Domain/Core/Auth/Http/Requests/V1/` |
| Service + transaction | sibling service under same domain |
| Repository interface | `app/Models/Faq/` |

## Additional resources

- Violation examples and fix snippets: [reference.md](reference.md)
- Scaffold correct structure: [create-domain-module](../create-domain-module/SKILL.md)
- Repository conventions: [create-repository](../create-repository/SKILL.md)
