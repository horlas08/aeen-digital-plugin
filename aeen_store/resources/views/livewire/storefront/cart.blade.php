<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-8">Your Cart</h1>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-16 text-center">
            <x-heroicon-o-shopping-bag class="mx-auto h-20 w-20 text-slate-200 mb-6" />
            <h3 class="text-2xl font-bold text-slate-900 mb-2">Your cart is empty</h3>
            <p class="text-slate-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('store.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-xl text-white bg-teal-600 hover:bg-teal-700 md:text-lg transition-colors shadow-sm">
                Start Shopping
            </a>
        </div>
    @else
        <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
            <div class="lg:col-span-8">
                <ul role="list" class="divide-y divide-slate-100 border-t border-b border-slate-100 bg-white rounded-3xl shadow-sm overflow-hidden">
                    @foreach($cartItems as $item)
                        <li class="flex py-8 px-6 sm:px-8 hover:bg-slate-50 transition-colors">
                            <div class="flex-shrink-0 w-24 h-24 bg-slate-100 rounded-xl overflow-hidden shadow-sm flex items-center justify-center">
                                @if($item->product && $item->product->hasMedia('feature_image'))
                                    <img src="{{ $item->product->getFirstMediaUrl('feature_image') }}" alt="{{ $item->item }}" class="w-full h-full object-center object-cover">
                                @else
                                    <x-heroicon-o-cube class="w-10 h-10 text-slate-300" />
                                @endif
                            </div>

                            <div class="ml-6 flex-1 flex flex-col justify-between">
                                <div class="flex sm:justify-between items-start">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-slate-900">
                                            {{ $item->item }}
                                        </h3>
                                        @if(isset($item->options['recipient']))
                                            <p class="mt-1 text-sm text-slate-500">
                                                Recipient: <span class="font-medium text-slate-700">{{ $item->options['recipient'] }}</span>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="mt-4 sm:mt-0 sm:ml-6 flex-shrink-0 text-right">
                                        <p class="text-xl font-bold text-slate-900">
                                            ${{ number_format($item->total, 2) }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            ${{ number_format($item->price, 2) }} / unit
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-4 flex items-end justify-between text-sm">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center border border-slate-200 rounded-lg overflow-hidden bg-white">
                                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->qty - 1 }})" wire:loading.attr="disabled" class="px-3 py-1 hover:bg-slate-50 text-slate-600 border-r border-slate-200 cursor-pointer disabled:opacity-50">-</button>
                                            <span class="px-4 py-1 text-sm font-semibold text-slate-900">{{ $item->qty }}</span>
                                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->qty + 1 }})" wire:loading.attr="disabled" class="px-3 py-1 hover:bg-slate-50 text-slate-600 border-l border-slate-200 cursor-pointer disabled:opacity-50">+</button>
                                        </div>
                                        <button wire:click="removeItem({{ $item->id }})" wire:loading.attr="disabled" type="button" class="font-medium text-red-500 hover:text-red-700 transition-colors flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg cursor-pointer disabled:opacity-50">
                                            <x-heroicon-m-trash class="w-4 h-4" />
                                            Remove
                                        </button>
                                    </div>
                                    <p class="hidden sm:flex text-teal-600 font-medium items-center gap-1">
                                        <x-heroicon-s-check-circle class="w-4 h-4" />
                                        Instant Delivery
                                    </p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Order summary -->
            <div class="mt-10 lg:mt-0 lg:col-span-4">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 sticky top-24">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 border-b border-slate-100 pb-4">Order Summary</h2>

                    <dl class="space-y-4 text-sm text-slate-600 mb-6">
                        <div class="flex items-center justify-between">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-slate-900">${{ number_format($total, 2) }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4 mt-4">
                            <dt class="text-base font-bold text-slate-900">Order Total</dt>
                            <dd class="text-2xl font-black text-teal-600">${{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8">
                        @if(auth()->check())
                            <a href="{{ route('store.checkout') }}" class="w-full flex items-center justify-center px-6 py-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-teal-600 hover:bg-teal-700 transition-all transform active:scale-95">
                                Proceed to Checkout
                            </a>
                        @else
                            <div class="space-y-4">
                                <a href="/login" class="w-full flex items-center justify-center px-6 py-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-slate-900 hover:bg-slate-800 transition-all">
                                    Login to Checkout
                                </a>
                                <p class="text-xs text-center text-slate-500">You must be logged in to complete your purchase securely.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
