# Link Development — Laravel Base Code

Shared **Laravel 12 API + Filament admin** starter used as the backend base for Link Development SA projects (DDD, repositories, Core helpers, Cursor rules/skills).

Current product built on this base: **Mabiti (مبيتي)** — short-term rental management. Spec: `docs/SRS_Mabiti.docx`.

> **Git:** day-to-day work uses remote `origin` (product repo). Remote `base` (`base_code_backend`) is only for publishing/syncing this starter — add it when needed, push, then remove it.

## Stack

- PHP 8.3+, Laravel 12, Sanctum
- Filament 5 + Shield (roles)
- DDD layers + repository pattern
- Spatie Media Library, Translatable, Permission
- Bavix Wallet

## Architecture

```
Controller → Form Request → DTO → Service → Repository → Model
                              ↓
                          Resource → responseSuccess
```

- Controllers stay thin — no business logic, no Eloquent
- Repositories live in `app/Models/{ModelName}/` (not under `Domain/`)
- Bounded contexts: `app/Domain/Core/` (API) · `app/Domain/Dashboard/` (Filament)

### Core helpers (reuse — do not reinvent)

| Class | Path |
|-------|------|
| `DTOInterface` | `app/Core/Interfaces/DTOInterface.php` |
| `StrictEmail` | `app/Core/Rules/StrictEmail.php` |
| `PhoneHelper` | `app/Core/Helpers/PhoneHelper.php` |
| `OtpHelper` | `app/Core/Helpers/OtpHelper.php` |
| `ApiLabeledValue` | `app/Core/Helpers/ApiLabeledValue.php` |
| `ApiLocalizedValue` | `app/Core/Helpers/ApiLocalizedValue.php` |
| `UnifiedNotificationData` | `app/Core/Helpers/UnifiedNotificationData.php` |

### Enums

Mini-folders under `app/Enums/` (same idea as Angz `app/Enum/`):

```
app/Enums/
├── Shared/              → StatusEnum, LangEnum, WeekEnum
├── User/                → RoleEnum, GenderEnum
├── Purchase/            → PurchaseEnum, PaymentMethodEnum
├── SystemNotification/  → NotificationEnum
└── {Model}/             → add per domain
```

- Path: `app/Enums/{Model}/{Name}Enum.php` · Namespace: `App\Enums\{Model}`
- API status/type: `{ id, name }` via `ApiLabeledValue` — no `label` key

### Directory overview

```
app/
├── Core/                 # Helpers, traits, interfaces, rules, shared services
├── Enums/{Model}/        # Backed int enums (mini-folders)
├── Domain/
│   ├── Core/             # Mobile/API modules
│   └── Dashboard/        # Filament resources
├── Models/{Model}/       # Model + repository interface + Eloquent impl
├── Settings/
└── Providers/
.cursor/
├── rules/                # Always-on conventions
└── skills/               # Scaffold / review skills
```

## Setup

```bash
composer setup
# or:
composer install
cp .env.example .env
php artisan key:generate
# configure DB in .env
php artisan migrate
php artisan db:seed   # only when you explicitly want seed data
php artisan storage:link
npm install && npm run build
```

Admin panel: `/admin` (after seeding an admin user).

```bash
composer dev
```

## Publish / sync to base_code_backend

Use only when intentionally updating the shared base repo (not for normal product commits):

```bash
git remote add base git@github.com:Link-Development-SA/base_code_backend.git
git push base main
git remote remove base
git branch -u origin/main
```

Normal product remote: `origin` → `mabiti_backend` (or the project repo).

## Cursor conventions

Always-on rules:

- `.cursor/rules/mabitie-architecture.mdc` — product scope, Enums, Core helpers
- `.cursor/rules/ddd-architecture.mdc` — DDD layer allow/deny
- `.cursor/rules/simple-clean-code.mdc` — simple & clean code
- `.cursor/rules/no-db-fresh-without-flag.mdc` — never `migrate:fresh` unless asked

Skills: `.cursor/skills/` (`create-domain-module`, `core-helpers`, `api-labeled-status`, …).

## License

Proprietary — Link Development SA.
