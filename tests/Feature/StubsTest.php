<?php

namespace Kakarot\LaravelInitialSetup\Tests\Feature;

use App\Http\Middleware\HandleLocalization;
use App\Support\ExceptionHandler;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Support\Facades\DB;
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

    public function test_http_errors_keep_their_status_code_and_headers(): void
    {
        $this->registerExceptionHandler();
        Route::get('api/v1/admin', fn () => abort(403, 'Not allowed.'));
        Route::get('api/v1/busy', fn () => abort(429, '', ['Retry-After' => '60']));

        $this->get('api/v1/admin')
            ->assertStatus(403)
            ->assertExactJson(['status' => 'error', 'message' => 'Not allowed.']);

        // An empty message falls back to the status text.
        $this->get('api/v1/busy')
            ->assertStatus(429)
            ->assertHeader('Retry-After', '60')
            ->assertExactJson(['status' => 'error', 'message' => 'Too Many Requests']);
    }

    public function test_validation_errors_return_422_with_the_errors_of_each_field(): void
    {
        $this->registerExceptionHandler();
        Route::get('api/v1/users', fn () => validator(['email' => 'x'], ['email' => 'email', 'name' => 'required'])->validate());

        $this->get('api/v1/users')
            ->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonValidationErrors(['email', 'name']);
    }

    public function test_database_errors_are_hidden_unless_debugging(): void
    {
        $this->registerExceptionHandler();
        Route::get('api/v1/report', fn () => DB::select('select * from missing_table where secret = ?', ['abc']));

        config(['app.debug' => false]);
        $this->get('api/v1/report')
            ->assertStatus(500)
            ->assertExactJson(['status' => 'error', 'message' => 'Server Error']);

        config(['app.debug' => true]);
        $this->get('api/v1/report')
            ->assertStatus(500)
            ->assertSee('missing_table');
    }

    public function test_a_missing_model_returns_404(): void
    {
        $this->registerExceptionHandler();
        Route::get('api/v1/users/{id}', fn () => throw (new ModelNotFoundException)->setModel('App\Models\User', [1]));

        $this->get('api/v1/users/1')
            ->assertStatus(404)
            ->assertJsonPath('status', 'error');
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    private function registerExceptionHandler(): void
    {
        ExceptionHandler::handleApiException(new Exceptions($this->app->make(ExceptionHandlerContract::class)));
    }
}
