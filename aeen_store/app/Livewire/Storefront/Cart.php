<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Cart as CartModel;
use TomatoPHP\FilamentEcommerce\Models\Product;
use Illuminate\Support\Facades\Session;

class Cart extends Component
{
    public $cartItems = [];
    public $total = 0;

    protected $listeners = ['cart-updated' => 'loadCart'];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $sessionId = Session::getId();
        $userId = auth()->id();

        $query = CartModel::where('is_active', true);

        if ($userId) {
            $query->where(function($q) use ($userId, $sessionId) {
                $q->where('account_id', $userId)
                  ->orWhere('session_id', $sessionId);
            });
        } else {
            $query->where('session_id', $sessionId);
        }

        $this->cartItems = $query->with('product')->get();
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = $this->cartItems->sum('total');
    }

    public function updateQuantity($itemId, $qty)
    {
        $item = CartModel::find($itemId);
        if ($item && $qty > 0) {
            $item->qty = $qty;
            $item->total = $item->price * $qty;
            $item->save();
            $this->loadCart();
            $this->dispatch('cart-refreshed');
        }
    }

    public function removeItem($itemId)
    {
        $item = CartModel::find($itemId);
        if ($item) {
            $item->delete();
            $this->loadCart();
            $this->dispatch('cart-refreshed');
        }
    }

    public function render()
    {
        return view('livewire.storefront.cart')
            ->layout('components.layouts.app', ['title' => 'Your Cart - Aeen Store']);
    }
}
