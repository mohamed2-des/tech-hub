---
name: generate-migration
description: >-
  Generate Laravel migrations following Mabiti project conventions. Creates tables
  and alter migrations with indexes, foreign keys, soft deletes, and field
  comments. Use when adding database tables, columns, pivot tables, or when the
  user asks for a migration.
---

# Generate Migration

Generate Laravel migrations for this project. Read a similar existing migration in `database/migrations/` before writing.

## Requirements

- Follow project naming conventions.
- Add indexes when appropriate.
- Add foreign keys.
- Use soft deletes when needed.
- Add comments for important fields.
- Status/type columns: `unsignedTinyInteger` backed by `App\Enums\{Model}\{Name}Enum` (see `app/Enums/{Model}/`).

## Workflow

```
- [ ] 1. Determine migration type: create table, alter table, or pivot
- [ ] 2. Read sibling migration + target model (if exists) for conventions
- [ ] 3. Name file and table correctly
- [ ] 4. Write up() with columns, FKs, indexes, comments, softDeletes
- [ ] 5. Write reversible down()
- [ ] 6. Run: php artisan make:migration {name}
```

## Naming conventions

### File names

| Type | Pattern | Example |
|------|---------|---------|
| Create table | `{date}_create_{table}_table.php` | `2026_04_14_000002_create_orders_table.php` |
| Add column(s) | `{date}_add_{columns}_to_{table}_table.php` | `2026_04_21_000002_add_rejection_reason_to_orders_table.php` |
| Alter / update | `{date}_update_{table}.php` or descriptive name | `2026_04_26_230603_update_salon_and_appointments.php` |

Generate with artisan, then edit the stub:

```bash
php artisan make:migration create_products_table
php artisan make:migration add_status_to_orders_table --table=orders
```

### Table names

- snake_case, plural: `user_addresses`, `settlement_requests`, `order_items`
- Pivot tables: alphabetical singular pair — `category_product`
- Foreign key columns: `{model_singular}_id` — `user_id`, `salon_id`

## Migration structure

Use anonymous class (project standard):

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ...
    }

    public function down(): void
    {
        // ...
    }
};
```

Always include `public function up(): void` and `public function down(): void`.

## Foreign keys

Prefer `foreignId` shorthand (used in orders, products, complaints):

```php
$table->foreignId('user_id')->constrained()->onDelete('cascade');
$table->foreignId('salon_id')->constrained('salons')->cascadeOnDelete();
$table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
```

When column is added separately, use explicit foreign (settlement_requests pattern):

```php
$table->unsignedBigInteger('salon_id');
// ... other columns ...
$table->foreign('salon_id')->references('id')->on('salons')->onDelete('cascade');
```

Delete behavior:
- **cascade** — child rows deleted with parent (orders, order_items)
- **nullOnDelete** — optional references (courier assignments)

In `down()`, drop foreign keys before dropping columns:

```php
$table->dropForeign(['pickup_courier_id']);
$table->dropColumn(['pickup_courier_id']);
```

## Indexes

Add when appropriate:

| Scenario | Pattern |
|----------|---------|
| Foreign key (high-traffic lookups) | `$table->index('salon_id')` |
| Unique business key | `$table->string('code')->nullable()->unique()` |
| Pivot / join uniqueness | `$table->unique(['category_id', 'product_id'])` |
| Composite filter queries | `$table->index(['settlement_request_id', 'order_id'])` |
| Polymorphic | `$table->morphs('rateable')` (creates index automatically) |

`foreignId()->constrained()` already indexes the column — add explicit `$table->index()` when using `unsignedBigInteger` + separate `foreign()`.

## Soft deletes

Add `$table->softDeletes()` when the model uses `SoftDeletes` trait.

Project examples: `products`, `salons`, `admins`.

```php
$table->timestamps();
$table->softDeletes();
```

Place after `timestamps()`. Include in model: `use SoftDeletes;`

## Comments

Add `->comment()` on enum-like and status fields:

```php
use App\Enums\Property\PropertyStatusEnum;

$table->unsignedTinyInteger('status')
    ->default(PropertyStatusEnum::ACTIVE->value)
    ->comment('1=active, 2=inactive, 3=under_management');
$table->index('status');
```

Enums live in `app/Enums/{Model}/` with namespace `App\Enums\{Model}` (Angz-style mini-folders).

Use PHP block comments above related field groups:

```php
// Pickup location
$table->decimal('pickup_lat', 10, 7);
$table->decimal('pickup_lng', 10, 7);
```

Comment any field whose values are not self-evident (status, type, role, source).

## Pivot tables

Alphabetical singular pair naming: `category_salon` (not `salon_category`).

```php
Schema::create('category_salon', function (Blueprint $table) {
    $table->id();
    $table->foreignId('salon_id')->constrained('salons')->cascadeOnDelete();
    $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
    $table->unique(['salon_id', 'category_id']);
    $table->timestamps();
});
```

## Common column types

| Purpose | Type |
|---------|------|
| Translatable text | `$table->json('name')` |
| Coordinates | `$table->decimal('lat', 10, 7)` |
| Money | `$table->decimal('amount', 10, 2)` |
| Boolean flag | `$table->boolean('is_active')->default(true)` |
| Status / enum | `$table->unsignedTinyInteger('type')->default(EnumCase::VALUE->value)` |
| Enum default | Use PHP enum `->value` in migration default + `->comment('1=women, 2=men, 3=both')` |
| Polymorphic | `$table->morphs('rateable')` or nullableMorphs |

## Alter table migrations

```php
Schema::table('orders', function (Blueprint $table) {
    $table->text('rejection_reason')->nullable()->after('notes');
});
```

Use `->after('column')` to control column order when adding to existing tables.

## Create table checklist

```
- [ ] $table->id()
- [ ] Foreign keys with onDelete behavior
- [ ] Business columns with correct types/defaults
- [ ] ->comment() on status/type/enum fields
- [ ] $table->timestamps()
- [ ] $table->softDeletes() if model uses SoftDeletes
- [ ] Indexes on FKs and frequently queried columns
- [ ] Reversible down()
```

## Anti-patterns

- Do **not** use `$table->increments()` — use `$table->id()`
- Do **not** skip `down()` or leave it empty
- Do **not** forget `dropForeign` before `dropColumn`
- Do **not** add soft deletes without `SoftDeletes` on the model
- Do **not** use ambiguous column names without comments for enum values

## After migration

If creating a new entity:
1. Run `php artisan migrate`
2. Create model: `php artisan make:m_model {ModelName}` — see [create-repository](../create-repository/SKILL.md)
3. Generate API: [generate-crud-api](../generate-crud-api/SKILL.md)

## Additional resources

- Templates and examples: [reference.md](reference.md)
