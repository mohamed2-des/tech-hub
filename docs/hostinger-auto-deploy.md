# Hostinger Auto Deploy (GitHub Webhook)

On every push to `main`, GitHub POSTs to the Hostinger webhook. The server verifies HMAC SHA-256, queues a deploy, and Cron runs the fixed deploy commands.

**Never commit real secrets.** Put them only in the server `.env`.

---

## Files in this repo

| File | Role |
|---|---|
| `public/deploy-webhook.php` | HTTP endpoint for GitHub |
| `scripts/deploy.php` | CLI runner (Cron / spawned after webhook) |
| `scripts/deploy-lib.php` | Signature checks, lock, fixed deploy steps |
| `.env.example` | Placeholder keys only (`GITHUB_WEBHOOK_SECRET`, …) |

---

## What runs on a real deploy

Nothing from the HTTP body is executed. Branch and commands are fixed in code:

1. `git fetch --prune origin main`
2. `git checkout -f main`
3. `git reset --hard origin/main` (avoids Filament/local dirty-tree pull failures)
4. `php artisan config:clear` / `route:clear` / `view:clear` / `event:clear`
5. `composer install --no-dev --optimize-autoloader --no-interaction`
6. `php artisan migrate --force`
7. Clear caches again
8. `php artisan storage:link` only if `public/storage` is missing

Also: `artisan down` before steps, `artisan up` after success. On failure the app stays in maintenance until you run `php artisan up`.

---

## Step-by-step setup (follow in order)

Replace paths/domain with yours. Jawaar Hostinger example:

- Project: `/home/u668848674/websites/lx3gzT6WN/public_html`
- Webhook URL: `https://YOUR-DOMAIN.com/deploy-webhook.php`
- Document root must be the `public/` folder

### Step 1 — Pull code on the server

```bash
cd /home/u668848674/websites/lx3gzT6WN/public_html
git pull origin main
```

Confirm files exist:

```bash
ls public/deploy-webhook.php scripts/deploy.php scripts/deploy-lib.php
```

### Step 2 — Generate secret and edit server `.env`

```bash
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

```bash
nano .env
```

Add (use the generated secret; do not commit this file):

```env
GITHUB_WEBHOOK_SECRET=PASTE_GENERATED_SECRET_HERE
DEPLOY_DRY_RUN=true
DEPLOY_PHP_BINARY=/usr/bin/php8.3
DEPLOY_COMPOSER_BINARY=/usr/local/bin/composer
```

Find PHP / Composer if paths differ:

```bash
ls /usr/bin/php8.3 /opt/alt/php83/usr/bin/php
which composer
ls -la /usr/local/bin/composer /usr/bin/composer composer.phar 2>/dev/null
```

If Composer is missing, install `composer.phar` in the project root and set `DEPLOY_COMPOSER_BINARY` to that absolute path.

### Step 3 — Document root

In hPanel, set the site document root to `.../public_html/public` (the Laravel `public` directory).

Webhook URL must be:

```text
https://YOUR-DOMAIN.com/deploy-webhook.php
```

Not a GitHub username. Not the project root.

### Step 4 — Create GitHub webhook

GitHub → repo → **Settings** → **Webhooks** → **Add webhook**:

| Field | Value |
|---|---|
| Payload URL | `https://YOUR-DOMAIN.com/deploy-webhook.php` |
| Content type | `application/json` |
| Secret | same as `GITHUB_WEBHOOK_SECRET` |
| SSL verification | Enable |
| Which events? | Just the **push** event |
| Active | checked |

Click **Add webhook**.

### Step 5 — Verify `ping` (no deploy)

GitHub → Webhooks → your hook → **Recent Deliveries** → open `ping`.

Expect:

- HTTP **200**
- Body: `{"ok":true,"pong":true}`

On the server:

```bash
cd /home/u668848674/websites/lx3gzT6WN/public_html
tail -n 20 storage/logs/deploy.log
```

Expect a line like:

```text
Ping accepted delivery=...
```

### Step 6 — Add Cron (required on Shared Hosting)

Hostinger **rejects** cron commands that contain `>` / `>>` / `|`.

hPanel → Cron Jobs → every minute (`* * * * *`):

```bash
/usr/bin/php /home/u668848674/websites/lx3gzT6WN/public_html/scripts/deploy.php
```

Keep your queue cron as well if the app uses queues, for example:

```bash
/usr/bin/php /home/u668848674/websites/lx3gzT6WN/public_html/artisan queue:work --stop-when-empty
```

### Step 7 — Dry-run test (safe)

Keep `DEPLOY_DRY_RUN=true`.

Push a small commit to `main`, or in Recent Deliveries click **Redeliver** on a `push` to `main`.

On the server:

```bash
tail -n 50 storage/logs/deploy.log
```

Expect:

```text
Dry run accepted push to main. No commands executed.
```

GitHub response should be `{"ok":true,"dry_run":true}`.

### Step 8 — Enable real deploy

```bash
nano .env
```

Set:

```env
DEPLOY_DRY_RUN=false
```

Push again to `main` (or Redeliver).

Watch:

```bash
tail -f storage/logs/deploy.log
```

Success looks like:

```text
Queued deployment ...
Runner picked up ...
Deployment started for branch main.
...
Deployment finished successfully.
```

Also check:

```bash
cat storage/framework/deploy-status.json
```

Expect `"status": "success"`.

---

## Log & status commands (server)

Always `cd` to the project first:

```bash
cd /home/u668848674/websites/lx3gzT6WN/public_html
```

| Goal | Command |
|---|---|
| Last deploy lines | `tail -n 80 storage/logs/deploy.log` |
| Live follow | `tail -f storage/logs/deploy.log` *(Ctrl+C to stop)* |
| Success/fail highlights | `grep -E 'FAILED\|success\|Dry run\|Queued\|Ping\|invalid_signature\|composer' storage/logs/deploy.log \| tail -n 40` |
| Last deploy result JSON | `cat storage/framework/deploy-status.json` |
| Queue / lock files | `ls -la storage/framework/deploy-*.json storage/framework/deploy-*.lock 2>/dev/null` |
| Maintenance on/off | `test -f storage/framework/down && echo MAINTENANCE_ON \|\| echo SITE_UP` |
| Laravel app log | `tail -n 50 storage/logs/laravel.log` |

Leave maintenance if a failed deploy left the site down:

```bash
/usr/bin/php artisan up
```

---

## Common failures (from real Hostinger runs)

### `FAILED to start command` on `composer install`

Cron PATH often does not include `composer`.

Fix: set absolute path in `.env`:

```env
DEPLOY_COMPOSER_BINARY=/usr/local/bin/composer
DEPLOY_PHP_BINARY=/usr/bin/php8.3
```

Then finish once manually:

```bash
/usr/bin/php artisan up
/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader --no-interaction
/usr/bin/php artisan migrate --force --no-interaction
```

### Dirty tree / `git pull` stuck (Filament assets)

Server-local changes under `public/js/filament`, `composer.lock`, etc. block a plain pull.

This project uses `git reset --hard origin/main` after fetch. If an old deploy left the site down:

```bash
/usr/bin/php artisan up
pkill -f 'scripts/deploy.php' || true
git fetch --prune origin main
git reset --hard origin/main
```

Do **not** run `git clean -fd` (would risk deleting untracked `.env`).

### `401 webhook_not_configured` / `403 invalid_signature`

- Secret missing or shorter than 16 chars in server `.env`
- Secret on GitHub ≠ server `.env`
- Content type should be `application/json`

### Cron command rejected by Hostinger

Remove redirects. Use only:

```bash
/usr/bin/php /home/.../scripts/deploy.php
```

---

## Simple rollback

`head_before` is in `storage/framework/deploy-status.json`.

```bash
cd /home/u668848674/websites/lx3gzT6WN/public_html
/usr/bin/php artisan down --retry=60
git reset --hard PREVIOUS_SHA
/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader --no-interaction
# only if a migration from the bad deploy ran and is safe to undo:
/usr/bin/php artisan migrate:rollback --step=1 --force
/usr/bin/php artisan config:clear
/usr/bin/php artisan route:clear
/usr/bin/php artisan view:clear
/usr/bin/php artisan up
```

---

## Security notes

- Never commit `.env` or a real `GITHUB_WEBHOOK_SECRET`
- Invalid/missing signature → `401` / `403`
- Only `push` to `refs/heads/main` deploys (`ping` does not deploy)
- Concurrent deploys locked with `flock`
- Webhook responses do not expose secrets or stack traces
