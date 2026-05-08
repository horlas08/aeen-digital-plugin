<div>
    <!-- Hero Section -->
    <div class="bg-teal-600 overflow-hidden relative">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4">
                Instant Digital Goods
            </h1>
            <p class="text-teal-100 max-w-2xl mx-auto text-lg md:text-xl">
                Top-up airtime, buy gift cards, or activate an eSIM in seconds. 
                Fast, secure, and available 24/7.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 sticky top-24">
                    <h3 class="font-bold text-lg text-slate-800 mb-4">Search</h3>
                    <div class="mb-6 relative" x-data="{ showRecent: false }">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <x-heroicon-o-magnifying-glass class="h-5 w-5 text-slate-400" />
                        </div>
                        <input 
                            wire:model.live.debounce.300ms="search" 
                            @focus="showRecent = true"
                            @click.away="showRecent = false"
                            type="search" 
                            placeholder="Search catalog..." 
                            class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow"
                        >
                        
                        @php
                            $recentSearches = \App\Models\SearchHistory::where('user_id', auth()->id())
                                ->latest()
                                ->take(5)
                                ->pluck('query')
                                ->unique();
                        @endphp

                        @if($recentSearches->count() > 0)
                            <div 
                                x-show="showRecent" 
                                class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 z-20"
                                style="display: none;"
                            >
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Recent Searches</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($recentSearches as $query)
                                        <button 
                                            wire:click="$set('search', '{{ $query }}')"
                                            class="px-3 py-1.5 bg-slate-50 hover:bg-teal-50 text-slate-600 hover:text-teal-700 rounded-lg text-xs font-bold transition-colors"
                                        >
                                            {{ $query }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <h3 class="font-bold text-lg text-slate-800 mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <button wire:click="setCategory(null)" class="w-full text-left px-3 py-2 rounded-lg transition-colors flex justify-between items-center {{ $categoryId === null ? 'bg-teal-50 text-teal-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                                <span>All Products</span>
                            </button>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <button wire:click="setCategory({{ $cat->id }})" class="w-full text-left px-3 py-2 rounded-lg transition-colors flex justify-between items-center {{ $categoryId == $cat->id ? 'bg-teal-50 text-teal-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                                    <span>{{ $cat->name }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="w-full lg:w-3/4">
                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
                        <x-heroicon-o-archive-box-x-mark class="mx-auto h-12 w-12 text-slate-300 mb-4" />
                        <h3 class="text-lg font-medium text-slate-900">No products found</h3>
                        <p class="mt-1 text-slate-500">We couldn't find anything matching your current filters.</p>
                        <button wire:click="setCategory(null)" class="mt-6 text-teal-600 hover:text-teal-700 font-medium">Clear all filters</button>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-lg transition-all duration-300 group flex flex-col">
                                <div class="relative pt-[60%] bg-slate-100 overflow-hidden">
                                    @if($product->hasMedia('feature_image'))
                                        <img src="{{ $product->getFirstMediaUrl('feature_image') }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="absolute inset-0 flex items-center justify-center bg-teal-50">
                                            <x-heroicon-o-photo class="h-12 w-12 text-teal-200" />
                                        </div>
                                    @endif
                                    @if($product->discount > 0)
                                        <div class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                                            SALE
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="text-xs text-teal-600 font-semibold uppercase tracking-wider mb-1">
                                        {{ $product->category?->name ?? 'Digital' }}
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 mb-2 leading-tight line-clamp-2">
                                        <a href="{{ route('store.product', $product->slug) }}" class="hover:text-teal-600 transition-colors">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    
                                    {{-- Star rating --}}
                                    @php
                                        $cardAvg = \App\Models\Review::where('product_id', $product->id)->where('is_approved', true)->avg('rating') ?? 0;
                                        $cardCount = \App\Models\Review::where('product_id', $product->id)->where('is_approved', true)->count();
                                    @endphp
                                    <div class="flex items-center gap-1 mt-2 mb-1">
                                        @for($s = 1; $s <= 5; $s++)
                                            <x-heroicon-s-star class="w-3.5 h-3.5 {{ $s <= round($cardAvg) ? 'text-amber-400' : 'text-slate-200' }}" />
                                        @endfor
                                        <span class="text-xs text-slate-400 font-medium ml-1">({{ $cardCount }})</span>
                                    </div>

                                    <div class="mt-auto pt-3 flex items-center justify-between gap-4">
                                        <div class="flex flex-col">
                                            @if($product->discount > 0)
                                                <span class="text-xs text-slate-400 line-through">${{ number_format($product->price, 2) }}</span>
                                                <span class="text-xl font-extrabold text-teal-600">${{ number_format($product->price - $product->discount, 2) }}</span>
                                            @else
                                                <span class="text-xl font-extrabold text-slate-900">${{ number_format($product->price, 2) }}</span>
                                            @endif
                                        </div>
                                        <div class="flex gap-2">
                                            @php
                                                $inWishlist = auth()->check()
                                                    ? \App\Models\Wishlist::where('account_id', auth()->id())->where('product_id', $product->id)->exists()
                                                    : false;
                                            @endphp
                                            <button
                                                wire:click="toggleWishlist({{ $product->id }})"
                                                wire:loading.attr="disabled"
                                                class="p-3 border rounded-xl transition-all shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed
                                                    {{ $inWishlist
                                                        ? 'bg-red-50 border-red-200 text-red-500 hover:bg-red-100'
                                                        : 'bg-white border-slate-200 text-slate-400 hover:text-red-500 hover:border-red-200' }}"
                                                title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}"
                                            >
                                                @if($inWishlist)
                                                    <x-heroicon-s-heart class="w-4 h-4" />
                                                @else
                                                    <x-heroicon-o-heart class="w-4 h-4" />
                                                @endif
                                            </button>
                                            <button
                                                wire:click="$dispatch('add-to-compare', { productId: {{ $product->id }} })"
                                                class="p-3 bg-white border border-slate-200 text-slate-400 rounded-xl hover:text-teal-600 hover:border-teal-600 transition-all shadow-sm cursor-pointer"
                                                title="Add to Compare"
                                            >
                                                <x-heroicon-o-arrows-right-left class="w-4 h-4" />
                                            </button>
                                            <button
                                                wire:click="addToCart({{ $product->id }})"
                                                wire:loading.attr="disabled"
                                                class="p-3 rounded-xl bg-slate-900 text-white hover:bg-teal-600 transition-all shadow-sm cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed relative"
                                            >
                                                <x-heroicon-m-shopping-cart wire:loading.remove wire:target="addToCart({{ $product->id }})" class="w-5 h-5" />
                                                <svg wire:loading wire:target="addToCart({{ $product->id }})" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
