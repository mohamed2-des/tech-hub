# Tech Hub — Backend Guide

Tech Hub is an Arabic-first tech news hub (graduation project, FCAI Damietta 2025-2026). Trusted RSS sources and
articles written by the team land in one feed; readers browse, search, like, save, comment and share. This repo is:

- the **Laravel API** consumed by the React web frontend at `C:\Users\Admin\Herd\front-tech_hub` (its own
  `CLAUDE.md` covers the frontend side);
- the **Filament admin panel** (`/admin`) where admins curate sources and articles, moderate comments and manage readers.

Stack: Laravel 12 · PHP 8.4 · Sanctum · Socialite (Google) · Filament 5 + Shield · spatie permission / translatable /
medialibrary / settings. This file is the authoritative guide for code generation, review and architecture in this repo.

---

## 🔴 Rules first

- **Database protection.** Never run these unless the user asks for it in that prompt:
  - `php artisan migrate:fresh` / `migrate:fresh --seed`
  - `php artisan db:wipe` / `schema:fresh`
  - `php artisan db:seed` / a full DatabaseSeeder reseed

  Allowed without asking: `php artisan migrate` for a new forward migration, a seeder the user named, and
  `RefreshDatabase` in tests (in-memory sqlite).
- **Lang keys always in `lang/en` and `lang/ar` together.**
- **Match siblings** in the same bounded context before inventing a pattern. **No drive-by refactors.**
- **Never commit `.env`** or paste secrets into code, docs or Notion. Commit only when the user asks.

---

## Architecture — DDD layers

Every request flows through exactly this chain:

```
Controller → Form Request → DTO → Service → Repository → Model
                              ↓
                          Resource → responseSuccess
```

| Layer | Do | Do NOT |
|-------|----|--------|
| **Controller** | Inject the service, take the Form Request, map to a DTO, return `responseSuccess(new Resource(...), getLogicLang(...))` | Business `if`s, Eloquent, `$request->validate()`, `DB::`, `response()->json()` |
| **Form Request** | `rules()`, `prepareForValidation()`, `withValidator()`, `messages()` via `getVdLang()` | Business rules, service/repository calls |
| **DTO** | Typed promoted props, `DTOInterface::fromRequest(array $data)` | DB, HTTP, validation |
| **Service** | Business rules, transactions, repository calls, `abort(4xx, getLogicLang(...))` | HTTP responses, request objects |
| **Repository** | Queries and persistence only, under `app/Models/{Model}/` | Auth, domain decisions |
| **Resource** | Shape API data | Queries, business logic |
| **Model** | Relations, casts, scopes, accessor traits | Fat inline accessors |

```php
public function store(StoreCommentRequest $request, string $slug)
{
    $comment = $this->commentService->create($request->user(), $slug, CommentDTO::fromRequest($request->validated()));

    return responseSuccess(new CommentResource($comment), getLogicLang('comment_created'));
}

// Delete
return responseSuccess((object) [], getLogicLang('delete_success'));

// Paginated list
return responseSuccess(ArticleResource::collection($items), getLogicLang('retrieve_success'), 200, responsePagination($items));
```

Never use `response()->json()`.

### Bounded contexts — one folder per consumer (ADR-005)

- `app/Domain/Web/` — **the web frontend API** (current work). Every new endpoint for the frontend goes here, under
  `/api/v1/web` (ADR-006).
- `app/Domain/Dashboard/` — the Filament admin only.
- `app/Domain/Core/` — code shared by more than one consumer (today: `ContactUs`, `Faq`, `Shared` static pages,
  `Notifications/AdminNotificationService`). The team will rework it later: don't move or refactor it unless asked.
- Never a generic `API/` folder. A future mobile client would get its own folder next to `Web/`.

---

## Directory structure

```
app/
├── Domain/
│   ├── Web/{Module}/
│   │   ├── DTOs/{Entity}DTO.php
│   │   ├── Http/Controllers/V1/{Entity}Controller.php
│   │   ├── Http/Requests/V1/{Action}{Entity}Request.php
│   │   ├── Http/Resources/V1/{Entity}Resource.php
│   │   └── Services/V1/{Entity}Service.php
│   ├── Dashboard/{Module}/        ← Filament resources (Pages/, Schemas/, Tables/), Widgets/, Stats/, Moderation/
│   └── Core/{Module}/             ← shared (see above)
├── Models/{Model}/
│   ├── {Model}.php
│   ├── {Model}Repository.php                  ← interface
│   ├── Eloquent/Eloquent{Model}Repository.php
│   └── Traits/                                ← model-specific accessors (e.g. Article/Traits/CalculatesReadingTime)
├── Enums/{Model}/                 ← Article, Comment, RssFeed, Shared
├── Core/
│   ├── Helpers/                   ← helper.php, ApiLabeledValue, ApiLocalizedValue, ImagesRule
│   ├── Interfaces/DTOInterface.php
│   ├── Rules/StrictEmail.php
│   ├── Traits/Filterable.php
│   └── MediaPaths/CustomPathGenerator.php
├── Http/Middleware/               ← EnsureReaderEmailIsVerified, EnsureReaderIsActive, SetApiLocale, SetLocale
├── Jobs/                          ← ImportRssFeedJob, SendAdminNotification
├── Notifications/                 ← AdminDatabaseNotification, Reader/VerifyReaderEmail, Reader/ResetReaderPassword
├── Console/Commands/              ← ImportRssFeedsCommand, MakeDomainCommand, MakeModelCommand
└── Providers/                     ← RepositoryProvider, Filament/AdminPanelProvider
```

Repositories **always** live in `app/Models/{Model}/`, never inside `app/Domain/`.

---

## Domain map

| Model | What it is | Key rules |
|---|---|---|
| `Article` | A story in the feed | `source`: 1 manual (written in the dashboard) / 2 rss (`ArticleSourceEnum`). Translatable `title`, `excerpt`, `body`. RSS items carry an excerpt + `source_url` and never a full body. `is_active` = shown or hidden by an admin. Soft deletes, so an article an admin deleted is never re-imported. `lang` comes from its source (`LangEnum`). |
| `ArticleCategory` | Section (translatable name, slug) | Readers follow categories as interests (`user_interests`) for the "For you" tab. |
| `RssFeed` | A trusted source | Category + language per feed. `is_active`. `last_fetched_at`, `last_sync_status` (`RssSyncStatusEnum`), `last_sync_error`, `last_imported_count`. |
| `User` | A **reader** (not an admin) | Email + password and/or Google. `is_active` = false means suspended: `User::booted` revokes their tokens. `lang` 1=ar 2=en. Avatar via medialibrary. Soft deletes (account deletion). |
| `Admin` | A dashboard user | Separate `admin` session guard, roles via Shield. |
| `Comment` | A reader's comment | One level of replies (`parent_id`). Author edits/deletes their own. |
| `CommentReport` | A report on a comment | Preset `reason` (`CommentReportReasonEnum`) + optional note. `status` (`CommentReportStatusEnum`): pending / dismissed / removed. |
| `NewsletterSubscriber` | Email signup | Language per subscriber. |
| `Faq`, `ContactUs` | Core content | Served under `/api/v1/static`. |

Pivots: `article_likes`, `bookmarks` (My Library), `user_interests`.

The **RSS importer only inserts, never updates**: an admin's edit to an imported article is never overwritten,
and no "edited" lock is needed.

---

## Web API map (`routes/api.php` → `v1` → `web`)

| Module | Routes | Access |
|---|---|---|
| `Articles` | `GET articles` (`category`, `lang`, `q`), `articles/featured`, `articles/for-you`, `articles/{slug}`, `article-categories` | Public. `for-you` needs `auth:sanctum`. `articles/{slug}` reads an optional Bearer token to fill `viewer`. |
| `Engagement` | `POST/DELETE articles/{slug}/like`, `.../bookmark`; `GET library` | `auth:sanctum` + `active` + `verified` (likes and bookmarks); `library` needs `auth:sanctum` + `active` |
| `Comments` | `GET articles/{slug}/comments`; `POST` comment; `PATCH/DELETE comments/{id}`; `POST comments/{id}/report` | Listing is public. Writing needs `auth:sanctum` + `active` + `verified`, throttled. |
| `Auth` | `register`, `login`, `logout`, `me`, `forgot-password`, `reset-password`, `email/verify/{id}/{hash}`, `email/resend`, `google/redirect`, `google/callback`, `google/exchange` | Throttled. `verify` uses `signed:relative`. |
| `Account` | `POST account/profile` (+ avatar), `PUT account/interests`, `DELETE account` | `auth:sanctum` |
| `Newsletter` | `POST newsletter/subscribe` | Throttled |
| `Share` | `GET /s/{slug}` in **`routes/web.php`** | An Open Graph page for link previews that redirects to the frontend article (ADR-008) |

Core content: `GET /api/v1/static/faqs`, `POST /api/v1/static/contact-us` (throttled 5/min; notifies admins). The template's about/privacy/terms and social-link settings were removed on 2026-12-12 (the user does not want them); `database/settings` keeps their history.

Paths are kebab-case, resources plural. Apply `auth:sanctum` when sibling routes in the group use it.

---

## Auth and access (ADR-007, ADR-009)

- **Readers:**
  - Sanctum **Bearer tokens**, expiring after 30 days (`config/sanctum.php`). No cookies or CSRF for the API.
  - Register, login and the Google exchange return `{ user, token, is_new }`.
- **Google:**
  - `google/redirect` uses stateless Socialite, and the callback hands the browser a **one-time code** (60 s) at
    `FRONTEND_URL/auth/google/callback`.
  - The frontend posts that code to `google/exchange` for the token, so a token never appears in a URL.
  - Locally, `GOOGLE_REDIRECT_URI` goes through the Vite proxy (`http://localhost:5173/api/...`), because Google
    rejects `.test` hosts.
- **Email links:**
  - They point at the frontend (`/verify-email?...`, `/reset-password?...`), which posts back to the API.
  - The verify signature is relative.
- **Unverified readers** can sign in and read. The `verified` middleware returns **403 + message** on interactions.
- **Suspended readers:** the `active` middleware blocks them, `User::booted` revokes their tokens, and login
  refuses them.
- **Admins** use the `admin` session guard and are a separate model from readers.

---

## Core helpers — use these, never reinvent

**`app/Core/Helpers/helper.php`:**
- `responseSuccess`, `responseError`, `responsePagination`;
- `getLogicLang('key')` → `logic.php`, and `getVdLang('key')` → `errors.php`;
- `getDefaultImage`, `getModelUrl`.

**`DTOInterface`.** Every DTO implements it, and the factory is always `fromRequest()`:
```php
class CommentDTO implements DTOInterface
{
    public function __construct(public string $body, public ?int $parentId = null) {}

    public static function fromRequest(array $data): self
    {
        return new self(body: $data['body'], parentId: $data['parent_id'] ?? null);
    }
}
```

**`StrictEmail`.** Every email field uses it, never the bare `email` rule:
```php
'email' => ['required', 'string', 'max:255', new StrictEmail(getVdLang('auth_email_invalid'))],
```

**`ApiLabeledValue`.** Every status / type / enum in a Resource is `{ id, name }`, never a bare int:
```php
'source' => ApiLabeledValue::fromEnum(ArticleSourceEnum::fromValue((int) $this->source)),
```

**`ApiLocalizedValue`.** Translatable fields. Never hand-roll `getTranslation()` in a Resource:
```php
'name' => ApiLocalizedValue::fromModel($this->resource, 'name'),
```

**Other helpers:**
- `ImagesRule` holds the upload rules (avatar).
- `Filterable` is the model trait for filterable admin listings.
- Media paths come from `CustomPathGenerator`.

---

## Enums

One mini-folder per model under `app/Enums/`; the namespace is `App\Enums\{Model}`. Current enums:
`Article/ArticleSourceEnum`, `Comment/CommentReportReasonEnum`, `Comment/CommentReportStatusEnum`,
`RssFeed/RssSyncStatusEnum`, `Shared/LangEnum`, `Shared/StatusEnum`.

- Backed int enums: `enum {Name}Enum: int`.
- Required methods: `fromValue()`, `getValues()`, `label()` or `toString()` (translated).
- Migration column: `unsignedTinyInteger` with `->default(...)->comment('1=..., 2=...')`.
- The frontend mirrors each enum as an `as const` object in `front-tech_hub/src/types/enums.ts`. Keep them in sync.

---

## Form Requests and lang files

Read a sibling request in the same module first (e.g. `app/Domain/Web/Auth/Http/Requests/V1/RegisterRequest.php`).
Normalize input in `prepareForValidation()` (e.g. lower-case emails), and keep custom messages next to the rules in
`messages()` using `getVdLang()`.

| Message type | File | Helper |
|---|---|---|
| Field labels | `lang/{locale}/validation.php` → `attributes` | automatic |
| Custom validation messages | `lang/{locale}/errors.php` | `getVdLang('key')` |
| Service / business messages, success messages | `lang/{locale}/logic.php` | `getLogicLang('key')` |
| Filament labels, widgets, navigation | `lang/{locale}/dashboard.php` | `__('dashboard.…')` |
| Mail / auth / password broker | `auth.php`, `passwords.php` | framework |

Always update **both** `lang/en/` and `lang/ar/`. Arabic is plain Modern Standard Arabic.

---

## Repositories

Scaffold with `php artisan make:m_model {Model}`, then customize. `RepositoryProvider` auto-binds every interface
under `app/Models/`, so there is no manual registration.

- **Admin methods** (from the template, used by the dashboard): `adminIndex`, `adminShow`, `adminCreate`,
  `adminUpdate`, `adminDelete`, `adminUpdateMany`, `adminDeleteMany`.
- **Web methods** carry a `web` prefix and live next to them (e.g. `ArticleRepository::webPaginate`, `webFeatured`,
  `webFindBySlug`, `webLibrary`).
- Don't re-declare the inherited `create`, `update`, `delete`, `find`, `get` unless overriding them.
- Eager-load in the repository (scopes such as `Article::withEngagementCounts`), never in Resources.

---

## Migrations

Read a sibling migration first, and always use an anonymous class with a reversible `down()`.

- `foreignId()->constrained()->cascadeOnDelete()` (or `nullOnDelete()` when the row must survive).
- Status / type columns: `unsignedTinyInteger` + `->comment('1=..., 2=...')`.
- `softDeletes()` only when the model uses `SoftDeletes`.
- Index foreign keys and frequently queried columns; `timestamps()` on every table.
- Never `migrate:fresh` (see the rules at the top).

## Model accessors

Non-trivial accessor logic goes in a trait: model-specific ones in `app/Models/{Model}/Traits/`, reusable ones in
`app/Core/Traits/`. If an accessor is used in a list, add a `scopeWith{Name}()` and call it from the repository.

---

## API response shape and errors

```json
{ "status": true,  "message": "...", "data": {}, "pagination": null }
{ "status": false, "message": "...", "data": {} }
```

- `200` for every success (create does not use 201).
- `401` comes automatically from `auth:sanctum`, `403` from policies / `verified` / `active`, and `404` from
  `findOrFail`.
- `422` comes from a Form Request or `abort(422, getLogicLang(...))`. It carries **only the first error** in
  `message`, with no per-field `errors` object, and the frontend relies on that.
- `429` comes from throttling, `503` from mail failures on resend / forgot-password (`mail_send_failed`), and `500`
  from `responseError()`.
- The renderers live in `bootstrap/app.php`. The `RuntimeException` renderer skips `HttpException`, so aborts keep
  their status.

---

## Background work

- **Queue:** `QUEUE_CONNECTION=database`. Jobs:
  - `ImportRssFeedJob`, one per feed;
  - `SendAdminNotification`, for admin database notifications such as a new comment report.
- **RSS import:** `php artisan articles:import-rss [--sync]` queues the jobs, or with `--sync` runs them now. It is
  scheduled hourly in `routes/console.php`.
- **Covers:** for a new item the importer uses the image the feed declares (enclosure / `media:*`), then the
  article page's `og:image` / `twitter:image` (`PageImageService`), then the first real `<img>` in the item.
  `php artisan articles:fetch-covers [--limit=100]` fills in imported articles that still have no cover.
- **Locally**, run `php artisan queue:work` and `php artisan schedule:work`, or imports and notifications won't happen.
- **Mail:**
  - SMTP (Mailtrap sandbox in development, port 587), with a `MAIL_TIMEOUT`, and sent synchronously.
  - A mail failure never breaks sign-up: it is logged.
  - Resend and forgot-password failures return 503.

---

## Filament dashboard (`app/Domain/Dashboard`)

- The panel lives in `app/Providers/Filament/AdminPanelProvider.php`. Resources, pages and widgets are
  auto-discovered under `Domain/Dashboard`.
- Modules: `Articles`, `ArticleCategories`, `RssFeeds`, `Comments`, `CommentReports`, `Users` (readers),
  `NewsletterSubscribers`, `FAQs`, `ContactUs`, `Roles`.
- **Shield permissions** use the format `ViewAny:Model` (e.g. `'ViewAny:'.class_basename($model)`). Regenerate
  them after adding a resource.
- **Dashboard home:**
  - `Widgets/StatsOverviewWidget`, `ActivityChartWidget` and `RssFeedsHealthWidget`;
  - every number comes from `Stats/Services/DashboardStatsService`;
  - an "active reader" is one whose Sanctum token was used in the last 7 days.
- **Theme** (light and dark, same palette as the website, see `DESIGN.md` in `front-tech_hub`):
  - colour scales in `app/Providers/Filament/AdminTheme.php`; use the Filament colour names (`primary`, `success`…)
    in resources, never hex values;
  - the rest in `resources/css/filament/admin-theme.css`. There is no Vite build: after editing it run
    `php artisan filament:assets` and commit `public/css/app/admin-theme.css` too;
  - the Alexandria font is self-hosted in `public/fonts/alexandria`, and the "TechHub" wordmark is an SVG in `resources/views/filament/brand.blade.php` (no font);
  - the brand (logo mark + the "TechHub" wordmark, the same in Arabic and English) is `resources/views/filament/brand.blade.php`.
  - nav badges: red = waiting for action (pending reports, unread contact messages, active feeds whose last sync failed); blue = new since this admin last opened the list (comments, readers, newsletter subscribers), via `app/Domain/Dashboard/Concerns/HasNewRecordsBadge.php` and a `markSeen()` call in the list page's `mount()`.
- **Comment moderation** (remove the comment, dismiss reports, suspend the author) goes through
  `Moderation/CommentModerationService`, never inline in a table action.

---

## Testing and quality

- `php artisan test` runs on in-memory sqlite with `RefreshDatabase`. Suites:
  - `tests/Feature/Web` (one file per module);
  - `tests/Feature/Dashboard`;
  - `tests/Feature/RssImportServiceTest.php`.
- Every new endpoint or rule gets a feature test. Test Filament pages and widgets with `Livewire::test(...)` as a
  `super_admin` (see `DashboardPagesTest`): a plain HTTP `GET /admin` returns 403 in tests.
- Queries must work on both MySQL and sqlite (e.g. `DATE(created_at)`; use `LOWER(...) LIKE` for case-insensitive
  JSON search).
- Format with `vendor/bin/pint` before committing.
- PSR-12, typed params and returns, early returns. One job per class or method. Name things for intent.
- Delete the dead code you replace, and never leave commented-out blocks.

**Anti-patterns:**
- Over-engineering: no interfaces, events or base classes "for later".
- Mixing layers: Eloquent in controllers, HTTP in services, logic in Resources.
- Magic numbers or strings that belong in enums or lang files.
- Parallel helpers when a Core helper already covers the case.

---

## Adding a Web endpoint end-to-end

1. Check `app/Domain/Core/` for something to reuse.
2. Repository method in `app/Models/{Model}/` (interface + Eloquent), plus a migration if needed.
3. Module in `app/Domain/Web/{Module}/`: DTO → Form Request → Service → Controller → Resource.
4. Route in `routes/api.php` under `v1` → `web`, with the right middleware (`auth:sanctum`, `active`, `verified`,
   `throttle`).
5. Lang keys in `en` + `ar`.
6. A feature test in `tests/Feature/Web/`, then `php artisan test` and `vendor/bin/pint`.
7. Frontend: follow "Adding an endpoint end-to-end" in `front-tech_hub/CLAUDE.md` (types → endpoints → service →
   queryKeys → hook).
8. Notion: add a row on the 🌐 Web page, and an ADR for any new architectural decision.

## Scaffolding commands

| Task | Command |
|---|---|
| New model + repository | `php artisan make:m_model {Model}` |
| New module skeleton | `php artisan make:domain {Module} --entity={Entity}` (then move it under `Web/` or `Dashboard/` per the conventions above) |
| New migration | `php artisan make:migration create_{table}_table` |
| Run migrations | `php artisan migrate` |

## Reference modules

| Pattern | Example |
|---|---|
| Thin controller + Resource + pagination | `app/Domain/Web/Articles/` |
| DTOs, Form Requests, throttled auth flows | `app/Domain/Web/Auth/` |
| Service with authorization and admin notification | `app/Domain/Web/Comments/Services/V1/CommentService.php` |
| Repository interface with `web*` methods | `app/Models/Article/ArticleRepository.php` |
| Model accessor trait | `app/Models/Article/Traits/CalculatesReadingTime.php` |
| Filament resource split into Pages / Schemas / Tables | `app/Domain/Dashboard/RssFeeds/` |

---

## Local setup

- Herd serves the API at `http://tech_hub.test` (`APP_URL`). The frontend dev server at `http://localhost:5173`
  proxies `/api` and `/s/` here.
- `.env` keys that matter (values never go in git):
  - `FRONTEND_URL` (email links, the share redirect, the Google return);
  - `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`;
  - `MAIL_*`, including `MAIL_TIMEOUT`;
  - `QUEUE_CONNECTION`;
  - `SANCTUM_EXPIRATION` (optional).
- Deployment: `docs/hostinger-auto-deploy.md`.

## Second brain (Notion)

Architecture notes live in Notion under the page **tech-hub** (`426f1c64-67df-808f-97fe-ec5f9c217b85`):
- Domain Modules, with the 🌐 Web table and the 🖥️ Dashboard page;
- Architecture Decisions, from ADR-001 to ADR-010;
- Core Helpers Reference.

Check the ADRs before changing a pattern. Record a new decision as a new ADR page.
