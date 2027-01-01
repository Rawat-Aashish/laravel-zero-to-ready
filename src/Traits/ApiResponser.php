<?php

namespace Kakarot\LaravelInitialSetup\Traits;

use Illuminate\Http\JsonResponse;

/**
 * @deprecated Since 3.0, `php artisan project:setup` copies
 *             App\Traits\ApiResponser into the app. Run it again to switch
 *             bootstrap/app.php to that copy. This will be removed in 4.0.
 */
trait ApiResponser
{
    public static function successResponse($data, $message = 'Success', $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public static function errorResponse($message, $code = 400): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], $code);
    }
}
