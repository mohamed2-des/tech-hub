<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModelCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:m_model {name : The name of the model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a model with repository pattern (Model, Repository interface, and Eloquent implementation)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $modelName = ucfirst($name);

        // Create directories
        $modelPath = app_path("Models/{$modelName}");
        $eloquentPath = app_path("Models/{$modelName}/Eloquent");

        if (!File::exists($modelPath)) {
            File::makeDirectory($modelPath, 0755, true);
        }

        if (!File::exists($eloquentPath)) {
            File::makeDirectory($eloquentPath, 0755, true);
        }

        // Create Model file
        $this->createModel($modelName);

        // Create Repository interface
        $this->createRepository($modelName);

        // Create Eloquent Repository implementation
        $this->createEloquentRepository($modelName);

        $this->info("Model structure created successfully for {$modelName}!");
        $this->info("Files created:");
        $this->line("- app/Models/{$modelName}/{$modelName}.php");
        $this->line("- app/Models/{$modelName}/{$modelName}Repository.php");
        $this->line("- app/Models/{$modelName}/Eloquent/Eloquent{$modelName}Repository.php");
    }

    protected function createModel($modelName)
    {
        $stub = $this->getModelStub();
        $stub = str_replace('{{ModelName}}', $modelName, $stub);
        $stub = str_replace('{{modelNameLower}}', strtolower($modelName), $stub);

        $path = app_path("Models/{$modelName}/{$modelName}.php");
        File::put($path, $stub);
    }

    protected function createRepository($modelName)
    {
        $stub = $this->getRepositoryStub();
        $stub = str_replace('{{ModelName}}', $modelName, $stub);

        $path = app_path("Models/{$modelName}/{$modelName}Repository.php");
        File::put($path, $stub);
    }

    protected function createEloquentRepository($modelName)
    {
        $stub = $this->getEloquentRepositoryStub();
        $stub = str_replace('{{ModelName}}', $modelName, $stub);

        $path = app_path("Models/{$modelName}/Eloquent/Eloquent{$modelName}Repository.php");
        File::put($path, $stub);
    }

    protected function getModelStub()
    {
        return <<<'EOT'
<?php

namespace App\Models\{{ModelName}};

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {{ModelName}} extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        // Add your fillable fields here
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        // Add hidden fields here
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Add your casts here
        ];
    }
}
EOT;
    }

    protected function getRepositoryStub()
    {
        return <<<'EOT'
<?php
namespace App\Models\{{ModelName}};

use App\Repositories\BaseRepository;

interface {{ModelName}}Repository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
}
EOT;
    }

    protected function getEloquentRepositoryStub()
    {
        return <<<'EOT'
<?php
namespace App\Models\{{ModelName}}\Eloquent;

use App\Models\{{ModelName}}\{{ModelName}}Repository;
use App\Repositories\EloquentBaseRepository;

class Eloquent{{ModelName}}Repository extends EloquentBaseRepository implements {{ModelName}}Repository
{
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

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'));
    }

    public function adminShow($id)
    {
        return $this->model::findOrFail($id);
    }

    public function adminUpdateMany($ids, $data)
    {
        return $this->model::whereIn('id', $ids)->update($data);
    }

    public function adminDeleteMany($ids)
    {
        return $this->model::whereIn('id', $ids)->delete();
    }
}
EOT;
    }
}
