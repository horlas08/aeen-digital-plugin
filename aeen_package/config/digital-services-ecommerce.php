<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Domain → Category Mapping
    |--------------------------------------------------------------------------
    |
    | Maps each digital service domain to a human-readable store category name.
    | These names are used when seeding/syncing the product catalog.
    |
    */

    'category_map' => [
        'airtime'   => 'Airtime & Top-Up',
        'giftcards' => 'Gift Cards',
        'esim'      => 'eSIM Plans',
        'utility'   => 'Utility Bills',
    ],

    /*
    |--------------------------------------------------------------------------
    | Fulfillment Configuration
    |--------------------------------------------------------------------------
    |
    | Controls how orders are fulfilled when a payment is confirmed.
    |
    */

    'fulfillment' => [
        // Maximum number of provider fallback attempts per order item
        'max_attempts' => 3,

        // Automatically retry failed fulfillments (uses Laravel queue retries)
        'auto_retry' => true,

        // Delay (seconds) between retry attempts
        'retry_delay' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Catalog Sync Settings
    |--------------------------------------------------------------------------
    |
    | Controls behaviour of `php artisan store:sync-catalog`.
    |
    */

    'catalog_sync' => [
        // Drivers to include in catalog sync (null = all registered drivers)
        'drivers' => null,

        // Whether to mark products from unavailable drivers as inactive
        'deactivate_on_driver_failure' => false,

        // Cache catalog fetch results for N minutes (0 = no cache)
        'cache_ttl' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | Store Settings
    |--------------------------------------------------------------------------
    */

    'store' => [
        'name'            => env('STORE_NAME', 'Aeen Digital Store'),
        'currency'        => env('STORE_CURRENCY', 'USD'),
        'require_login'   => true,
        'support_email'   => env('STORE_SUPPORT_EMAIL', 'support@example.com'),
    ],

];
