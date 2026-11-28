# Architecture Review Reference

## Violation → Fix catalog

### 1. Business logic in controller

**Before (violation):**
```php
public function checkPhone(Request $request)
{
    $request->validate(['phone' => 'required|string']);
    $normalizedPhone = PhoneHelper::normalize($request->phone);
    $exists = $this->authService->checkPhone($normalizedPhone);
    return responseSuccess(['exists' => $exists], getLogicLang('phone_check_success'));
}
```

**After (fix):**
```php
// Create CheckPhoneRequest with rules + messages
public function checkPhone(CheckPhoneRequest $request)
{
    $exists = $this->authService->checkPhone(
        PhoneHelper::normalize($request->validated('phone'))
    );
    return responseSuccess(['exists' => $exists], getLogicLang('phone_check_success'));
}
```

Move normalization into service if it is domain logic.

---

**Before (violation):**
```php
public function index()
{
    $faqs = $this->faqService->getActiveFaqs();
    if ($faqs->isEmpty()) {
        return responseSuccess([], getLogicLang('success'));
    }
    return responseSuccess(FaqResource::collection($faqs), getLogicLang('retrieve_success'));
}
```

**After (fix):** Move empty-handling to service or return consistent Resource response from service; controller stays one-liner:
```php
public function index()
{
    $faqs = $this->faqService->getActiveFaqs();
    return responseSuccess(FaqResource::collection($faqs), getLogicLang('retrieve_success'));
}
```

---

### 2. Missing DTO usage

**Before (violation):**
```php
public function store(StoreAddressRequest $request)
{
    $address = $this->service->store($request->validated());
    return responseSuccess(new AddressResource($address), getLogicLang('create_success'));
}
```

**After (fix):**
```php
public function store(StoreAddressRequest $request)
{
    $address = $this->service->store(AddressDTO::fromRequest($request->validated()));
    return responseSuccess(new AddressResource($address), getLogicLang('create_success'));
}
```

Service signature:
```php
public function store(AddressDTO $dto) { /* map $dto to repository create */ }
```

---

### 3. Direct model access

**Before (violation — service):**
```php
public function show(int $id)
{
    return UserAddress::where('user_id', Auth::id())->findOrFail($id);
}
```

**After (fix):**

Add to `UserAddressRepository`:
```php
public function findByUser(int $userId, int $id);
```

Implement in `EloquentUserAddressRepository`:
```php
public function findByUser(int $userId, int $id)
{
    return $this->model::where('user_id', $userId)->findOrFail($id);
}
```

Service:
```php
public function show(int $id)
{
    return $this->addressRepository->findByUser(Auth::id(), $id);
}
```

---

### 4. Missing Resource responses

**Before (violation):**
```php
return response()->json(['data' => $order], 201);
```

**After (fix):**
```php
return responseSuccess(new OrderResource($order), getLogicLang('create_success'));
```

**Before (violation):**
```php
return responseSuccess($user, getLogicLang('retrieve_success'));
```

**After (fix):**
```php
return responseSuccess(new UserResource($user), getLogicLang('retrieve_success'));
```

---

### 5. SOLID violations

**Dependency inversion — Before:**
```php
public function __construct()
{
    $this->repository = new EloquentProductRepository(new Product());
}
```

**After:**
```php
public function __construct(private ProductRepository $repository) {}
```

**Single responsibility — Before:** One service method handles payment, notification, and order update.

**After:** Split into `OrderService`, `PaymentService`, `NotificationService`; orchestrate from one coordinator or domain event.

---

### 6. Repository pattern violations

**Business logic in repository — Before:**
```php
public function createOrder(array $data)
{
    if ($data['total'] < 0) {
        abort(422, 'Invalid total');
    }
    // ...
}
```

**After:** Validation in Form Request; business rules in service; repository only persists:
```php
public function adminCreate($data)
{
    return $this->model::create($data);
}
```

**Wrong location — Before:** `app/Domain/Client/Order/Repositories/OrderRepository.php`

**After:** `app/Models/Order/OrderRepository.php` + `app/Models/Order/Eloquent/EloquentOrderRepository.php`

---

## Quick scan commands

Search changed files for common violations:

```bash
# Inline validation in controllers
rg "\$request->validate\(" app/Domain/**/Http/Controllers/

# Raw JSON responses
rg "response\(\)->json\(" app/Domain/

# Direct Eloquent in services
rg "::(where|find|findOrFail|create)\(" app/Domain/**/Services/

# Repositories in wrong location
rg "Repository" app/Domain/**/Repositories/
```

## Review checklist (copy per PR)

```
Controllers:
- [ ] No business logic
- [ ] Uses Form Request (not inline validate)
- [ ] Passes DTO to service (where applicable)
- [ ] Returns responseSuccess + Resource
- [ ] No direct model/repository/DB access

Services:
- [ ] All business logic here
- [ ] Injects repository interfaces only
- [ ] No HTTP/response concerns
- [ ] No direct Eloquent (use repository)

Repositories:
- [ ] Under app/Models/{ModelName}/
- [ ] Interface extends BaseRepository
- [ ] Class extends EloquentBaseRepository
- [ ] Data access only, no business rules

DTOs:
- [ ] Implements DTOInterface
- [ ] Has fromRequest()

Resources:
- [ ] Used for all API entity responses
- [ ] Dates formatted consistently
```
