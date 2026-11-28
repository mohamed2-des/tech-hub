# Migration Templates

Enums for status/type columns: `app/Enums/{Model}/{Name}Enum.php`, namespace `App\Enums\{Model}` (mini-folders under `app/Enums/`, same idea as Angz `app/Enum/`).

## Create table

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{table_name}', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('name');
            $table->tinyInteger('status')->default(0)->comment('0=pending, 1=active, 2=inactive');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes(); // only if model uses SoftDeletes

            $table->index('user_id'); // when using unsignedBigInteger + foreign() separately
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{table_name}');
    }
};
```

Reference: `database/migrations/2026_04_14_000002_create_orders_table.php`

---

## Add columns to existing table

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('{table_name}', function (Blueprint $table) {
            $table->foreignId('{related}_id')
                ->nullable()
                ->after('{existing_column}')
                ->constrained('{related_table}')
                ->nullOnDelete();

            $table->tinyInteger('type')
                ->nullable()
                ->after('is_read')
                ->comment('0 = user, 1 = salon');
        });
    }

    public function down(): void
    {
        Schema::table('{table_name}', function (Blueprint $table) {
            $table->dropForeign(['{related}_id']);
            $table->dropColumn(['{related}_id', 'type']);
        });
    }
};
```

Reference: `database/migrations/2026_04_25_000001_add_type_to_contact_us_table.php`

---

## Pivot table

```php
Schema::create('{singular_a}_{singular_b}', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
    $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
    $table->timestamps();

    $table->unique(['category_id', 'product_id']);
});
```

Reference: `database/migrations/2026_04_11_170001_create_products_table.php`

---

## Polymorphic relation

```php
Schema::create('ratings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->unsignedTinyInteger('rating');
    $table->text('comment')->nullable();
    $table->morphs('rateable'); // rateable_id + rateable_type + index
    $table->timestamps();
});
```

Reference: `database/migrations/2025_12_14_094132_create_ratings_table.php`

---

## Explicit foreign key (alternative style)

```php
Schema::create('settlement_requests', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('salon_id');
    $table->decimal('amount', 10, 2);
    $table->tinyInteger('status')->default(0)->comment('0=pending, 1=approved, 2=rejected');
    $table->timestamps();

    $table->foreign('salon_id')->references('id')->on('salons')->onDelete('cascade');
});
```

Reference: `database/migrations/2026_04_25_010612_create_settlement_requests_table.php`

---

## Soft deletes decision

| Add softDeletes | When |
|-----------------|------|
| Yes | Model uses `SoftDeletes`, user-facing entities that need recovery (products, salons) |
| No | Pivot tables, logs, junction records, immutable transactions |

---

## Index decision guide

| Add index | When |
|-----------|------|
| FK column | Separate `unsignedBigInteger` + `foreign()`, or high-traffic joins |
| `unique()` | Business keys: `code`, email, phone, composite pivot keys |
| Composite `[a, b]` | Queries filter by both columns together |
| Skip | Low-volume tables, columns already covered by `foreignId()->constrained()` |

---

## Comment decision guide

| Add comment | Example |
|-------------|---------|
| Status fields | `'0=pending, 1=approved, 2=rejected'` |
| Type fields | `'1: normal, 2: fast'` |
| Payment source | `'1: Wallet, 2: visa, 3: cash'` |
| Role / actor type | `'0 = user, 1 = salon'` |
| Skip | Self-explanatory: `name`, `email`, `address`, timestamps |

---

## Artisan commands

```bash
# Create new table
php artisan make:migration create_{table}_table

# Add column to existing table
php artisan make:migration add_{column}_to_{table}_table --table={table}

# Run
php artisan migrate

# Rollback last batch
php artisan migrate:rollback
```

---

## Real examples in this project

| Pattern | File |
|---------|------|
| Full create with FKs + comments | `2026_04_14_000002_create_orders_table.php` |
| Create + softDeletes + index | `2026_04_11_170001_create_products_table.php` |
| Add nullable FK columns | `2026_04_20_000001_add_pickup_and_delivery_courier_ids_to_orders_table.php` |
| Add column with comment | `2026_04_25_000001_add_type_to_contact_us_table.php` |
| Simple create | `2026_04_14_000001_create_user_addresses_table.php` |
| Pivot with unique | `2026_04_11_170001_create_products_table.php` (category_product) |
