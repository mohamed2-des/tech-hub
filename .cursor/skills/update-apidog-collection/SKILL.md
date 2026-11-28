---
name: update-apidog-collection
description: >-
  Keep api_collection/Mabiti.apidog.json in sync with Laravel API routes. Use when
  adding, changing, or removing any API endpoint, route, request body, response
  shape, auth requirement, or when the user mentions Apidog, Mabiti.apidog.json,
  or the API collection.
---

# Update Apidog Collection

Whenever an API endpoint changes, update the Apidog collection in the same task. Do not leave collection drift for a follow-up.

## Mandatory trigger

Run this skill after any of:

- New/changed/removed route in `routes/api.php`
- Request field add/remove/rename (Form Request / DTO)
- Response shape change (Resource / success payload)
- Auth middleware change (`auth:sanctum`, public ↔ protected)
- Endpoint rename, path change, or method change

## Bootstrap (first time)

If `api_collection/` does not exist yet:

1. Copy `C:\laragon\www\angz\api_collection\build_angz_collection.py` as `api_collection/build_mabiti_collection.py`
2. Rename collection title/export to Mabiti and rewrite folders/paths to match `routes/api.php` (`/auth`, `/static`, `/shared`, `/settings`, `/notifications`, `/wallet`, `/loyalty-points`, `/user`, `/messages`)
3. Generate `api_collection/Mabiti.apidog.json`
4. Never keep Angz endpoint names (employees, tasks, packages) or `/mobile/` prefixes

## Workflow

```
- [ ] 1. Identify which endpoints changed (path, method, body, response, auth)
- [ ] 2. Edit api_collection/build_mabiti_collection.py to match routes/api.php
- [ ] 3. Regenerate: python api_collection/build_mabiti_collection.py
- [ ] 4. Confirm api_collection/Mabiti.apidog.json was updated
- [ ] 5. Spot-check the changed endpoints in the generated JSON
```

## Source of truth

| Layer | File |
|-------|------|
| Routes | `routes/api.php` |
| Collection builder | `api_collection/build_mabiti_collection.py` |
| Generated export | `api_collection/Mabiti.apidog.json` |

**Never hand-edit `Mabiti.apidog.json` for endpoint definitions.** Change the Python builder, then regenerate.

## What to update in the builder

For each changed endpoint, keep these aligned with code:

- HTTP method + path (`/auth/...`, `/shared/...`, `/wallet/...` under `/api/v1`)
- Folder grouping (Auth, Static, Shared, Settings, Notifications, Wallet, Loyalty Points, User, Messages)
- Auth (`auth_bearer=True` when route uses `auth:sanctum`)
- JSON body schema + example, or multipart fields
- Description notes (OTP rules, required fields, phone normalization)
- Success response example via `ok_example(...)`
- Request error example via `err_example(...)` (auto-attached by `make_api`; override with `error_example=` / `validation_example=`)
- Auth endpoints also get Unauthorized (401); body endpoints also get Validation Error (422)

### Body example format (critical)

Apidog's Body editor expects `requestBody.examples[].value` as a **JSON string**.

- Use `json_body(...)` — it stringifies the example via `json.dumps`.
- Response examples already use `ok_example(...)` (string).
- Never put a raw Python/JSON object in `examples[].value` — Apidog shows `[object Object]` until you clear and Auto-generate.

## Regenerate command

From project root:

```bash
python api_collection/build_mabiti_collection.py
```

Expected output includes: `Updated .../api_collection/Mabiti.apidog.json`

## Done criteria

- Builder reflects the new/changed/removed endpoint
- `Mabiti.apidog.json` regenerated in the same change set as the API code
- No stale fields left in examples or schemas
