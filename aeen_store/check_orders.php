<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$order = \TomatoPHP\FilamentEcommerce\Models\Order::first();
if ($order) {
    echo "Order found:\n";
    echo "user_id: {$order->user_id}\n";
    echo "account_id: {$order->account_id}\n";
} else {
    echo "No orders found.\n";
}
