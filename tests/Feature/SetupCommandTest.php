<?php

namespace Kakarot\LaravelInitialSetup\Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Kakarot\LaravelInitialSetup\LaravelSetupServiceProvider;
use Orchestra\Testbench\TestCase;

class SetupCommandTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [LaravelSetupServiceProvider::class];
    }

    public function test_the_setup_command_is_registered(): void
    {
        // Loading every command fails if the command class can't be autoloaded,
        // as happened on case-sensitive file systems when it lived in src/console.
        $this->assertArrayHasKey('project:setup', Artisan::all());
    }

    public function test_the_setup_command_only_overwrites_files_when_asked(): void
    {
        $this->assertTrue(Artisan::all()['project:setup']->getDefinition()->hasOption('force'));
    }

    public function test_the_classes_older_setups_point_at_still_exist(): void
    {
        // Apps set up before 3.0 load these from bootstrap/app.php until they run
        // project:setup again, so removing them would break artisan in those apps.
        $this->assertTrue(trait_exists(\Kakarot\LaravelInitialSetup\Traits\RouteHandler::class));
        $this->assertTrue(trait_exists(\Kakarot\LaravelInitialSetup\Traits\ExceptionHandler::class));
        $this->assertTrue(trait_exists(\Kakarot\LaravelInitialSetup\Traits\ApiResponser::class));
        $this->assertTrue(class_exists(\Kakarot\LaravelInitialSetup\Middleware\HandleLocalization::class));
    }
}
