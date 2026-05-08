<?php

namespace App\Livewire\Storefront;

use Livewire\Component;
use TomatoPHP\FilamentInvoices\Services\Contracts\InvoiceItem;
use TomatoPHP\FilamentInvoices\Facades\FilamentInvoices;
use TomatoPHP\FilamentEcommerce\Models\Company;
use TomatoPHP\FilamentEcommerce\Models\Order;
use TomatoPHP\FilamentEcommerce\Models\OrdersItem;
use TomatoPHP\FilamentEcommerce\Models\Cart as CartModel;
use TomatoPHP\FilamentEcommerce\Models\Coupon;
use Illuminate\Support\Str;
use TomatoPHP\FilamentPayments\Services\FilamentPaymentsServices;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentRequest;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentCustomer;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentShippingInfo;
use TomatoPHP\FilamentPayments\Services\Contracts\PaymentBillingInfo;
use Illuminate\Support\Facades\Session;

class Checkout extends Component
{
    public $cartItems = [];
    public $subtotal = 0;
    public $discount = 0;
    public $total = 0;
    
    // Coupon
    public $couponCode;
    public $appliedCoupon = null;

    // Form fields
    public $name;
    public $phone;
    public $paymentMethod = 'online'; // 'online' or 'wallet'

    public function mount()
    {
        $this->loadCart();
        
        if ($this->cartItems->isEmpty()) {
            return redirect()->route('store.cart');
        }

        $user = auth()->user();
        $this->name = $user->name ?? '';
        $this->phone = $user->phone ?? '';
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
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->subtotal = $this->cartItems->sum('total');
        
        if ($this->appliedCoupon) {
            $this->discount = $this->appliedCoupon->discount($this->subtotal);
        } else {
            $this->discount = 0;
        }

        $this->total = max(0, $this->subtotal - $this->discount);
    }

    public function applyCoupon()
    {
        $coupon = Coupon::where('code', $this->couponCode)
            ->where('is_activated', true)
            ->first();

        if (!$coupon) {
            \Filament\Notifications\Notification::make()
                ->title('Invalid coupon code')
                ->danger()
                ->send();
            return;
        }

        // Add more checks (dates, limits) if needed
        $this->appliedCoupon = $coupon;
        $this->calculateTotals();

        \Filament\Notifications\Notification::make()
            ->title('Coupon applied!')
            ->success()
            ->send();
    }

    public function processOrder()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'paymentMethod' => 'required|in:online,wallet',
        ]);

        $user = auth()->user();

        if ($this->paymentMethod === 'wallet') {
            if (!$user || $user->wallet_balance < $this->total) {
                \Filament\Notifications\Notification::make()
                    ->title('Insufficient wallet balance')
                    ->danger()
                    ->send();
                return;
            }
        }

        \DB::beginTransaction();

        try {
            // Create Order
            $order = new Order();
            $order->uuid = (string) Str::uuid();
            $order->user_id = auth()->id();
            $order->account_id = auth()->id();

            // Use the company from the first cart item's product (multi-store aware).
            // All items in a cart should belong to the same store; if mixed, we fall
            // back to the first company in the system.
            $firstProduct = $this->cartItems->first()?->product;
            $company = ($firstProduct && $firstProduct->company_id)
                ? \TomatoPHP\FilamentEcommerce\Models\Company::find($firstProduct->company_id)
                : Company::first();

            $order->company_id = $company?->id;
            $order->name = $this->name;
            $order->phone = $this->phone;
            $order->total = $this->total;
            $order->discount = $this->discount;
            $order->status = ($this->paymentMethod === 'wallet') ? 'paid' : 'pending';
            $order->source = 'web';
            $order->payment_method = $this->paymentMethod;
            $order->is_payed = ($this->paymentMethod === 'wallet');
            $order->coupon_id = $this->appliedCoupon?->id;
            $order->save();

            // Generate Invoice
            $invoice = FilamentInvoices::create()
                ->from($company)
                ->for($order->account)
                ->date(now())
                ->dueDate(now()->addDays(7))
                ->status($this->paymentMethod === 'wallet' ? 'paid' : 'pending')
                ->type('sale')
                ->notes($order->notes ?? '')
                ->save();

            // Create Order Items
            foreach ($this->cartItems as $item) {
                $orderItem = new OrdersItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->product_id;
                $orderItem->qty = $item->qty;
                $orderItem->price = $item->price;
                $orderItem->total = $item->total;
                $orderItem->save();
                
                // Add to Invoice
                if ($invoice) {
                    $invoice->invoicesItems()->create([
                        'item' => $item->item,
                        'description' => $item->item,
                        'qty' => $item->qty,
                        'price' => $item->price,
                        'discount' => 0,
                        'vat' => 0,
                        'total' => $item->total,
                    ]);
                }
                
                // Store recipient in order item meta if present in cart item options
                if (isset($item->options['recipient'])) {
                    $order->meta("recipient_for_product_{$item->product_id}", $item->options['recipient']);
                }
            }

            // Update Invoice Totals
            if ($invoice) {
                $invoice->meta('order_id', $order->id);
                $invoice->total = $order->total;
                $invoice->save();
            }

            // Clear cart items
            foreach ($this->cartItems as $item) {
                $item->delete();
            }

            \DB::commit();

            if ($this->paymentMethod === 'wallet') {
                $user->withdraw($this->total, "Payment for Order #" . $order->id);
                
                // Trigger fulfillment immediately for wallet payments
                dispatch(new \App\Jobs\FulfillDigitalOrder($order));

                \Filament\Notifications\Notification::make()
                    ->title('Order placed successfully using wallet!')
                    ->success()
                    ->send();

                return redirect()->route('store.dashboard');
            } else {
                // Initiate Online Payment
                return $this->initiateOnlinePayment($order);
            }

        } catch (\Exception $e) {
            \DB::rollBack();
            \Filament\Notifications\Notification::make()
                ->title('Error processing order')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function initiateOnlinePayment($order)
    {
        $paymentRequest = PaymentRequest::make(Order::class)
            ->model_id($order->id)
            ->amount($this->total)
            ->currency('USD')
            ->details('Payment for Order #' . $order->id)
            ->success_url(route('store.dashboard'))
            ->cancel_url(route('store.checkout'))
            ->customer(
                PaymentCustomer::make($this->name)
                    ->email(auth()->user()->email)
                    ->mobile($this->phone)
            )
            ->shipping_info(new PaymentShippingInfo())
            ->billing_info(new PaymentBillingInfo());

        $paymentServices = new FilamentPaymentsServices();
        $paymentUrl = $paymentServices->pay($paymentRequest);

        if (is_array($paymentUrl) && isset($paymentUrl['error'])) {
             throw new \Exception('Payment initialization failed: ' . json_encode($paymentUrl['error']));
        }

        return redirect()->to($paymentUrl);
    }

    public function render()
    {
        return view('livewire.storefront.checkout')
            ->layout('components.layouts.app', ['title' => 'Checkout - Aeen Store']);
    }
}
