<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs -->
    <nav class="flex text-sm text-slate-500 mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('store.index') }}" class="inline-flex items-center hover:text-teal-600 transition-colors">
                    <x-heroicon-o-home class="w-4 h-4 mr-2" />
                    Catalog
                </a>
            </li>
            @if($product->category)
                <li>
                    <div class="flex items-center">
                        <x-heroicon-m-chevron-right class="w-5 h-5 text-slate-400" />
                        <a href="{{ route('store.index', ['categoryId' => $product->category->id]) }}" class="ml-1 hover:text-teal-600 md:ml-2 transition-colors">
                            {{ $product->category->name }}
                        </a>
                    </div>
                </li>
            @endif
            <li aria-current="page">
                <div class="flex items-center">
                    <x-heroicon-m-chevron-right class="w-5 h-5 text-slate-400" />
                    <span class="ml-1 text-slate-800 font-medium md:ml-2">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5">
            <!-- Product Image -->
            <div class="lg:col-span-2 bg-slate-50 p-8 flex items-center justify-center min-h-[400px]">
                @if($product->hasMedia('feature_image'))
                    <img src="{{ $product->getFirstMediaUrl('feature_image') }}" alt="{{ $product->name }}" class="max-w-full h-auto rounded-xl shadow-lg transform transition hover:scale-105 duration-500">
                @else
                    <x-heroicon-o-cube class="w-48 h-48 text-slate-200" />
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-8 lg:col-span-3 flex flex-col">
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-semibold bg-teal-50 text-teal-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                            Instant Delivery
                        </span>
                        
                        {{-- Wishlist Button --}}
                        <button wire:click="toggleWishlist" wire:loading.attr="disabled" class="p-2 rounded-full transition-colors cursor-pointer disabled:opacity-50 {{ $inWishlist ? 'bg-red-50 text-red-500' : 'bg-slate-100 text-slate-400 hover:text-red-500' }}">
                            <div wire:loading wire:target="toggleWishlist" class="w-6 h-6 border-2 border-slate-300 border-t-red-500 rounded-full animate-spin"></div>
                            <div wire:loading.remove wire:target="toggleWishlist">
                                @if($inWishlist)
                                    <x-heroicon-s-heart class="w-6 h-6" />
                                @else
                                    <x-heroicon-o-heart class="w-6 h-6" />
                                @endif
                            </div>
                        </button>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                        {{ $product->name }}
                    </h1>
                    <div class="flex items-end gap-4 mb-6 pb-6 border-b border-slate-100">
                        @php $price = $product->price - $product->discount; @endphp
                        @if($product->discount > 0)
                            <div class="flex flex-col">
                                <span class="text-sm text-slate-500 line-through mb-1">Was ${{ number_format($product->price, 2) }}</span>
                                <span class="text-4xl font-black text-teal-600">${{ number_format($price, 2) }}</span>
                            </div>
                            <span class="mb-2 inline-block bg-red-100 text-red-700 font-bold px-2.5 py-1 rounded-md text-sm">
                                Save ${{ number_format($product->discount, 2) }}
                            </span>
                        @else
                            <span class="text-4xl font-black text-slate-900">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                </div>

                @if($product->about)
                    <div class="prose prose-slate max-w-none mb-8">
                        <p class="text-slate-600 text-lg leading-relaxed">{{ $product->about }}</p>
                    </div>
                @endif

                <form wire:submit="addToCart" class="mt-auto bg-slate-50 rounded-2xl p-6 border border-slate-100">
                    <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <x-heroicon-o-information-circle class="w-5 h-5 text-teal-600"/>
                        Fulfillment Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Recipient</label>
                            @php
                                $domain = $product->meta['domain'] ?? 'giftcards';
                                $placeholder = ($domain === 'airtime' || $domain === 'utility') ? 'Phone Number (e.g. +1234567890)' : 'Email Address';
                                $type = ($domain === 'airtime' || $domain === 'utility') ? 'tel' : 'email';
                            @endphp
                            <input wire:model="recipient" type="{{ $type }}" required placeholder="{{ $placeholder }}" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow text-slate-900">
                            @error('recipient') <span class="text-sm text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-xs text-slate-500 mt-2">Where the digital product will be sent.</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Quantity</label>
                            <div class="flex items-center">
                                <button type="button" wire:click="decrementQty" class="w-12 h-12 flex items-center justify-center bg-white border border-slate-200 rounded-l-xl hover:bg-slate-50 transition-colors text-slate-600">
                                    <x-heroicon-m-minus class="w-4 h-4" />
                                </button>
                                <input wire:model="qty" type="number" min="1" readonly class="w-16 h-12 text-center border-y border-x-0 border-slate-200 bg-slate-50 font-semibold text-slate-900 focus:ring-0">
                                <button type="button" wire:click="incrementQty" class="w-12 h-12 flex items-center justify-center bg-white border border-slate-200 rounded-r-xl hover:bg-slate-50 transition-colors text-slate-600">
                                    <x-heroicon-m-plus class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button 
                            type="submit" 
                            wire:loading.attr="disabled"
                            class="flex-1 flex items-center justify-center py-4 px-8 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all transform active:scale-[0.98] cursor-pointer disabled:opacity-50"
                        >
                            <span wire:loading.remove wire:target="addToCart" class="flex items-center">
                                <x-heroicon-s-shopping-cart class="w-6 h-6 mr-2" />
                                Add to Cart — ${{ number_format($price * $qty, 2) }}
                            </span>
                            <span wire:loading wire:target="addToCart" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Adding...
                            </span>
                        </button>
                        <button 
                            type="button" 
                            wire:click="toggleWishlist" 
                            wire:loading.attr="disabled"
                            class="p-4 bg-white border border-slate-200 rounded-xl transition-all shadow-sm flex items-center justify-center cursor-pointer disabled:opacity-50 {{ $inWishlist ? 'text-red-500 border-red-200 bg-red-50' : 'text-slate-400 hover:text-red-500 hover:border-red-200' }}"
                        >
                            <span wire:loading.remove wire:target="toggleWishlist">
                                @if($inWishlist)
                                    <x-heroicon-s-heart class="w-6 h-6" />
                                @else
                                    <x-heroicon-o-heart class="w-6 h-6" />
                                @endif
                            </span>
                            <span wire:loading wire:target="toggleWishlist">
                                <svg class="animate-spin h-6 w-6 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                        </button>
                        <button type="button" wire:click="$dispatch('add-to-compare', { productId: {{ $product->id }} })" class="p-4 bg-white border border-slate-200 text-slate-400 rounded-xl hover:text-teal-600 hover:border-teal-600 transition-all shadow-sm flex items-center justify-center cursor-pointer">
                            <x-heroicon-o-arrows-right-left class="w-6 h-6" />
                        </button>
                    </div>
                    
                    @if(!auth()->check())
                        <p class="text-center text-sm text-amber-600 mt-4 bg-amber-50 py-2 px-4 rounded-lg flex items-center justify-center gap-2">
                            <x-heroicon-m-lock-closed class="w-4 h-4" />
                            You must be logged in to checkout.
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </div>
    
    @if($product->description)
        <div class="mt-12 bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-12">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Product Details</h2>
            <div class="prose prose-slate max-w-none prose-teal">
                {!! $product->description !!}
            </div>
        </div>
    @endif

    <!-- Reviews Section -->
    <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 sticky top-24">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">Customer Reviews</h2>
                
                <div class="flex items-center gap-4 mb-8">
                    <div class="text-5xl font-black text-teal-600">{{ number_format($averageRating, 1) }}</div>
                    <div>
                        <div class="flex text-amber-400 mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($averageRating))
                                    <x-heroicon-s-star class="w-5 h-5" />
                                @else
                                    <x-heroicon-o-star class="w-5 h-5" />
                                @endif
                            @endfor
                        </div>
                        <p class="text-sm text-slate-500 font-medium">Based on {{ count($reviews) }} reviews</p>
                    </div>
                </div>

                @auth
                    <form wire:submit.prevent="submitReview" class="space-y-4">
                        <h3 class="font-bold text-slate-900">Share your thoughts</h3>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Rating</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" wire:click="$set('reviewRating', {{ $i }})" class="p-1 transition-transform active:scale-90">
                                        @if($i <= $reviewRating)
                                            <x-heroicon-s-star class="w-8 h-8 text-amber-400" />
                                        @else
                                            <x-heroicon-o-star class="w-8 h-8 text-slate-200 hover:text-amber-200" />
                                        @endif
                                    </button>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Comment</label>
                            <textarea wire:model="reviewComment" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 transition-all text-sm" placeholder="How was your experience?"></textarea>
                            @error('reviewComment') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" wire:loading.attr="disabled" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold hover:bg-slate-800 transition-all cursor-pointer disabled:opacity-50 flex justify-center items-center">
                            <span wire:loading.remove wire:target="submitReview">Post Review</span>
                            <span wire:loading wire:target="submitReview">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                        </button>
                    </form>
                @else
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                        <p class="text-sm text-slate-600 mb-4">You must be logged in to post a review.</p>
                        <a href="{{ route('login') }}" class="text-teal-600 font-bold hover:underline">Sign In</a>
                    </div>
                @endauth
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50">
                    <h3 class="text-xl font-bold text-slate-900">Recent Feedback</h3>
                </div>
                
                @if(count($reviews) === 0)
                    <div class="p-16 text-center">
                        <x-heroicon-o-chat-bubble-bottom-center-text class="w-16 h-16 text-slate-100 mx-auto mb-4" />
                        <p class="text-slate-500 font-medium">No reviews yet. Be the first to share your experience!</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-50">
                        @foreach($reviews as $review)
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-teal-50 text-teal-600 rounded-full flex items-center justify-center font-bold text-xs">
                                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $review->user->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <x-heroicon-s-star class="w-4 h-4" />
                                            @else
                                                <x-heroicon-o-star class="w-4 h-4" />
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-slate-600 leading-relaxed">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
