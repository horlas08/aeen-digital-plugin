<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-12 text-center">
        <h1 class="text-4xl font-black text-slate-900 mb-4">Product Comparison</h1>
        <p class="text-slate-500">Analyze features and pricing to find the perfect digital asset for your needs.</p>
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="p-8 w-64 bg-slate-50/50">
                            <span class="text-xs font-black uppercase tracking-widest text-slate-400">Specifications</span>
                        </th>
                        @foreach($products as $product)
                            <th class="p-8 min-w-[250px] border-l border-slate-50">
                                <div class="relative">
                                    <button 
                                        wire:click="removeItem({{ $product->id }})" 
                                        class="absolute -top-4 -right-4 h-8 w-8 bg-white border border-slate-100 rounded-full text-slate-300 hover:text-red-500 shadow-sm flex items-center justify-center transition-colors"
                                    >
                                        <x-heroicon-o-x-mark class="w-4 h-4" />
                                    </button>
                                    
                                    <div class="aspect-square bg-slate-50 rounded-3xl p-6 mb-6 flex items-center justify-center group overflow-hidden">
                                        @if($product->hasMedia('feature_image'))
                                            <img src="{{ $product->getFirstMediaUrl('feature_image') }}" class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <x-heroicon-o-cube class="w-16 h-16 text-slate-200" />
                                        @endif
                                    </div>
                                    <h3 class="font-black text-slate-900 text-lg leading-tight mb-2 line-clamp-2 h-12">{{ $product->name }}</h3>
                                    <p class="text-2xl font-black text-teal-600">${{ number_format($product->price, 2) }}</p>
                                    
                                    <a href="{{ route('store.product', $product->slug) }}" class="mt-6 w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-sm flex items-center justify-center gap-2 hover:bg-teal-600 transition-all shadow-lg shadow-slate-100">
                                        Buy Now
                                    </a>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <!-- Category Row -->
                    <tr>
                        <td class="p-8 bg-slate-50/30 font-bold text-slate-500 text-sm uppercase tracking-widest">Category</td>
                        @foreach($products as $product)
                            <td class="p-8 border-l border-slate-50">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold">{{ $product->category?->name ?? 'Digital' }}</span>
                            </td>
                        @endforeach
                    </tr>

                    <!-- Provider Row -->
                    <tr>
                        <td class="p-8 bg-slate-50/30 font-bold text-slate-500 text-sm uppercase tracking-widest">Digital Provider</td>
                        @foreach($products as $product)
                            @php
                                $domain = $product->productMetas()->where('key', 'domain')->first()?->value ?? 'General';
                            @endphp
                            <td class="p-8 border-l border-slate-50">
                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-2 bg-teal-400 rounded-full"></div>
                                    <span class="font-bold text-slate-700 capitalize">{{ $domain }}</span>
                                </div>
                            </td>
                        @endforeach
                    </tr>

                    <!-- Delivery Row -->
                    <tr>
                        <td class="p-8 bg-slate-50/30 font-bold text-slate-500 text-sm uppercase tracking-widest">Delivery Time</td>
                        @foreach($products as $product)
                            <td class="p-8 border-l border-slate-50">
                                <div class="flex items-center gap-2 text-emerald-600">
                                    <x-heroicon-s-bolt class="w-5 h-5" />
                                    <span class="font-black">Instant Delivery</span>
                                </div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Via email & dashboard</p>
                            </td>
                        @endforeach
                    </tr>

                    <!-- Security Row -->
                    <tr>
                        <td class="p-8 bg-slate-50/30 font-bold text-slate-500 text-sm uppercase tracking-widest">Security</td>
                        @foreach($products as $product)
                            <td class="p-8 border-l border-slate-50">
                                <div class="flex items-center gap-2 text-blue-600">
                                    <x-heroicon-s-shield-check class="w-5 h-5" />
                                    <span class="font-bold">Verified Asset</span>
                                </div>
                            </td>
                        @endforeach
                    </tr>

                    <!-- Customer Rating Row -->
                    <tr>
                        <td class="p-8 bg-slate-50/30 font-bold text-slate-500 text-sm uppercase tracking-widest">Customer Rating</td>
                        @foreach($products as $product)
                            @php
                                $avgRating = \App\Models\Review::where('product_id', $product->id)->where('is_approved', true)->avg('rating') ?? 0;
                                $reviewCount = \App\Models\Review::where('product_id', $product->id)->where('is_approved', true)->count();
                            @endphp
                            <td class="p-8 border-l border-slate-50">
                                <div class="flex items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <x-heroicon-s-star class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-slate-200' }}" />
                                    @endfor
                                    <span class="ml-2 font-black text-slate-900">{{ number_format($avgRating, 1) }}</span>
                                </div>
                                <p class="text-[10px] text-slate-400 font-bold mt-1">({{ $reviewCount }} Reviews)</p>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-12 text-center">
        <a href="{{ route('store.index') }}" class="inline-flex items-center gap-2 text-teal-600 font-black hover:underline">
            <x-heroicon-o-arrow-left class="w-5 h-5" />
            Continue Shopping
        </a>
    </div>
</div>
