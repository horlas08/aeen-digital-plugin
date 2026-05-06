<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use TomatoPHP\FilamentEcommerce\Models\Order;
use TomatoPHP\FilamentInvoices\Models\Invoice;
use TomatoPHP\FilamentEcommerce\Models\Company;
use TomatoPHP\FilamentInvoices\Facades\FilamentInvoices;

$user = \App\Models\User::first();
if ($user) {
    auth()->login($user);
}

foreach(Order::all() as $order) {
    $exists = Invoice::where('order_id', $order->id)->exists();
    if(!$exists) {
        $company = Company::first();
        $customer = $order->account ?? $order->user;
        if(!$company || !$customer) continue;
        
        $invoice = FilamentInvoices::create()
            ->from($company)
            ->for($customer)
            ->status('paid')
            ->type('sale')
            ->save();
            
        if($invoice) {
            $invoice->meta('order_id', $order->id);
            foreach($order->ordersItems as $item) {
                $invoice->invoicesItems()->create([
                    'item' => $item->product?->name ?? 'Product',
                    'description' => $item->product?->name ?? 'Product',
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'discount' => 0,
                    'vat' => 0,
                    'total' => $item->total
                ]);
            }
            $invoice->total = $order->total;
            $invoice->save();
            echo "Created invoice for Order #{$order->id}\n";
        }
    }
}
