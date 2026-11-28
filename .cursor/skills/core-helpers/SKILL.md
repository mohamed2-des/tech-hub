---
name: core-helpers
description: >-
  Mabiti Core helpers and rules used constantly: PhoneHelper, OtpHelper,
  StrictEmail, DTOInterface, ApiLabeledValue, ApiLocalizedValue,
  UnifiedNotificationData. Use when validating phone/email/OTP, building DTOs,
  shaping Resource fields, or sending notifications/FCM like the Angz project.
---

# Mabiti Core helpers & rules

Prefer these shared classes over bespoke logic. Paths under `app/Core/`.

## Checklist

```
- [ ] Phone fields → PhoneHelper (normalize in prepareForValidation)
- [ ] Email fields → new StrictEmail() in rules()
- [ ] OTP expiry / resend → OtpHelper
- [ ] DTO → implements DTOInterface + fromRequest()
- [ ] Enum/status in Resource → ApiLabeledValue::fromEnum()
- [ ] Translatable attribute in Resource → ApiLocalizedValue::fromModel() / resolve()
- [ ] Notification payload → UnifiedNotificationData::normalize() / forFcm()
```

---

## `DTOInterface` — `app/Core/Interfaces/DTOInterface.php`

```php
interface DTOInterface
{
    public static function fromRequest(array $array);
}
```

- Every domain DTO implements it
- Factory always named `fromRequest()` (not `fromArray`)
- Source: `$request->validated()` only
- See [generate-dto](../generate-dto/SKILL.md)

---

## `StrictEmail` — `app/Core/Rules/StrictEmail.php`

Laravel `ValidationRule`: `email:strict` + regex `^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$`.

```php
use App\Core\Rules\StrictEmail;

'email' => ['required', 'string', 'max:255', new StrictEmail()],
// optional custom message:
'email' => ['required', new StrictEmail(getVdLang('email_invalid'))],
```

Empty/blank values are skipped (pair with `required` / `nullable` as needed).

---

## `PhoneHelper` — `app/Core/Helpers/PhoneHelper.php`

Saudi mobile only (SRS). Accepted digits: `5XXXXXXXX`, `05XXXXXXXX`, `9665XXXXXXXX`, `96605XXXXXXXX`.

| Method | Purpose |
|--------|---------|
| `normalize($phone)` | Store form: `5XXXXXXXX` (strip `0` / `966`) |
| `isValidSaudiMobile($phone)` | Regex validation |
| `digitsOnly($phone)` | Strip non-digits |
| `toInternational($phone)` | `9665XXXXXXXX` (WhatsApp / SMS) |
| `formatForDisplay($phone, $countryCode)` | Admin display |
| `formatForForm($phone)` | `05XXXXXXXX` for Filament forms |
| `variants($phone)` | All storage variants for lookup |
| `isTaken($phone, $exceptUserId)` | Unique across `phone` + `pending_phone` |
| `findUserByPhone($phone)` | First match via variants |
| `activeUserExists($phone)` | Exists and not soft-deleted |
| `applyPhoneVariants($query, $phone)` | `whereIn('phone', variants)` |

**Form Request pattern:**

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

// in withValidator after early-return:
if ($this->filled('phone') && ! PhoneHelper::isValidSaudiMobile($this->input('phone'))) {
    $validator->errors()->add('phone', getVdLang('phone_must_be_valid_saudi_number'));
}
```

Do **not** invent a parallel normalize/validate helper. Method is `isValidSaudiMobile`, not `isValid`.

---

## `OtpHelper` — `app/Core/Helpers/OtpHelper.php`

SRS OTP TTL is 1 minute → `TTL_SECONDS = 60`.

| Method | Purpose |
|--------|---------|
| `expireAt(?Carbon $from)` | `now() + 60s` for `otp_expire_at` |
| `remainingSeconds($otpExpireAt)` | Countdown for resend UI |
| `isActive($otpExpireAt)` | True while code still valid |

```php
use App\Core\Helpers\OtpHelper;

$user->otp_expire_at = OtpHelper::expireAt();
$seconds = OtpHelper::remainingSeconds($user->otp_expire_at);
if (! OtpHelper::isActive($user->otp_expire_at)) { /* expired */ }
```

Use in Auth services — do not hardcode `addMinute()` / `60` elsewhere.

---

## `ApiLabeledValue` — Resources

Status / type / enum-like API fields → `{ id, name }` (optional `bg_color`, `f_color`).

See [api-labeled-status](../api-labeled-status/SKILL.md).

```php
use App\Core\Helpers\ApiLabeledValue;
use App\Enums\User\RoleEnum;

'type' => ApiLabeledValue::fromEnum(RoleEnum::fromValue((int) $this->type)),
```

Prefer enum `label()` (translated); falls back to `toString()` then lowercased case name.

---

## `ApiLocalizedValue` — Resources

Resolve Spatie / map / string to one locale string (default fallback `ar`).

```php
use App\Core\Helpers\ApiLocalizedValue;

'name' => ApiLocalizedValue::fromModel($this->resource, 'name'),
'title' => ApiLocalizedValue::resolve($this->title), // string|array map
```

Use in Resources for any translatable column — do not hand-roll `$model->getTranslation(...)` in every Resource.

---

## `UnifiedNotificationData` — notifications + FCM

Single `data` shape for notification list API and FCM.

| Method | Purpose |
|--------|---------|
| `keys()` | Canonical key list (extend when Mabiti adds payloads) |
| `normalize(?array $data)` | All keys present; empty → `null` (API) |
| `forFcm(?array $data)` | Same keys; null → `""` string map for FCM |

```php
use App\Core\Helpers\UnifiedNotificationData;

// API Resource:
'data' => UnifiedNotificationData::normalize($this->data),

// FCM send:
$fcmData = UnifiedNotificationData::forFcm([
    'property_id' => $propertyId,
    'status' => $status,
]);
```

When adding a new notification payload field: update `keys()` first, then all producers.

---

## Anti-patterns

- Custom phone regex / normalize in controllers or Form Requests
- Laravel bare `email` rule when `StrictEmail` is required for the field
- Hardcoded OTP TTL instead of `OtpHelper`
- DTO without `DTOInterface` / `fromRequest`
- `"status": 1` or `"status_label"` instead of `ApiLabeledValue`
- Ad-hoc translation pickers instead of `ApiLocalizedValue`
- FCM payload keys not going through `UnifiedNotificationData`
