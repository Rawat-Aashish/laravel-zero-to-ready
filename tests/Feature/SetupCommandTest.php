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
}
