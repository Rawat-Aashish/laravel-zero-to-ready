<?php

namespace Kakarot\LaravelInitialSetup\Tests\Unit;

use Kakarot\LaravelInitialSetup\Console\AppFilePatcher;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AppFilePatcherTest extends TestCase
{
    /**
     * The bootstrap/app.php files of fresh Laravel 11, 12 and 13 applications.
     *
     * @return array<string, array{string}>
     */
    public static function freshAppFiles(): array
    {
        return [
            'Laravel 11' => [file_get_contents(__DIR__.'/../fixtures/bootstrap-app/laravel-11.stub')],
            'Laravel 12' => [file_get_contents(__DIR__.'/../fixtures/bootstrap-app/laravel-12.stub')],
            'Laravel 13' => [file_get_contents(__DIR__.'/../fixtures/bootstrap-app/laravel-13.stub')],
        ];
    }

    #[DataProvider('freshAppFiles')]
    public function test_it_adds_every_step_to_a_fresh_app_file(string $content): void
    {
        $patcher = new AppFilePatcher;
        $patched = $patcher->patch($content);

        $this->assertSame([], $patcher->missing);
        $this->assertMatchesRegularExpression('/->withRouting\(\n        then: RouteHandler::configureApiVersioning\(\),/', $patched);
        $this->assertMatchesRegularExpression('/\$middleware\) *(: void)? \{\n        \$middleware->append\(HandleLocalization::class\);/', $patched);
        $this->assertMatchesRegularExpression('/\$exceptions\) *(: void)? \{\n        ExceptionHandler::handleApiException\(\$exceptions\);/', $patched);
        $this->assertStringNotContainsString('dontReport', $patched);
        $this->assertStringContainsString('ExceptionHandler::handleApiException($exceptions);', $patched);
        $this->assertStringContainsString('use App\Http\Middleware\HandleLocalization;', $patched);
        $this->assertStringContainsString('use App\Support\ExceptionHandler;', $patched);
        $this->assertStringContainsString('use App\Support\RouteHandler;', $patched);

        // Throws a ParseError if the patched file isn't valid PHP.
        token_get_all($patched, TOKEN_PARSE);
    }

    public function test_it_points_an_app_set_up_by_an_older_version_at_the_apps_classes(): void
    {
        $content = file_get_contents(__DIR__.'/../fixtures/bootstrap-app/laravel-12-set-up-by-v2.stub');

        $patcher = new AppFilePatcher;
        $patched = $patcher->patch($content);

        $this->assertSame([], $patcher->missing);
        $this->assertStringNotContainsString('Kakarot', $patched);
        foreach (['use App\Http\Middleware\HandleLocalization;', 'use App\Support\ExceptionHandler;', 'use App\Support\RouteHandler;'] as $import) {
            $this->assertSame(1, substr_count($patched, $import), $import);
        }
        $this->assertSame(1, substr_count($patched, 'ExceptionHandler::handleApiException($exceptions);'));
        token_get_all($patched, TOKEN_PARSE);
    }

    #[DataProvider('freshAppFiles')]
    public function test_patching_twice_changes_nothing(string $content): void
    {
        $patcher = new AppFilePatcher;
        $once = $patcher->patch($content);

        $this->assertSame($once, $patcher->patch($once));
        $this->assertSame([], $patcher->missing);
    }

    public function test_it_lists_the_steps_it_cannot_find(): void
    {
        $content = <<<'PHP'
            <?php

            return Application::configure(basePath: dirname(__DIR__))
                ->withRouting(web: __DIR__.'/../routes/web.php')
                ->create();
            PHP;

        $patcher = new AppFilePatcher;
        $patcher->patch($content);

        $this->assertSame(['withMiddleware()', 'withExceptions()'], array_keys($patcher->missing));
    }
}
