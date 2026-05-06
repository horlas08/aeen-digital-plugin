<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use TomatoPHP\FilamentPayments\Services\FilamentPaymentsServices;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentRequest;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentCustomer;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentShippingInfo;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentBillingInfo;
use TomatoPHP\FilamentEcommerce\Models\Order;
use Illuminate\Support\Str;

try {
    // Mock an order
    $order = new Order();
    $order->uuid = (string) Str::uuid();
    $order->user_id = 1;
    $order->name = "Test User";
    $order->phone = "123456789";
    $order->total = 100;
    $order->status = 'pending';
    $order->source = 'web';
    $order->payment_method = 'online'; 
    $order->is_payed = false;
    
    echo "Saving order...\n";
    if(!$order->save()){
        echo "Order save failed!\n";
    }
    echo "Order created with ID: {$order->id}\n";

    $paymentRequest = PaymentRequest::make(Order::class)
        ->model_id($order->id)
        ->amount($order->total)
        ->currency('USD')
        ->details('Payment for Order #' . $order->id)
        ->success_url("http://localhost/success")
        ->cancel_url("http://localhost/cancel")
        ->customer(
            PaymentCustomer::make($order->name)
                ->email("test@example.com")
                ->mobile($order->phone)
        )
        ->shipping_info(new PaymentShippingInfo())
        ->billing_info(new PaymentBillingInfo());

    $paymentServices = new FilamentPaymentsServices();
    $paymentUrl = $paymentServices->pay($paymentRequest);

    echo "Payment URL generated: " . (is_array($paymentUrl) ? json_encode($paymentUrl) : $paymentUrl) . "\n";

} catch (\Throwable $e) {
    echo "CAUGHT ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . " LINE: " . $e->getLine() . "\n";
}
