<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeDomainCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:domain
                            {name : The name of the domain}
                            {--entity= : The name of the entity (defaults to singular of domain name)}
                            {--no-controller : Skip controller creation}
                            {--no-request : Skip request creation}
                            {--no-resource : Skip resource creation}
                            {--no-service : Skip service creation}
                            {--no-dto : Skip DTO creation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new domain structure (Models should be created in app/Models)';

    protected string $domainName;
    protected string $entityName;
    protected string $domainPath;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Support nested domain paths such as Client/Order or Client_Order.
        $domainInput = (string) $this->argument('name');
        $domainParts = $this->parseDomainParts($domainInput);

        if ($domainParts === []) {
            $this->error('Domain name is required. Example: Client/Order');
            return self::FAILURE;
        }

        // The entity name is the last part
        $lastPart = $domainParts[array_key_last($domainParts)];

        $this->domainName = implode('\\', $domainParts);
        $this->entityName = $this->option('entity')
            ? Str::studly($this->option('entity'))
            : Str::singular($lastPart);

        // Create the path with forward slashes for directories
        $domainPathSegments = implode('/', $domainParts);
        $this->domainPath = app_path("Domain/{$domainPathSegments}");

        $this->info("Creating domain structure for: {$domainPathSegments}");
        $this->info("Entity name: {$this->entityName}");

        // Create directory structure
        $this->createDirectoryStructure();

        if (!$this->option('no-controller')) {
            $this->createController();
        }

        if (!$this->option('no-request')) {
            $this->createRequests();
        }

        if (!$this->option('no-resource')) {
            $this->createResource();
        }

        if (!$this->option('no-service')) {
            $this->createService();
        }

        if (!$this->option('no-dto')) {
            $this->createDTO();
        }

        $this->info("\n✅ Domain structure created successfully!");
        $this->displayCreatedStructure();
        return self::SUCCESS;
    }

    protected function parseDomainParts(string $domainInput): array
    {
        $normalized = trim(str_replace('\\', '/', $domainInput), " \t\n\r\0\x0B/");

        if ($normalized === '') {
            return [];
        }

        $parts = preg_split('/[\/_-]+/', $normalized) ?: [];

        return array_values(array_filter(array_map(
            static fn(string $part): string => Str::studly($part),
            $parts
        )));
    }

    protected function createDirectoryStructure(): void
    {
        $directories = [
            'Http/Controllers/V1',
            'Http/Requests/V1',
            'Http/Resources/V1',
            'Services/V1',
            'DTO/V1',
        ];

        foreach ($directories as $directory) {
            $path = "{$this->domainPath}/{$directory}";
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
        }
    }

    protected function createController(): void
    {
        $content = $this->getControllerStub();
        $path = "{$this->domainPath}/Http/Controllers/V1/{$this->entityName}Controller.php";
        File::put($path, $content);
        $this->line("Created: {$path}");
    }

    protected function createRequests(): void
    {
        $requests = ['Store', 'Update'];
        foreach ($requests as $type) {
            $content = $this->getRequestStub($type);
            $path = "{$this->domainPath}/Http/Requests/V1/{$type}{$this->entityName}Request.php";
            File::put($path, $content);
            $this->line("Created: {$path}");
        }
    }

    protected function createResource(): void
    {
        $content = $this->getResourceStub();
        $path = "{$this->domainPath}/Http/Resources/V1/{$this->entityName}Resource.php";
        File::put($path, $content);
        $this->line("Created: {$path}");
    }

    protected function createService(): void
    {
        $content = $this->getServiceStub();
        $path = "{$this->domainPath}/Services/V1/{$this->entityName}Service.php";
        File::put($path, $content);
        $this->line("Created: {$path}");
    }

    protected function createDTO(): void
    {
        $content = $this->getDTOStub();
        $path = "{$this->domainPath}/DTO/V1/{$this->entityName}DTO.php";
        File::put($path, $content);
        $this->line("Created: {$path}");
    }

    protected function getControllerStub(): string
    {
        $entityVariable = Str::camel($this->entityName);
        $entityPlural = Str::plural($this->entityName);

        return <<<PHP
<?php

namespace App\Domain\\{$this->domainName}\Http\Controllers\V1;

use App\Domain\\{$this->domainName}\DTO\V1\\{$this->entityName}DTO;
use App\Domain\\{$this->domainName}\Http\Requests\V1\Store{$this->entityName}Request;
use App\Domain\\{$this->domainName}\Http\Requests\V1\Update{$this->entityName}Request;
use App\Domain\\{$this->domainName}\Http\Resources\V1\\{$this->entityName}Resource;
use App\Domain\\{$this->domainName}\Services\V1\\{$this->entityName}Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class {$this->entityName}Controller extends Controller
{
    public function __construct(
        protected {$this->entityName}Service \$service
    ) {}

    public function index()
    {
        \${$entityPlural} = \$this->service->getAll();
        return responseSuccess({$this->entityName}Resource::collection(\${$entityPlural}), getLogicLang('retrieve_success'));
    }

    public function store(Store{$this->entityName}Request \$request): JsonResponse
    {
        \$dto = {$this->entityName}DTO::fromRequest(\$request->validated());
        \${$entityVariable} = \$this->service->create(\$dto);
        return responseSuccess(new {$this->entityName}Resource(\${$entityVariable}), getLogicLang('create_success'));
    }

    public function show(int \$id): JsonResponse
    {
        \${$entityVariable} = \$this->service->getById(\$id);
        return responseSuccess(new {$this->entityName}Resource(\${$entityVariable}), getLogicLang('show_success'));
    }

    public function update(Update{$this->entityName}Request \$request, int \$id): JsonResponse
    {
        \$dto = {$this->entityName}DTO::fromRequest(\$request->validated());
        \${$entityVariable} = \$this->service->update(\$id, \$dto);
        return responseSuccess(new {$this->entityName}Resource(\${$entityVariable}), getLogicLang('update_success'));
    }

    public function destroy(int \$id): JsonResponse
    {
        \$this->service->delete(\$id);
        return responseSuccess(null, getLogicLang('delete_success'));
    }
}

PHP;
    }

    protected function getRequestStub(string $type): string
    {
        return <<<PHP
<?php

namespace App\Domain\\{$this->domainName}\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class {$type}{$this->entityName}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Add your validation rules here
        ];
    }
}

PHP;
    }

    protected function getResourceStub(): string
    {
        return <<<PHP
<?php

namespace App\Domain\\{$this->domainName}\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class {$this->entityName}Resource extends JsonResource
{
    public function toArray(Request \$request): array
    {
        return [
            'id' => \$this->id,
            // Add your resource fields here
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ];
    }
}

PHP;
    }

    protected function getServiceStub(): string
    {
        $repositoryVariable = Str::camel($this->entityName) . 'Repository';

        return <<<PHP
<?php

namespace App\Domain\\{$this->domainName}\Services\V1;

use App\Domain\\{$this->domainName}\DTO\V1\\{$this->entityName}DTO;
use App\Models\\{$this->entityName}\\{$this->entityName}Repository;
use Illuminate\Database\Eloquent\Collection;

class {$this->entityName}Service
{
    public function __construct(
        protected {$this->entityName}Repository \${$repositoryVariable}
    ) {}

    public function getAll(): Collection
    {
        return \$this->{$repositoryVariable}->all();
    }

    public function getById(int \$id)
    {
        return \$this->{$repositoryVariable}->find(\$id);
    }

    public function create({$this->entityName}DTO \$dto)
    {
        return \$this->{$repositoryVariable}->create(\$dto->toArray());
    }

    public function update(int \$id, {$this->entityName}DTO \$dto)
    {
        \$model = \$this->{$repositoryVariable}->find(\$id);
        return \$this->{$repositoryVariable}->update(\$model, \$dto->toArray());
    }

    public function delete(int \$id): bool
    {
        \$model = \$this->{$repositoryVariable}->find(\$id);
        return (bool) \$this->{$repositoryVariable}->delete(\$model);
    }
}

PHP;
    }

    protected function getDTOStub(): string
    {
        return <<<PHP
<?php

namespace App\Domain\\{$this->domainName}\DTO\V1;

class {$this->entityName}DTO
{
    public function __construct(
        // Add your DTO properties here
    ) {}

    public static function fromRequest(array \$data): self
    {
        return new self(
            // Map array data to constructor parameters
        );
    }

    public function toArray(): array
    {
        return [
            // Convert DTO to array
        ];
    }
}

PHP;
    }

    protected function displayCreatedStructure(): void
    {
        $domainPathSegments = str_replace('\\', '/', $this->domainName);

        $this->newLine();
        $this->info("Domain structure created at: app/Domain/{$domainPathSegments}/");
        $this->newLine();
        $this->line("📁 {$domainPathSegments}/");
        $this->line("├── Http/");
        $this->line("│   ├── Controllers/");
        $this->line("│   │   └── V1/");
        if (!$this->option('no-controller')) {
            $this->line("│   │       └── {$this->entityName}Controller.php");
        }
        $this->line("│   ├── Requests/");
        $this->line("│   │   └── V1/");
        if (!$this->option('no-request')) {
            $this->line("│   │       ├── Store{$this->entityName}Request.php");
            $this->line("│   │       └── Update{$this->entityName}Request.php");
        }
        $this->line("│   └── Resources/");
        $this->line("│       └── V1/");
        if (!$this->option('no-resource')) {
            $this->line("│           └── {$this->entityName}Resource.php");
        }
        $this->line("├── Services/");
        $this->line("│   └── V1/");
        if (!$this->option('no-service')) {
            $this->line("│       └── {$this->entityName}Service.php");
        }
        $this->line("└── DTO/");
        $this->line("    └── V1/");
        if (!$this->option('no-dto')) {
            $this->line("        └── {$this->entityName}DTO.php");
        }
        $this->newLine();
        $this->info("💡 Next steps:");
        $this->line("1. Create the Eloquent Model in app/Models/{$this->entityName}/");
        $this->line("2. Register the model repository binding in RepositeryProvider.php");
        $this->line("3. Add routes in your routes file");
        $this->line("4. Add validation rules to request classes");
        $this->line("5. Update resource fields in {$this->entityName}Resource");
    }
}
