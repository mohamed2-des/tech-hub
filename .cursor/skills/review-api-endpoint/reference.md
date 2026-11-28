# API Endpoint Review Reference

## Endpoint review checklist (copy per endpoint)

```
Route:
- [ ] Under v1 prefix
- [ ] kebab-case path
- [ ] Correct HTTP method (GET/POST/PUT/DELETE)
- [ ] auth:sanctum when required

Controller:
- [ ] Uses responseSuccess / responseError (not response()->json)
- [ ] Form Request for input (no inline validate)
- [ ] Resource wrapper on entity responses
- [ ] getLogicLang() for success messages
- [ ] Thin — delegates to service

Validation:
- [ ] Dedicated Form Request class
- [ ] attributes() for field labels
- [ ] validation_custom.php for standard rule messages (en + ar)
- [ ] withValidator + getVdLang() only for custom errors (errors.php)
- [ ] Rules match business requirements

Security:
- [ ] Auth middleware applied
- [ ] Ownership verified in service
- [ ] No user-controlled IDs without authorization

Errors:
- [ ] 422 via Form Request or abort() in service
- [ ] 404 via findOrFail
- [ ] No sensitive data in error messages
```

---

## Violation → Fix catalog

### HTTP status codes

**Violation:** `return response()->json(['data' => $order], 201);`

**Fix:**
```php
return responseSuccess(new OrderResource($order), getLogicLang('create_success'));
```

**Violation:** Returning 200 for validation failure manually in controller.

**Fix:** Use Form Request — Laravel returns 422 automatically via `bootstrap/app.php` handler.

---

### Validation

**Violation:**
```php
public function cancel(Request $request, int $id)
{
    $data = $request->validate(['reason' => ['nullable', 'string', 'max:1000']]);
}
```

**Fix:** Create `CancelOrderRequest`:
```php
class CancelOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return ['reason' => ['nullable', 'string', 'max:1000']];
    }

    public function attributes(): array
    {
        return ['reason' => __('attributes.reason')];
    }
}
// Add 'reason' => ['max' => '...'] to lang/en/validation_custom.php and lang/ar/validation_custom.php
```

**Violation:** Using `messages()` + `getVdLang()` for standard rules.

**Fix:** Add messages to `validation_custom.php` instead. Reserve `getVdLang()` for `withValidator()` custom errors only.

**Violation:**
```php
$this->walletService->deposit($user, $request->amount, ...);
```

**Fix:** Create `DepositRequest` with `'amount' => 'required|numeric|min:1'`.

---

### Resource usage

**Violation:**
```php
return responseSuccess($user, getLogicLang('retrieve_success'));
```

**Fix:**
```php
return responseSuccess(new UserResource($user), getLogicLang('retrieve_success'));
```

**Violation:** Paginated list without pagination metadata.

**Fix:**
```php
return responseSuccess(
    OrderResource::collection($orders),
    getLogicLang('retrieve_success'),
    200,
    responsePagination($orders)
);
```

---

### Error handling

**Violation:** Business rule in controller.
```php
if ($orders->isEmpty()) {
    return responseError('No orders found', 404);
}
```

**Fix:** Handle in service; return empty collection with 200 or `abort(422, getLogicLang('...'))` for true errors.

**Preferred service pattern:**
```php
if ($this->ratingRepository->hasRatedOrder($user->id, $dto->order_id)) {
    abort(422, getLogicLang('already_rated_this_order'));
}
```

**Acceptable catch pattern** (with logging):
```php
try {
    $data = $this->walletService->getWalletHistory($user, $filter);
    return responseSuccess([...], getLogicLang('wallet_history_retrieved'));
} catch (\Exception $e) {
    Log::error('Failed to retrieve wallet history', [...]);
    return responseError(getLogicLang('wallet_history_failed'), 500);
}
```

---

### Naming conventions

**Route violations:**

| Bad | Good |
|-----|------|
| `/getOrders` | `GET /orders` |
| `/order/create` | `POST /orders` |
| `/user_address` | `/addresses` |
| Missing `v1` | `Route::prefix('v1')` |

**Message violations:**

| Bad | Good |
|-----|------|
| `'Order created'` | `getLogicLang('order_created_successfully')` |
| `'Validation failed'` | Auto via Form Request + validation_custom.php |

---

### Security

**IDOR violation:** Service finds by ID only.
```php
public function show(int $id)
{
    return $this->repository->find($id);
}
```

**Fix:**
```php
public function show(int $id)
{
    return $this->repository->findByUser(Auth::id(), $id);
}
```

**Missing auth violation:** Sensitive route outside `auth:sanctum` group.

**Fix:** Move route inside protected group or add `->middleware('auth:sanctum')`.

**Mass assignment violation:**
```php
$this->repository->create($request->all());
```

**Fix:**
```php
$this->repository->create(ProductDTO::fromRequest($request->validated())->toArray());
```

---

## Global exception → status map

From `bootstrap/app.php`:

| Exception | Status | Message pattern |
|-----------|--------|-----------------|
| `AuthenticationException` | 401 | Unauthenticated |
| `AuthorizationException` | 403 | Unauthorized |
| `ModelNotFoundException` | 404 | Resource not found |
| `ValidationException` | 422 | Validation failed |
| `ThrottleRequestsException` | 429 | Too many requests |
| `HttpException` (abort) | varies | Exception message |
| Generic `Exception` (API) | 422 | Error message |

---

## Quick scan commands

```bash
# Inline validation in controllers
rg "\$request->validate\(" app/Domain/**/Http/Controllers/

# Raw JSON responses
rg "response\(\)->json\(" app/Domain/

# Missing Resource (raw model in responseSuccess)
rg "responseSuccess\(\$" app/Domain/**/Http/Controllers/

# Routes without v1 (should all be in api.php under v1)
rg "Route::" routes/api.php
```

---

## Real examples

| Endpoint | File |
|----------|------|
| CRUD + Resources | `AddressController` + routes `addresses` |
| DTO + Requests | `OrderController` |
| Paginated response | `RatingController::userRatings` |
| Error try/catch | `WalletController` |
| Global errors | `bootstrap/app.php` |
| Route structure | `routes/api.php` |
