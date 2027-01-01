<?php

namespace Kakarot\LaravelInitialSetup\Traits;

use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Kakarot\LaravelInitialSetup\Traits\ApiResponser;

/**
 * @deprecated Since 3.0, `php artisan project:setup` copies
 *             App\Support\ExceptionHandler into the app. Run it again to switch
 *             bootstrap/app.php to that copy. This will be removed in 4.0.
 */
trait ExceptionHandler
{
    static function handleApiException(Exceptions $exceptions)
    {

        if (request()->is('*api*')) {
            $exceptions->render(function (QueryException $e) {
                return ApiResponser::errorResponse($e->getMessage());
            });
            $exceptions->render(function (ValidationException $e) {
                return ApiResponser::errorResponse($e->getMessage());
            });
            $exceptions->render(function (ModelNotFoundException $e) {
                return ApiResponser::errorResponse($e->getMessage(), 404);
            });
            $exceptions->render(function (AuthenticationException $e) {
                return ApiResponser::errorResponse($e->getMessage(), 401);
            });
            $exceptions->render(function (MethodNotAllowedHttpException $e) {
                return ApiResponser::errorResponse($e->getMessage(), 405);
            });
            $exceptions->render(function (NotFoundHttpException $e) {
                return ApiResponser::errorResponse($e->getMessage(), 404);
            });
            $exceptions->render(function (HttpException $e) {
                return ApiResponser::errorResponse($e->getMessage());
            });
        }
    }
}
