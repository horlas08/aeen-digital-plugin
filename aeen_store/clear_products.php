<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\TomatoPHP\FilamentEcommerce\Models\Product::query()->delete();
echo "All products deleted.\n";
