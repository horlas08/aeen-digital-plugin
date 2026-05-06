<?php

namespace App\Livewire\Storefront;

use Livewire\Component;

use TomatoPHP\FilamentEcommerce\Models\Product;
use Illuminate\Support\Facades\Session;

class ComparisonDrawer extends Component
{
    public $productIds = [];
    public $products = [];
    public $isVisible = false;

    protected $listeners = ['add-to-compare' => 'addToCompare'];

    public function mount()
    {
        $this->productIds = Session::get('comparison_list', []);
        $this->loadProducts();
    }

    public function addToCompare($productId)
    {
        if (count($this->productIds) >= 4) {
            \Filament\Notifications\Notification::make()
                ->title('Comparison limit reached')
                ->body('You can only compare up to 4 products at a time.')
                ->warning()
                ->send();
            return;
        }

        if (!in_array($productId, $this->productIds)) {
            $this->productIds[] = $productId;
            Session::put('comparison_list', $this->productIds);
            $this->loadProducts();
            $this->isVisible = true;
            
            \Filament\Notifications\Notification::make()
                ->title('Added to comparison')
                ->success()
                ->send();
        }
    }

    public function removeItem($productId)
    {
        $this->productIds = array_filter($this->productIds, fn($id) => $id != $productId);
        Session::put('comparison_list', $this->productIds);
        $this->loadProducts();
    }

    public function clearAll()
    {
        $this->productIds = [];
        Session::forget('comparison_list');
        $this->products = [];
        $this->isVisible = false;
    }

    public function loadProducts()
    {
        $this->products = Product::whereIn('id', $this->productIds)->get();
    }

    public function toggleVisibility()
    {
        $this->isVisible = !$this->isVisible;
    }

    public function render()
    {
        return view('livewire.storefront.comparison-drawer');
    }
}
