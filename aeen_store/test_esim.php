<?php

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$driver = app('digital-service')->driver('esimaccess');
$domain = $driver->esim();

// Try getPackages with no filter
$packages = $domain->getPackages([]);

echo "Total packages from EsimAccess: " . count($packages) . PHP_EOL;

if (count($packages) > 0) {
    echo "First package: " . PHP_EOL;
    print_r($packages[0]);
} else {
    // Try with locationCode
    $packages2 = $domain->getPackages(['locationCode' => 'GL']);
    echo "With locationCode=GL: " . count($packages2) . PHP_EOL;
    if (count($packages2) > 0) print_r($packages2[0]);
}
