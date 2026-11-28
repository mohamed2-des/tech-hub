# Repository Templates

Replace `{ModelName}` with the StudlyCase model name (e.g. `Product`, `UserAddress`, `Faq`).

## Interface

`app/Models/{ModelName}/{ModelName}Repository.php`

```php
<?php

namespace App\Models\{ModelName};

use App\Repositories\BaseRepository;

interface {ModelName}Repository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);

    // Add custom query methods here
    // public function getByUser(int $userId);
}
```

## Eloquent implementation

`app/Models/{ModelName}/Eloquent/Eloquent{ModelName}Repository.php`

```php
<?php

namespace App\Models\{ModelName}\Eloquent;

use App\Models\{ModelName}\{ModelName};
use App\Models\{ModelName}\{ModelName}Repository;
use App\Repositories\EloquentBaseRepository;

class Eloquent{ModelName}Repository extends EloquentBaseRepository implements {ModelName}Repository
{
    public function __construct({ModelName} $model)
    {
        parent::__construct($model);
    }

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'));
    }

    public function adminShow($id)
    {
        return $this->model::findOrFail($id);
    }

    public function adminCreate($data)
    {
        return $this->model::create($data);
    }

    public function adminUpdate($model, $data)
    {
        $model->fill($data);
        $model->save();
        return $model;
    }

    public function adminDelete($model)
    {
        return $model->delete();
    }

    public function adminUpdateMany($ids, $data)
    {
        return $this->model::whereIn('id', $ids)->update($data);
    }

    public function adminDeleteMany($ids)
    {
        return $this->model::whereIn('id', $ids)->delete();
    }

    // Implement custom query methods here
}
```

## Minimal interface (API-only, no admin)

Reference: `app/Models/UserAddress/UserAddressRepository.php`

When the entity only needs custom queries and inherits CRUD from `BaseRepository`:

```php
<?php

namespace App\Models\{ModelName};

use App\Repositories\BaseRepository;

interface {ModelName}Repository extends BaseRepository
{
    public function getByUser(int $userId);
}
```

```php
<?php

namespace App\Models\{ModelName}\Eloquent;

use App\Models\{ModelName}\{ModelName};
use App\Models\{ModelName}\{ModelName}Repository;
use App\Repositories\EloquentBaseRepository;

class Eloquent{ModelName}Repository extends EloquentBaseRepository implements {ModelName}Repository
{
    public function __construct({ModelName} $model)
    {
        parent::__construct($model);
    }

    public function getByUser(int $userId)
    {
        return $this->model::where('user_id', $userId)->latest()->get();
    }
}
```

## Service injection

```php
use App\Models\{ModelName}\{ModelName}Repository;

class {Entity}Service
{
    public function __construct(
        private {ModelName}Repository $repository,
    ) {}

    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    public function update($model, array $data)
    {
        $this->repository->update($model, $data);
        return $model->fresh();
    }

    public function destroy($model): void
    {
        $this->repository->delete($model);
    }
}
```

## Binding reference

Auto-binding in `app/Providers/RepositoryProvider.php` scans `app/Models/*` directories:

```php
$repositoryInterface = "App\\Models\\{$module}\\{$module}Repository";
$eloquentClass       = "App\\Models\\{$module}\\Eloquent\\Eloquent{$module}Repository";
$modelClass          = "App\\Models\\{$module}\\{$module}";

$this->app->bind($repositoryInterface, function () use ($eloquentClass, $modelClass) {
    return new $eloquentClass(new $modelClass);
});
```

Requirements for auto-binding:
1. Model class at `app/Models/{ModelName}/{ModelName}.php`
2. Interface at `app/Models/{ModelName}/{ModelName}Repository.php`
3. Implementation at `app/Models/{ModelName}/Eloquent/Eloquent{ModelName}Repository.php`

## Real examples in this project

| Pattern | Reference |
|---------|-----------|
| Standard admin CRUD | `app/Models/Faq/` |
| Admin CRUD + custom query | `app/Models/Product/` |
| Minimal + custom query | `app/Models/UserAddress/` |
| Admin CRUD + relations in show | `app/Models/Order/` |
| Many custom methods | `app/Models/Rating/` |

## Scaffold command

```bash
php artisan make:m_model {ModelName}
```

Creates model, interface, and Eloquent implementation with default admin CRUD stubs.
