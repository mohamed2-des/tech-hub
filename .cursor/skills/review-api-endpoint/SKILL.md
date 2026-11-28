---
name: review-api-endpoint
description: >-
  Review Mabiti Laravel API endpoints for HTTP status codes, validation, Resource
  usage, error handling, naming conventions, and security. Use when reviewing
  routes, controllers, API changes, pull requests, or when the user asks to
  review an endpoint.
---

# Review API Endpoint

Review the endpoint's route, controller action, Form Request, Resource, and service. Read sibling endpoints in the same route group first.

## Check

- HTTP status codes.
- Validation.
- Resource usage.
- Error handling.
- Naming conventions.
- Security concerns.

## Review workflow

```
- [ ] 1. Locate route in routes/api.php (method, path, middleware)
- [ ] 2. Read controller action + Form Request + Resource
- [ ] 3. Run each check below
- [ ] 4. Report findings with severity and concrete fix
```

## Response envelope

All API responses use a consistent JSON shape.

**Success** — `responseSuccess($data, $message, $statusCode = 200, $pagination = null)`:

```json
{ "status": true, "message": "...", "data": {}, "pagination": null }
```

**Error** — `responseError($message, $statusCode = 500)` or global exception handler:

```json
{ "status": false, "message": "...", "data": {} }
```

Reference: `app/Core/Helpers/helper.php`, `bootstrap/app.php`

## HTTP status codes

| Code | When | How |
|------|------|-----|
| **200** | Successful GET, PUT, DELETE, POST (project default) | `responseSuccess(...)` — default |
| **401** | Unauthenticated | Missing/invalid token — auto via `auth:sanctum` |
| **403** | Unauthorized action | `AuthorizationException` — auto handler |
| **404** | Resource not found | `findOrFail()` / `ModelNotFoundException` — auto handler |
| **422** | Validation failure, business rule violation | Form Request failure or `abort(422, getLogicLang(...))` in service |
| **429** | Rate limited | Throttle middleware — auto handler |
| **500** | Unexpected server error | `responseError(...)` default |

Flag when:
- Controller uses `response()->json()` instead of helpers
- Success returns wrong code (project mostly uses 200 for create — not 201)
- Errors return 200 with `status: false` mixed into success helper incorrectly
- `responseError` used without appropriate status code for client errors (prefer 422 via `abort` in service)

Global handler in `bootstrap/app.php` covers validation (422), auth (401), not found (404) — do not duplicate in controller.

## Validation

| Rule | Detail |
|------|--------|
| Form Request required | Every POST/PUT/PATCH with body — no `$request->validate()` in controller (except simple 1–2 field resend actions) |
| Phone | `PhoneHelper::normalize` in `prepareForValidation`; validate with `isValidSaudiMobile` |
| Email | `new StrictEmail()` — not bare `email` alone |
| OTP expiry | Services use `OtpHelper` (60s TTL) — not Form Request |
| Standard rule messages | `lang/{locale}/validation_custom.php` — auto-loaded, no inline `messages()` |
| Field labels | `attributes()` using `__('attributes.*')` |
| Custom validation | `withValidator()` + `getVdLang()` → `errors.php` |
| Store vs Update | `required` vs `sometimes\|required` |

Flag when:
- Inline `$request->validate([...])` in controller for multi-field endpoints
- `messages()` duplicating `validation_custom.php`
- `getVdLang()` used for standard Laravel rule messages (wrong file — use `validation_custom.php`)
- Raw `$request->get()` / `$request->amount` without validation
- Missing `attributes()` on new Form Requests

Reference: [generate-form-request](../generate-form-request/SKILL.md), [core-helpers](../core-helpers/SKILL.md)

## Resource usage

| Rule | Detail |
|------|--------|
| Entity responses | Wrap in `{Entity}Resource` or `{Entity}Resource::collection()` |
| Enum / status / type | `ApiLabeledValue::fromEnum(...)` → `{ id, name }` — see [api-labeled-status](../api-labeled-status/SKILL.md) |
| Translatable fields | `ApiLocalizedValue::fromModel(...)` / `resolve(...)` — see [core-helpers](../core-helpers/SKILL.md) |
| Delete / no-content actions | `responseSuccess((object)[], getLogicLang('delete_success'))` |
| Paginated lists | 4th arg: `responsePagination($paginator)` |
| Nested data | Compose Resources — `UserResource::make()`, not raw models |

Flag when:
- Raw Eloquent model/collection returned in `data`
- Bare int status / type or `status_label` instead of `ApiLabeledValue`
- Hand-rolled locale picking instead of `ApiLocalizedValue`
- Notification `data` not passed through `UnifiedNotificationData::normalize()`
- Unstructured arrays where a Resource exists
- Missing date formatting (`?->toDateTimeString()`)
- `$hidden` model fields leaked without Resource filtering

Reference: `AddressController`, `RatingController` (paginated composite response)

## Error handling

Preferred pattern:
- **Validation** — let Form Request throw `ValidationException` (auto 422)
- **Business rules** — `throw new \Exception(getLogicLang('key'))` or `abort(422, getLogicLang(...))` in service
- **Not found** — repository `findOrFail()` (auto 404)
- **Unexpected** — log + `responseError()` only when try/catch is justified

Global handler in `bootstrap/app.php` converts uncaught `\Exception` to 422 for API requests.

Flag when:
- try/catch in controller swallows errors without logging (acceptable if logged — see `WalletController`)
- Business logic errors returned as 200 success
- English hardcoded error strings instead of `getLogicLang()` / `getVdLang()`
- Exception messages exposed to client in production

## Naming conventions

### Routes (`routes/api.php`)

| Rule | Example |
|------|---------|
| API version prefix | All routes under `v1` |
| kebab-case paths | `/check-phone`, `/mark-as-read`, `/loyalty-points` |
| Plural resource names | `/orders`, `/addresses`, `/notifications` |
| Nested actions | `POST /orders/{id}/pay`, `POST /orders/{id}/cancel` |
| Group by domain | `auth`, `user`, `wallet`, `shared`, `static` prefixes |

### Controller methods

Standard CRUD: `index`, `store`, `show`, `update`, `destroy`

Custom actions: verb-based — `pay`, `cancel`, `markAsComplete`, `rateUser`

### Messages

Success: `getLogicLang('retrieve_success' | 'create_success' | 'update_success' | 'delete_success')`

Validation labels: `__('attributes.field')` in Form Request `attributes()`

Standard validation messages: `lang/{locale}/validation_custom.php`

Custom validation (withValidator): `getVdLang('key')` → `errors.php`

Service messages: `getLogicLang('key')` → `logic.php`

## Security concerns

| Check | Detail |
|-------|--------|
| Authentication | Protected routes use `auth:sanctum`; public routes intentionally exposed |
| Authorization | Service scopes by `Auth::id()` — user cannot access others' records |
| IDOR | `show`/`update`/`destroy` must verify ownership in service, not only route `{id}` |
| Mass assignment | Only validated/DTO fields passed to repository |
| File uploads | Validated type/size in Form Request; handled in service |
| Sensitive data | Exclude via Resource `$hidden` / explicit fields — no passwords, tokens |
| Optional auth | `optional.auth:sanctum` only when endpoint behaves correctly for guests |

Flag when:
- Protected endpoint missing `auth:sanctum` middleware
- User can pass arbitrary `user_id` without ownership check
- Admin-only action accessible to regular users
- Unvalidated input passed to queries (SQL injection via raw queries)

## Reporting format

```
[Critical] OrderController.php:42 — inline validation bypasses Form Request
Fix: Create CancelOrderRequest with reason rule; add messages to validation_custom.php.

[Suggestion] OrderController.php:31 — missing explicit DTO (see review-architecture)
Fix: Already returns OrderResource correctly; add OrderDTO for store.
```

Severity: **Critical** (security/status wrong), **Suggestion** (convention), **Nice to have** (polish).

Always suggest a concrete fix.

## Reference endpoints

| Pattern | Example |
|---------|---------|
| Full CRUD + Resources | `AddressController` + `routes/api.php` addresses group |
| DTO + Form Request | `OrderController::store` |
| Paginated composite | `RatingController::userRatings` |
| Protected group | `auth:sanctum` block in `routes/api.php` |

## Additional resources

- Violation examples and fixes: [reference.md](reference.md)
- Form Request conventions: [generate-form-request](../generate-form-request/SKILL.md)
- Architecture layers: [review-architecture](../review-architecture/SKILL.md)
- Correct CRUD scaffold: [generate-crud-api](../generate-crud-api/SKILL.md)
