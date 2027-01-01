<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    | The locales a request can switch to with the X-App-Locale header. The
    | default locale is still APP_LOCALE.
    */
    'supported_locales' => ['en', 'sv'],

    /*
    |--------------------------------------------------------------------------
    | Enable Exception Handling
    |--------------------------------------------------------------------------
    | If set to true, exceptions on api/* routes are returned as JSON by
    | App\Support\ExceptionHandler.
    */
    'enable_exception_handling' => true,

    /*
    |--------------------------------------------------------------------------
    | API Versioning
    |--------------------------------------------------------------------------
    | If set to true, App\Support\RouteHandler loads routes/api/v1.php and
    | routes/api/v2.php under the api/v1 and api/v2 prefixes.
    */
    'enable_api_versioning' => true,

    /*
    |--------------------------------------------------------------------------
    | Middleware Configuration
    |--------------------------------------------------------------------------
    | If set to true, App\Http\Middleware\HandleLocalization switches the
    | locale from the X-App-Locale header.
    */
    'enable_localization_middleware' => true,
];
