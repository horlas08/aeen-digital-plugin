<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use TomatoPHP\FilamentCms\Models\Category;

foreach(Category::all() as $c) { 
    echo $c->id . ' - ' . $c->slug . ' - ' . json_encode($c->getTranslations('name')) . "\n"; 
}
