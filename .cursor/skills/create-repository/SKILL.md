---
name: create-repository
description: >-
  Generate repository interface and Eloquent implementation for Mabiti Laravel
  models. Extends BaseRepository with admin CRUD methods and custom query
  methods. Use when creating a repository, model data layer, Eloquent
  repository, or repository binding for a new entity.
---

# Create Repository

Generate a repository interface and Eloquent implementation for this project. Read a sibling repository first (e.g. `app/Models/Faq/`, `app/Models/Product/`).

## Requirements

- Extend BaseRepository.
- Implement CRUD methods.
- Follow existing repository conventions.
- Register binding example if needed.

## Workflow

```
- [ ] 1. Identify model name and custom query methods needed
- [ ] 2. Read a sibling repository for style (Faq = minimal, Product = custom methods)
- [ ] 3. Scaffold or create interface + Eloquent class
- [ ] 4. Add domain-specific methods to interface and implementation
- [ ] 5. Confirm auto-binding (default) or register manually
```

## File layout

```
app/Models/{ModelName}/
├── {ModelName}.php
├── {ModelName}Repository.php          ← interface
└── Eloquent/Eloquent{ModelName}Repository.php
```

## Conventions

| Rule | Detail |
|------|--------|
| Interface namespace | `App\Models\{ModelName}\{ModelName}Repository` |
| Implementation namespace | `App\Models\{ModelName}\Eloquent\Eloquent{ModelName}Repository` |
| Interface extends | `App\Repositories\BaseRepository` |
| Class extends | `App\Repositories\EloquentBaseRepository` |
| Constructor | Inject model, call `parent::__construct($model)` when overriding |

### Inherited CRUD (from BaseRepository / EloquentBaseRepository)

Do **not** re-declare these in the interface unless adding domain-specific behavior:

- `create($data)`, `update($model, $data)`, `delete($model)`
- `find($id)`, `get()`, `all($orderBy, $sortedBy)`
- Query helpers: `where`, `whereIn`, `findByAttributes`, `getByAttributes`, etc.

Services use inherited methods for standard CRUD (see `AddressService` using `create`, `update`, `delete`, `find`).

When a list query exposes computed model accessors (e.g. `is_open`), call the accessor trait's eager-load scope (e.g. `->withTodayShiftTimes()`). See [model-accessors](../model-accessors/SKILL.md).

### Admin CRUD methods (declare in interface + implement)

Standard admin pattern used across the project:

| Method | Purpose |
|--------|---------|
| `adminIndex()` | List/query builder for admin listing |
| `adminShow($id)` | Find single record (`findOrFail`, optionally with relations) |
| `adminCreate($data)` | Create via `$this->model::create($data)` |
| `adminUpdate($model, $data)` | Fill, save, return model |
| `adminDelete($model)` | Delete model instance |
| `adminUpdateMany($ids, $data)` | Bulk update by IDs |
| `adminDeleteMany($ids)` | Bulk delete by IDs |

Add custom domain methods to the interface **and** the Eloquent class (e.g. `getByUser`, `getBySalonAndCategory`).

Inherited base helpers used by auth services without redeclaration: `findByEmail()`, `create()`, `adminUpdate()`.

### Eloquent implementation patterns

**adminIndex** — return query builder from `all()`:
```php
return $this->all('created_at', request('order_by', 'desc'));
```

**adminUpdate** — fill + save + return:
```php
$model->fill($data);
$model->save();
return $model;
```

**Custom queries** — use `$this->model` or static model reference with scopes/relations.

## Binding

`RepositoryProvider` auto-binds every folder under `app/Models/`:

```php
$this->app->bind(
    "App\\Models\\{$module}\\{$module}Repository",
    fn () => new Eloquent{$module}Repository(new {$module}())
);
```

**No manual registration needed** when the model folder exists at `app/Models/{ModelName}/`.

Manual binding (only if auto-scan does not apply):

```php
// app/Providers/RepositoryProvider.php
$this->app->bind(ProductRepository::class, function () {
    return new EloquentProductRepository(new Product());
});
```

## Quick scaffold

```bash
php artisan make:m_model {ModelName}
```

Then customize the generated interface and Eloquent class with domain-specific methods. Remove unused admin methods only if the entity will never need admin CRUD.

## Anti-patterns

- Do **not** put business logic in repositories — only data access
- Do **not** create repositories inside `app/Domain/` — use `app/Models/{ModelName}/`
- Do **not** duplicate BaseRepository methods without adding behavior
- Do **not** return raw arrays from repositories — return models, collections, or query builders

## Additional resources

- Full templates: [reference.md](reference.md)
- Domain HTTP layer (Controller, Service, DTO): [create-domain-module](../create-domain-module/SKILL.md)
