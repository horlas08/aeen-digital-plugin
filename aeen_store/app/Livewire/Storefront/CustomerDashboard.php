<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Order;
use Livewire\WithPagination;

class CustomerDashboard extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['ordersItems.product', 'orderMetas'])
            ->latest()
            ->paginate(10);

        return view('livewire.storefront.customer-dashboard', [
            'orders' => $orders
        ])->layout('components.layouts.app', ['title' => 'My Dashboard - Aeen Store']);
    }

    public function mockPayment($orderId)
    {
        $order = Order::where('id', $orderId)->where('user_id', auth()->id())->firstOrFail();
        
        if (!$order->is_payed) {
            $order->update([
                'is_payed' => true,
                'status' => 'paid'
            ]);
            
            // This will trigger the observer and dispatch FulfillDigitalOrder
            
            \Filament\Notifications\Notification::make()
                ->title('Payment Successful')
                ->body('Your order has been paid and fulfillment is in progress.')
                ->success()
                ->send();
        }
    }
}
