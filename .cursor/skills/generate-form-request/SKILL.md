---
name: generate-form-request
description: >-
  Generate Mabiti Form Request classes with PhoneHelper, StrictEmail, Otp-related
  fields, prepareForValidation, withValidator, attributes, and lang keys. Use when
  creating or updating API validation, Form Requests, or validation error messages.
---

# Generate Form Request

Generate Form Request classes matching Mabiti conventions. Read a sibling request first — e.g. `app/Domain/Core/Auth/Http/Requests/V1/`.

Core helpers (required when fields match): [core-helpers](../core-helpers/SKILL.md).

## Workflow

```
- [ ] 1. Read sibling Form Request in same bounded context
- [ ] 2. Create rules() from model fields / business requirements
- [ ] 3. Phone → PhoneHelper::normalize in prepareForValidation
- [ ] 4. Email → new StrictEmail() in rules()
- [ ] 5. Add withValidator() for cross-field / Saudi phone custom checks
- [ ] 6. Add attributes() for human-readable field names
- [ ] 7. Update lang/en + lang/ar: validation_custom.php, attributes.php, errors.php
```

## Class structure

| Method | Purpose |
|--------|---------|
| `authorize()` | Return `true` unless gate/policy needed |
| `prepareForValidation()` | `PhoneHelper::normalize` (and similar) before rules |
| `rules()` | Validation; `StrictEmail`, `Rule::in(Enum::getValues())`, scoped exists |
| `withValidator()` | Custom errors via `getVdLang()`; early-return if errors already exist |
| `attributes()` | Field labels via `__('attributes.*')` or `__('dashboard.*')` |

**Do not** add `messages()` by default — standard rule messages live in `validation_custom.php`.

## Lang file decision tree

| Message type | File | Access |
|--------------|------|--------|
| Standard rule messages | `lang/{locale}/validation_custom.php` | Auto via `validation.php` → `'custom'` |
| Field labels | `lang/{locale}/attributes.php` | `attributes()` |
| Custom `withValidator` errors | `lang/{locale}/errors.php` | `getVdLang('key')` |
| Service / OTP business messages | `lang/{locale}/logic.php` | `getLogicLang('key')` |

Always update **both** `lang/en/` and `lang/ar/`.

## Phone — `PhoneHelper`

```php
use App\Core\Helpers\PhoneHelper;

protected function prepareForValidation(): void
{
    if ($this->filled('phone')) {
        $this->merge([
            'phone' => PhoneHelper::normalize($this->input('phone')),
        ]);
    }
}

public function withValidator(Validator $validator): void
{
    $validator->after(function (Validator $validator): void {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        if ($this->filled('phone') && ! PhoneHelper::isValidSaudiMobile($this->input('phone'))) {
            $validator->errors()->add('phone', getVdLang('phone_must_be_valid_saudi_number'));
        }
    });
}
```

Use `isValidSaudiMobile` — **not** `isValid`. Prefer uniqueness via `PhoneHelper::isTaken()` in service or custom rule.

## Email — `StrictEmail`

```php
use App\Core\Rules\StrictEmail;

'email' => ['required', 'string', 'max:255', 'unique:users,email', new StrictEmail()],
```

## OTP fields

Form Requests only validate code shape (e.g. 4 digits). TTL / expiry logic belongs in services via `OtpHelper` (`TTL_SECONDS = 60`).

```php
'code' => ['required', 'string', 'size:4'],
```

## Enum + scoped exists rules

```php
use App\Enums\Property\PropertyStatusEnum;

'status' => ['required', 'integer', Rule::in(PropertyStatusEnum::getValues())],
```

Cast enum inputs to `(int)` before use in closures.

## attributes()

```php
public function attributes(): array
{
    return [
        'phone' => __('attributes.phone'),
        'email' => __('attributes.email'),
        'name' => __('attributes.name'),
    ];
}
```

## New field checklist

1. Add rule in `rules()` (StrictEmail / enum / ImagesRule as needed)
2. Labels in `lang/en|ar/attributes.php`
3. Rule messages in `lang/en|ar/validation_custom.php`
4. Custom `withValidator` keys in `errors.php` (both locales)

## Anti-patterns

- Do **not** use bare `email` alone when StrictEmail is the project standard
- Do **not** call `PhoneHelper::isValid` — method is `isValidSaudiMobile`
- Do **not** use `getVdLang()` for standard rule messages — use `validation_custom.php`
- Do **not** put OTP expiry checks in Form Request — use `OtpHelper` in service
- Do **not** skip early-return in `withValidator` when errors already exist

## Additional resources

- [core-helpers](../core-helpers/SKILL.md)
- [create-domain-module](../create-domain-module/SKILL.md)
- [review-api-endpoint](../review-api-endpoint/SKILL.md)
