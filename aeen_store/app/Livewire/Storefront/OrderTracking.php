<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Order;

class OrderTracking extends Component
{
    public $uuid = '';
    public $order = null;
    public $notFound = false;

    public function mount($uuid = null)
    {
        if ($uuid) {
            $this->uuid = $uuid;
            $this->track();
        }
    }

    public function track()
    {
        $this->validate(['uuid' => 'required|string']);
        
        $this->order = Order::where('uuid', $this->uuid)
            ->orWhere('id', $this->uuid)
            ->with(['ordersItems.product'])
            ->first();

        if (!$this->order) {
            $this->notFound = true;
        } else {
            $this->notFound = false;
        }
    }

    public function render()
    {
        return view('livewire.storefront.order-tracking')
            ->layout('components.layouts.app', ['title' => 'Track Your Order - Aeen Store']);
    }
}
