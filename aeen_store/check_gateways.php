<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$gateways = \TomatoPHP\FilamentPayments\Models\PaymentGateway::where('status', 1)->get();
echo "Active Gateways:\n";
foreach ($gateways as $gateway) {
    echo "- {$gateway->name} (Alias: {$gateway->alias})\n";
}
