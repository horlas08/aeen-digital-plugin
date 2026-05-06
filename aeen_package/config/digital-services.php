<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Digital Service Provider
    |--------------------------------------------------------------------------
    |
    | This option controls the default provider that will be used when
    | using this library. This driver will be used unless another
    | is explicitly specified.
    |
    */

    'default' => env('DIGITAL_SERVICES_DEFAULT', 'reloadly'),

    /*
    |--------------------------------------------------------------------------
    | Digital Service Providers
    |--------------------------------------------------------------------------
    |
    | Here you may configure the credentials for each digital service provider.
    | Each provider has its own set of required configuration keys.
    |
    */

    'providers' => [

        'reloadly' => [
            'client_id' => env('RELOADLY_CLIENT_ID'),
            'client_secret' => env('RELOADLY_CLIENT_SECRET'),
            'sandbox' => env('RELOADLY_SANDBOX', true),
        ],

        'likecard' => [
            'email' => env('LIKECARD_EMAIL'),
            'password' => env('LIKECARD_PASSWORD'),
            'device_id' => env('LIKECARD_DEVICE_ID'),
            'security_code' => env('LIKECARD_SECURITY_CODE'),
            'api_secret' => env('LIKECARD_API_SECRET'),
            'sandbox' => env('LIKECARD_SANDBOX', true),
        ],

        'esimaccess' => [
            'access_code' => env('ESIMACCESS_ACCESS_CODE'),
            'secret_key' => env('ESIMACCESS_SECRET_KEY'),
            'sandbox' => env('ESIMACCESS_SANDBOX', true),
        ],

        'yougotagift' => [
            'api_key' => env('YOUGOTAGIFT_API_KEY'),
            'api_secret' => env('YOUGOTAGIFT_API_SECRET'),
            'sandbox' => env('YOUGOTAGIFT_SANDBOX', true),
        ],

        'wupex' => [
            'api_key' => env('WUPEX_API_KEY'),
            'merchant_code' => env('WUPEX_MERCHANT_CODE'),
            'sandbox' => env('WUPEX_SANDBOX', true),
        ],

    ],

];
