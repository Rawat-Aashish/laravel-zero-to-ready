<?php

namespace Kakarot\LaravelInitialSetup;

use Illuminate\Support\ServiceProvider;
use Kakarot\LaravelInitialSetup\Console\SetupCommand;

class LaravelSetupServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Publish the necessary files. The classes become the app's own code.
        $this->publishes([
            __DIR__ . '/config/laravel-setup.php' => config_path('laravel-setup.php'),
            __DIR__ . '/resources/lang/en/messages.php' => lang_path('en/messages.php'),
            __DIR__ . '/resources/lang/sv/messages.php' => lang_path('sv/messages.php'),
            __DIR__ . '/stubs/ExceptionHandler.php.stub' => app_path('Support/ExceptionHandler.php'),
            __DIR__ . '/stubs/RouteHandler.php.stub' => app_path('Support/RouteHandler.php'),
            __DIR__ . '/stubs/ApiResponser.php.stub' => app_path('Traits/ApiResponser.php'),
            __DIR__ . '/stubs/HandleLocalization.php.stub' => app_path('Http/Middleware/HandleLocalization.php'),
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
