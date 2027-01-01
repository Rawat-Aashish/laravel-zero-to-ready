<?php

namespace Kakarot\LaravelInitialSetup\Console;

/**
 * Adds the package's setup to the contents of a bootstrap/app.php file.
 *
 * Each step is skipped if its code is already there, so patching twice changes
 * nothing. Steps that can't find their place in the file are listed in $missing.
 */
class AppFilePatcher
{
    /**
     * The steps that couldn't be applied, with the code to add by hand.
     *
     * @var array<string, string>
     */
    public array $missing = [];

    /**
     * The package's own classes, which versions before 3.0 wired into
     * bootstrap/app.php, and the app's copies that replace them.
     */
    private const OLD_IMPORTS = [
        'use Kakarot\LaravelInitialSetup\Middleware\HandleLocalization;' => 'use App\Http\Middleware\HandleLocalization;',
        'use Kakarot\LaravelInitialSetup\Traits\ExceptionHandler;' => 'use App\Support\ExceptionHandler;',
        'use Kakarot\LaravelInitialSetup\Traits\RouteHandler;' => 'use App\Support\RouteHandler;',
    ];

    public function patch(string $content): string
    {
        $this->missing = [];

        $content = strtr($content, self::OLD_IMPORTS);

        $content = $this->addImports($content, [
            'use App\Http\Middleware\HandleLocalization;',
            'use App\Support\ExceptionHandler;',
            'use App\Support\RouteHandler;',
            'use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;',
        ]);

        $content = $this->insertAfter(
            $content,
            'withRouting()',
            '/->withRouting\(/',
            "\n        then: RouteHandler::configureApiVersioning(),",
            'RouteHandler::configureApiVersioning()',
        );

        // Laravel 11 writes `function (Middleware $middleware) {`, Laravel 12 and 13
        // add a `: void` return type.
        $content = $this->insertAfter(
            $content,
            'withMiddleware()',
            '/->withMiddleware\(function \(Middleware \$middleware\)(\s*:\s*void)?\s*\{/',
            "\n        \$middleware->append(HandleLocalization::class);",
            'HandleLocalization::class',
        );

        return $this->insertAfter(
            $content,
            'withExceptions()',
            '/->withExceptions\(function \(Exceptions \$exceptions\)(\s*:\s*void)?\s*\{/',
            "\n        \$exceptions->dontReport([\n            MethodNotAllowedHttpException::class,\n        ]);\n        ExceptionHandler::handleApiException(\$exceptions);",
            'ExceptionHandler::handleApiException(',
        );
    }

    /**
     * @param  list<string>  $imports
     */
    private function addImports(string $content, array $imports): string
    {
        $imports = array_filter($imports, fn (string $import) => ! str_contains($content, $import));

        if ($imports === []) {
            return $content;
        }

        return preg_replace('/^<\?php\s*/', "<?php\n\n".implode("\n", $imports)."\n", $content, 1);
    }

    private function insertAfter(string $content, string $step, string $pattern, string $code, string $marker): string
    {
        if (str_contains($content, $marker)) {
            return $content;
        }

        $patched = preg_replace_callback($pattern, fn (array $match) => $match[0].$code, $content, 1, $count);

        if ($count === 0) {
            $this->missing[$step] = trim($code);

            return $content;
        }

        return $patched;
    }
}
