<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Product;
use TomatoPHP\FilamentEcommerce\Models\Cart as CartModel;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Session;

class ProductDetail extends Component
{
    public $slug;
    public $product;
    public $qty = 1;
    public $recipient = ''; // For email/phone input based on domain
    public $inWishlist = false;

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)
            ->where('is_activated', true)
            ->firstOrFail();
            
        // Setup initial recipient field if user is logged in
        if (auth()->check()) {
            $domain = $this->product->meta['domain'] ?? 'giftcards';
            if ($domain === 'airtime' || $domain === 'utility') {
                $this->recipient = auth()->user()->phone ?? '';
            } else {
                $this->recipient = auth()->user()->email ?? '';
            }
            
            $this->checkWishlist();
        }
    }

    public function checkWishlist()
    {
        $this->inWishlist = Wishlist::where('account_id', auth()->id())
            ->where('product_id', $this->product->id)
            ->exists();
    }

    public function toggleWishlist()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($this->inWishlist) {
            Wishlist::where('account_id', auth()->id())
                ->where('product_id', $this->product->id)
                ->delete();
            $this->inWishlist = false;
        } else {
            Wishlist::create([
                'account_id' => auth()->id(),
                'product_id' => $this->product->id,
            ]);
            $this->inWishlist = true;
        }

        \Filament\Notifications\Notification::make()
            ->title($this->inWishlist ? 'Added to Wishlist' : 'Removed from Wishlist')
            ->success()
            ->send();
    }

    public function incrementQty()
    {
        $this->qty++;
    }

    public function decrementQty()
    {
        if ($this->qty > 1) {
            $this->qty--;
        }
    }

    public function addToCart()
    {
        $this->validate([
            'qty' => 'required|integer|min:1',
            'recipient' => 'required|string|max:255',
        ]);

        $price = $this->product->price - $this->product->discount;
        $sessionId = Session::getId();
        $userId = auth()->id();

        // Check if item with same product and recipient already exists in cart
        $cartItem = CartModel::where('product_id', $this->product->id)
            ->where('is_active', true)
            ->where(function($q) use ($userId, $sessionId) {
                if ($userId) {
                    $q->where('account_id', $userId)->orWhere('session_id', $sessionId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })
            ->where('options->recipient', $this->recipient)
            ->first();

        if ($cartItem) {
            $cartItem->qty += $this->qty;
            $cartItem->total = $cartItem->qty * $cartItem->price;
            $cartItem->save();
        } else {
            CartModel::create([
                'account_id' => $userId,
                'product_id' => $this->product->id,
                'session_id' => $sessionId,
                'item' => $this->product->name,
                'price' => $price,
                'qty' => $this->qty,
                'total' => $price * $this->qty,
                'options' => [
                    'recipient' => $this->recipient,
                    'image' => $this->product->getFirstMediaUrl('feature_image') ?: null,
                ],
                'is_active' => true,
            ]);
        }
        
        $this->dispatch('cart-updated');

        \Filament\Notifications\Notification::make()
            ->title('Added to Cart')
            ->success()
            ->send();
            
            
        // Removed redirect to make it reactive
    }

    public $reviewRating = 5;
    public $reviewComment = '';

    public function submitReview()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewComment' => 'nullable|string|max:1000',
        ]);

        \App\Models\Review::create([
            'user_id' => auth()->id(),
            'product_id' => $this->product->id,
            'rating' => $this->reviewRating,
            'comment' => $this->reviewComment,
            'is_approved' => true, // Auto-approve for now or set to false for moderation
        ]);

        $this->reviewRating = 5;
        $this->reviewComment = '';

        \Filament\Notifications\Notification::make()
            ->title('Review Submitted')
            ->body('Thank you for your feedback!')
            ->success()
            ->send();
    }

    public function render()
    {
        $reviews = \App\Models\Review::where('product_id', $this->product->id)
            ->where('is_approved', true)
            ->with('user')
            ->latest()
            ->get();

        $averageRating = $reviews->avg('rating') ?: 0;

        return view('livewire.storefront.product-detail', [
            'reviews' => $reviews,
            'averageRating' => $averageRating,
        ])->layout('components.layouts.app', ['title' => $this->product->name . ' - Aeen Store']);
    }
}
