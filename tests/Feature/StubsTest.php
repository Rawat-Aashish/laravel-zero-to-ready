<?php

namespace Kakarot\LaravelInitialSetup\Tests\Feature;

use App\Http\Middleware\HandleLocalization;
use App\Support\ExceptionHandler;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase;

/**
 * The classes project:setup copies into the app.
 */
class StubsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        foreach (['ApiResponser', 'ExceptionHandler', 'RouteHandler', 'HandleLocalization'] as $stub) {
            require_once __DIR__."/../../src/stubs/{$stub}.php.stub";
        }
    }

    public function test_the_localization_middleware_switches_to_supported_locales_only(): void
    {
        Route::get('locale', fn () => app()->getLocale())->middleware(HandleLocalization::class);

        // The test app keeps its locale between requests, unlike a real app.
        $localeFor = function (string $header) {
            app()->setLocale('en');

            return $this->get('locale', ['X-App-Locale' => $header]);
        };

        $localeFor('sv')->assertContent('sv');
        $localeFor('fr')->assertContent('en');

        config(['laravel-setup.supported_locales' => ['en', 'fr']]);
        $localeFor('fr')->assertContent('fr');

        config(['laravel-setup.enable_localization_middleware' => false]);
        $localeFor('fr')->assertContent('en');
    }

    public function test_the_exception_handler_returns_json_for_api_routes_only(): void
    {
        $this->registerExceptionHandler();
        Route::get('api/v1/users/{id}', fn () => abort(404, 'No user found.'));

        $this->get('api/v1/users/1')
            ->assertStatus(404)
            ->assertExactJson(['status' => 'error', 'message' => 'No user found.']);

        // A web page whose URL merely contains "api" keeps Laravel's own response.
        $this->get('capital-report')
            ->assertStatus(404)
            ->assertDontSee('"status":"error"', false);
    }

    public function test_the_exception_handler_can_be_turned_off(): void
    {
        config(['laravel-setup.enable_exception_handling' => false]);
        $this->registerExceptionHandler();

        $this->get('api/v1/missing')
            ->assertStatus(404)
            ->assertDontSee('"status":"error"', false);
    }

    private function registerExceptionHandler(): void
    {
        ExceptionHandler::handleApiException(new Exceptions($this->app->make(ExceptionHandlerContract::class)));
    }
}
