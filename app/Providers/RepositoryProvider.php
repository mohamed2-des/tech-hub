<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class RepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $basePath = app_path('Models');

        $directories = File::directories($basePath);

        foreach ($directories as $directory) {


            $module = class_basename($directory);

            $repositoryInterface = "App\\Models\\{$module}\\{$module}Repository";
            $eloquentClass       = "App\\Models\\{$module}\\Eloquent\\Eloquent{$module}Repository";
            $modelClass          = "App\\Models\\{$module}\\{$module}";


                $this->app->bind($repositoryInterface, function () use ($eloquentClass, $modelClass) {
                    return new $eloquentClass(new $modelClass);
                });

        }
    }
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
