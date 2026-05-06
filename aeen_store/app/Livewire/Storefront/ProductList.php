<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Product;
use TomatoPHP\FilamentCms\Models\Category;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryId = null;

    protected $queryString = ['search', 'categoryId'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryId()
    {
        $this->resetPage();
    }

    public function setCategory($id = null)
    {
        $this->categoryId = $id;
        $this->resetPage();
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;

        // Digital products require a recipient (email/phone)
        // If logged in, use account info as default
        $recipient = '';
        if (auth()->check()) {
            $domain = $product->meta['domain'] ?? 'giftcards';
            if ($domain === 'airtime' || $domain === 'utility') {
                $recipient = auth()->user()->phone ?? '';
            } else {
                $recipient = auth()->user()->email ?? '';
            }
        }

        // If no recipient (e.g. guest or missing info), redirect to detail page
        if (!$recipient) {
            return redirect()->route('store.product', $product->slug);
        }

        $price = $product->price - $product->discount;
        $sessionId = session()->getId();
        $userId = auth()->id();

        // Check if item already in cart
        $cartItem = \TomatoPHP\FilamentEcommerce\Models\Cart::where('product_id', $product->id)
            ->where('is_active', true)
            ->where(function($q) use ($userId, $sessionId) {
                if ($userId) {
                    $q->where('account_id', $userId)->orWhere('session_id', $sessionId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })
            ->where('options->recipient', $recipient)
            ->first();

        if ($cartItem) {
            $cartItem->qty += 1;
            $cartItem->total = $cartItem->qty * $cartItem->price;
            $cartItem->save();
        } else {
            \TomatoPHP\FilamentEcommerce\Models\Cart::create([
                'account_id' => $userId,
                'product_id' => $product->id,
                'session_id' => $sessionId,
                'item' => $product->name,
                'price' => $price,
                'qty' => 1,
                'total' => $price,
                'options' => [
                    'recipient' => $recipient,
                    'image' => $product->getFirstMediaUrl('feature_image') ?: null,
                ],
                'is_active' => true,
            ]);
        }

        $this->dispatch('cart-updated');

        \Filament\Notifications\Notification::make()
            ->title('Added to Cart')
            ->success()
            ->send();
    }

    public function toggleWishlist($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $wishlist = \App\Models\Wishlist::where('account_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $title = 'Removed from Wishlist';
        } else {
            \App\Models\Wishlist::create([
                'account_id' => auth()->id(),
                'product_id' => $productId,
            ]);
            $title = 'Added to Wishlist';
        }

        \Filament\Notifications\Notification::make()
            ->title($title)
            ->success()
            ->send();
    }

    public function render()
    {
        $categories = Category::where('for', 'product')
            ->where('type', 'category')
            ->has('products')
            ->get();

        $query = Product::where('type', 'digital')->where('is_activated', true);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
            
            // Track search history
            if (strlen($this->search) > 2) {
                \App\Models\SearchHistory::create([
                    'user_id' => auth()->id(),
                    'query' => $this->search,
                ]);
            }
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        $products = $query->latest()->paginate(12);

        return view('livewire.storefront.product-list', [
            'products' => $products,
            'categories' => $categories,
        ])->layout('components.layouts.app', ['title' => 'Digital Catalog - Aeen Store']);
    }
}
