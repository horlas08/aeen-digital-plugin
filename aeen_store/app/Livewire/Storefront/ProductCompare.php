<?php

namespace App\Livewire\Storefront;

use Livewire\Component;

use TomatoPHP\FilamentEcommerce\Models\Product;
use Illuminate\Support\Facades\Session;

class ProductCompare extends Component
{
    public $products = [];

    public function mount()
    {
        $productIds = Session::get('comparison_list', []);
        
        if (empty($productIds)) {
            return redirect()->route('store.index');
        }

        $this->products = Product::whereIn('id', $productIds)
            ->with('productMetas', 'category')
            ->get();
    }

    public function removeItem($productId)
    {
        $productIds = Session::get('comparison_list', []);
        $productIds = array_filter($productIds, fn($id) => $id != $productId);
        Session::put('comparison_list', $productIds);
        
        $this->products = $this->products->filter(fn($p) => $p->id != $productId);
        
        if ($this->products->isEmpty()) {
            return redirect()->route('store.index');
        }
    }

    public function render()
    {
        return view('livewire.storefront.product-compare')
            ->layout('components.layouts.app', ['title' => 'Compare Products - Aeen Store']);
    }
}
