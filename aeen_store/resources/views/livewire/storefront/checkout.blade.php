<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-8">Checkout</h1>

    <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
        <!-- Checkout Form -->
        <div class="lg:col-span-7">
            <form wire:submit="processOrder" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-6 border-b border-slate-100 pb-4">Contact Information</h2>
                
                <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                        <div class="mt-1">
                            <input type="text" id="name" wire:model="name" class="block w-full rounded-xl border-slate-200 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm">
                        </div>
                        @error('name') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-sm font-medium text-slate-700">Phone Number</label>
                        <div class="mt-1">
                            <input type="tel" id="phone" wire:model="phone" class="block w-full rounded-xl border-slate-200 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm">
                        </div>
                        <p class="mt-1 text-xs text-slate-500">This number will be used for airtime/utility fulfillments if a specific recipient was not provided.</p>
                        @error('phone') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-10 border-t border-slate-100 pt-8">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">Payment Method</h2>
                    
                    <div class="space-y-4">
                        <label class="relative flex cursor-pointer rounded-2xl border bg-white p-4 shadow-sm focus:outline-none {{ $paymentMethod === 'online' ? 'border-teal-500 ring-2 ring-teal-500' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="online" class="sr-only">
                            <span class="flex flex-1">
                                <span class="flex flex-col">
                                    <span class="block text-sm font-bold text-slate-900">Secure Online Payment</span>
                                    <span class="mt-1 flex items-center text-xs text-slate-500">Pay via Credit Card, PayPal, or Bank Transfer</span>
                                </span>
                            </span>
                            <x-heroicon-o-credit-card class="h-6 w-6 text-teal-600" />
                        </label>

                        <label class="relative flex cursor-pointer rounded-2xl border bg-white p-4 shadow-sm focus:outline-none {{ $paymentMethod === 'wallet' ? 'border-teal-500 ring-2 ring-teal-500' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="wallet" class="sr-only">
                            <span class="flex flex-1">
                                <span class="flex flex-col">
                                    <span class="block text-sm font-bold text-slate-900">Aeen Wallet</span>
                                    <span class="mt-1 flex items-center text-xs text-slate-500">Pay using your available balance (${{ number_format(auth()->user()->wallet_balance, 2) }})</span>
                                </span>
                            </span>
                            <x-heroicon-o-wallet class="h-6 w-6 text-indigo-600" />
                        </label>
                    </div>
                </div>

                <div class="mt-8">
                    <button 
                        type="submit" 
                        wire:loading.attr="disabled"
                        class="w-full flex items-center justify-center px-6 py-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-teal-600 hover:bg-teal-700 transition-all transform active:scale-95 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span wire:loading.remove wire:target="processOrder" class="flex items-center">
                            <x-heroicon-s-lock-closed class="w-5 h-5 mr-2" />
                            Complete Order (${{ number_format($total, 2) }})
                        </span>
                        <span wire:loading wire:target="processOrder" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="mt-10 lg:mt-0 lg:col-span-5">
            <div class="bg-slate-50 rounded-3xl border border-slate-200 p-8 sticky top-24">
                <h2 class="text-xl font-bold text-slate-900 mb-6">Order Summary</h2>

                <ul role="list" class="divide-y divide-slate-200 text-sm font-medium text-slate-900 mb-6">
                    @foreach($cartItems as $item)
                        <li class="flex items-start py-4 space-x-4">
                            <div class="flex-none w-16 h-16 rounded-lg bg-white border border-slate-200 flex items-center justify-center overflow-hidden">
                                @if($item->product && $item->product->hasMedia('feature_image'))
                                    <img src="{{ $item->product->getFirstMediaUrl('feature_image') }}" alt="{{ $item->item }}" class="w-full h-full object-cover">
                                @else
                                    <x-heroicon-o-cube class="w-8 h-8 text-slate-300" />
                                @endif
                            </div>
                            <div class="flex-auto space-y-1">
                                <h3 class="text-slate-900 text-sm font-bold">{{ $item->item }}</h3>
                                <p class="text-slate-500 text-xs">Qty: {{ $item->qty }}</p>
                            </div>
                            <p class="flex-none text-base font-bold">${{ number_format($item->total, 2) }}</p>
                        </li>
                    @endforeach
                </ul>

                {{-- Coupon Code --}}
                <div class="py-6 border-t border-slate-200">
                    <label for="coupon" class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Have a coupon code?</label>
                    <div class="flex gap-2">
                        <input type="text" wire:model="couponCode" placeholder="Enter code" class="flex-1 rounded-xl border-slate-200 px-4 py-2 text-sm focus:border-teal-500 focus:ring-teal-500">
                        <button 
                            type="button" 
                            wire:click="applyCoupon" 
                            wire:loading.attr="disabled"
                            class="px-4 py-2 bg-slate-900 text-white rounded-xl text-sm font-bold hover:bg-slate-800 transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center"
                        >
                            <span wire:loading.remove wire:target="applyCoupon">Apply</span>
                            <span wire:loading wire:target="applyCoupon">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                        </button>
                    </div>
                    @if($appliedCoupon)
                        <p class="mt-2 text-xs text-teal-600 font-bold flex items-center gap-1">
                            <x-heroicon-s-check-circle class="w-4 h-4" />
                            Coupon "{{ $appliedCoupon->code }}" applied (-${{ number_format($discount, 2) }})
                        </p>
                    @endif
                </div>

                <dl class="space-y-4 text-sm text-slate-600 pt-6 border-t border-slate-200">
                    <div class="flex items-center justify-between">
                        <dt>Subtotal</dt>
                        <dd class="font-medium text-slate-900">${{ number_format($subtotal, 2) }}</dd>
                    </div>
                    @if($discount > 0)
                        <div class="flex items-center justify-between text-teal-600">
                            <dt>Discount</dt>
                            <dd class="font-medium">-${{ number_format($discount, 2) }}</dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between border-t border-slate-200 pt-4 mt-4">
                        <dt class="text-base font-bold text-slate-900">Order Total</dt>
                        <dd class="text-2xl font-black text-teal-600">${{ number_format($total, 2) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
