<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentEcommerce\Models\Order;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class UserDashboard extends Component
{
    use WithPagination;

    public $currentTab = 'overview'; // overview, orders, wallet, wishlist, referrals, settings, order-details
    public $selectedOrder = null;

    // User settings
    public $name;
    public $email;
    public $phone;

    // Wallet topup
    public $topupCode;

    // Review modal
    public $reviewProductId = null;
    public $reviewProductName = '';
    public $reviewRating = 5;
    public $reviewComment = '';
    public $showReviewModal = false;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
    }

    public function setTab($tab)
    {
        $this->currentTab = $tab;
        $this->selectedOrder = null;
        $this->resetPage(); // Reset pagination when switching tabs
    }

    public function viewOrder($orderId)
    {
        $this->selectedOrder = Order::with(['ordersItems.product', 'orderMetas'])->find($orderId);
        if ($this->selectedOrder && $this->selectedOrder->user_id === Auth::id()) {
            $this->currentTab = 'order-details';
        }
    }

    public function removeFromWishlist($id)
    {
        Wishlist::where('account_id', Auth::id())->where('id', $id)->delete();
        \Filament\Notifications\Notification::make()
            ->title('Removed from wishlist')
            ->success()
            ->send();
    }

    public function openReviewModal($productId, $productName)
    {
        // Verify the user actually purchased this product and it's completed
        $hasPurchased = Order::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->whereHas('ordersItems', fn($q) => $q->where('product_id', $productId))
            ->exists();

        if (!$hasPurchased) {
            \Filament\Notifications\Notification::make()
                ->title('Purchase required')
                ->body('You can only review products you have purchased.')
                ->danger()
                ->send();
            return;
        }

        $alreadyReviewed = \App\Models\Review::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->exists();

        if ($alreadyReviewed) {
            \Filament\Notifications\Notification::make()
                ->title('Already reviewed')
                ->body('You have already submitted a review for this product.')
                ->warning()
                ->send();
            return;
        }

        $this->reviewProductId = $productId;
        $this->reviewProductName = $productName;
        $this->reviewRating = 5;
        $this->reviewComment = '';
        $this->showReviewModal = true;
    }

    public function submitReview()
    {
        $this->validate([
            'reviewRating'  => 'required|integer|min:1|max:5',
            'reviewComment' => 'nullable|string|max:1000',
        ]);

        // Double-check purchase before saving
        $hasPurchased = Order::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->whereHas('ordersItems', fn($q) => $q->where('product_id', $this->reviewProductId))
            ->exists();

        if (!$hasPurchased) {
            $this->showReviewModal = false;
            return;
        }

        \App\Models\Review::create([
            'user_id'     => Auth::id(),
            'product_id'  => $this->reviewProductId,
            'rating'      => $this->reviewRating,
            'comment'     => $this->reviewComment,
            'is_approved' => true,
        ]);

        $this->showReviewModal = false;
        $this->reviewProductId = null;
        $this->reviewProductName = '';
        $this->reviewRating = 5;
        $this->reviewComment = '';

        \Filament\Notifications\Notification::make()
            ->title('Review submitted!')
            ->body('Thank you for your feedback.')
            ->success()
            ->send();
    }

    public function closeReviewModal()
    {
        $this->showReviewModal = false;
    }

    public function applyGiftCard()
    {
        $this->validate(['topupCode' => 'required|string']);

        // Check if topupCode is an Aeen Gift Card (internal)
        $giftCard = \TomatoPHP\FilamentEcommerce\Models\GiftCard::where('code', $this->topupCode)
            ->where('is_activated', true)
            ->whereNull('account_id') // Not yet redeemed
            ->first();

        if ($giftCard) {
            $user = Auth::user();
            $user->deposit($giftCard->balance);
            
            // Mark as used by this account
            $giftCard->account_id = $user->id;
            $giftCard->save();

            $this->topupCode = '';
            \Filament\Notifications\Notification::make()
                ->title('Wallet topped up successfully!')
                ->body('Added $' . number_format($giftCard->balance, 2) . ' to your balance.')
                ->success()
                ->send();
        } else {
            \Filament\Notifications\Notification::make()
                ->title('Invalid or used gift card code')
                ->danger()
                ->send();
        }
    }

    public function saveSettings()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->save();

        session()->flash('message', 'Settings successfully updated.');
    }

    public function render()
    {
        $user = Auth::user();
        
        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)->where('is_payed', true)->sum('total');
        
        $data = [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'totalSpent' => $totalSpent,
        ];

        if ($this->currentTab === 'orders') {
            $data['orders'] = Order::where('user_id', $user->id)
                ->with('ordersItems.product')
                ->latest()
                ->paginate(10);
        } else if ($this->currentTab === 'overview') {
            $data['orders'] = Order::where('user_id', $user->id)
                ->with('ordersItems.product')
                ->latest()
                ->take(5)
                ->get();
        } else if ($this->currentTab === 'wishlist') {
            $data['wishlist'] = Wishlist::where('account_id', $user->id)
                ->with('product')
                ->latest()
                ->paginate(12);
        } else if ($this->currentTab === 'referrals') {
            $data['referrals'] = $user->referrals()->latest()->paginate(10);
            $data['totalEarned'] = $user->walletTransactions()
                ->where('type', 'reward')
                ->sum('amount');
        } else if ($this->currentTab === 'wallet') {
            $data['transactions'] = $user->walletTransactions()->latest()->paginate(10);
        } else if ($this->currentTab === 'invoices') {
            // Fetch invoices linked to the user's orders via invoice meta.
            $orderIds = Order::where('user_id', $user->id)->pluck('id');

            $data['invoices'] = \TomatoPHP\FilamentInvoices\Models\Invoice::where('user_id', $user->id)
                ->whereHas('invoiceMetas', function ($query) use ($orderIds) {
                    $query->where('key', 'order_id')
                        ->whereIn('value', $orderIds);
                })
                ->latest()
                ->paginate(10);
        }

        return view('livewire.storefront.user-dashboard', $data)
            ->layout('components.layouts.app', ['title' => 'My Dashboard - Aeen Store']);
    }
}
