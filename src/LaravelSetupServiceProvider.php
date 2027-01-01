<?php

namespace Kakarot\LaravelInitialSetup;

use Illuminate\Support\ServiceProvider;
use Kakarot\LaravelInitialSetup\Console\SetupCommand;

class LaravelSetupServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Publish the necessary files
        $this->publishes([
            __DIR__ . '/config/laravel-setup.php' => config_path('laravel-setup.php'),
            __DIR__ . '/resources/lang/en/messages.php' => resource_path('lang/en/messages.php'),
            __DIR__ . '/resources/lang/sv/messages.php' => resource_path('lang/sv/messages.php'),
            __DIR__ . '/Traits/ExceptionHandler.php' => app_path('Traits/ExceptionHandler.php'),
            __DIR__ . '/Traits/ApiResponser.php' => app_path('Traits/ApiResponser.php'),
            __DIR__ . '/Traits/RouteHandler.php' => app_path('Traits/RouteHandler.php'),
            __DIR__ . '/Middleware/HandleLocalization.php' => app_path('Http/Middleware/HandleLocalization.php'),
            __DIR__ . '/routes/api/v1.php' => base_path('routes/api/v1.php'),
            __DIR__ . '/routes/api/v2.php' => base_path('routes/api/v2.php'),
        ], 'laravel-setup');

        if ($this->app->runningInConsole()) {
            $this->commands([
                SetupCommand::class // Registering the command
            ]);
        }
    }
}
