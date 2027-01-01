<?php

namespace Kakarot\LaravelInitialSetup\Traits;

use Illuminate\Support\Facades\Route;

/**
 * @deprecated Since 3.0, `php artisan project:setup` copies
 *             App\Support\RouteHandler into the app. Run it again to switch
 *             bootstrap/app.php to that copy. This will be removed in 4.0.
 */
trait RouteHandler
{
    /**
     * configure API versioning in routes
     *
     * @return \Closure
     */
    static function configureApiVersioning()
    {
        return function () {

            //for v1
            Route::prefix('api/v1')
                ->middleware('api')
                ->namespace("App\Http\Controllers\Api")
                ->group(base_path('routes/api/v1.php'));


            //for v2
            Route::prefix('api/v2')
                ->middleware('api')
                ->namespace("App\Http\Controllers\Api")
                ->group(base_path('routes/api/v2.php'));
        };
    }
}
