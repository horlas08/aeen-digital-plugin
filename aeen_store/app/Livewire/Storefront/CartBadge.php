<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use Livewire\Attributes\On;

class CartBadge extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    #[On('cart-updated')]
    public function updateCount()
    {
        $sessionId = session()->getId();
        $userId = auth()->id();

        $this->count = \TomatoPHP\FilamentEcommerce\Models\Cart::where('is_active', true)
            ->where(function($q) use ($userId, $sessionId) {
                if ($userId) {
                    $q->where('account_id', $userId)->orWhere('session_id', $sessionId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })
            ->sum('qty');
    }

    public function render()
    {
        return view('livewire.storefront.cart-badge');
    }
}
