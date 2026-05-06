<div x-data="{ open: @entangle('isVisible') }">
    <!-- Floating Toggle Button -->
    @if(count($productIds) > 0)
        <button 
            @click="open = !open" 
            class="fixed bottom-8 right-8 z-50 bg-slate-900 text-white p-4 rounded-full shadow-2xl hover:bg-teal-600 transition-all flex items-center gap-3 group"
        >
            <div class="relative">
                <x-heroicon-o-arrows-right-left class="w-6 h-6" />
                <span class="absolute -top-2 -right-2 bg-teal-500 text-white text-[10px] font-black h-5 w-5 rounded-full flex items-center justify-center border-2 border-slate-900">
                    {{ count($productIds) }}
                </span>
            </div>
            <span class="font-bold text-sm max-w-0 overflow-hidden group-hover:max-w-xs transition-all duration-500 whitespace-nowrap">
                Compare Products
            </span>
        </button>
    @endif

    <!-- Drawer Content -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 z-[60] bg-white border-t border-slate-200 shadow-[0_-20px_40px_rgba(0,0,0,0.1)] rounded-t-[3rem] p-8 md:p-12"
        style="display: none;"
    >
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-black text-slate-900">Compare List</h3>
                    <p class="text-sm text-slate-500">Select up to 4 items to see a side-by-side breakdown.</p>
                </div>
                <div class="flex items-center gap-4">
                    <button wire:click="clearAll" class="text-sm font-bold text-red-500 hover:text-red-600">Clear All</button>
                    <button @click="open = false" class="p-2 bg-slate-100 rounded-full hover:bg-slate-200 transition-colors">
                        <x-heroicon-o-x-mark class="w-6 h-6 text-slate-600" />
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
                @foreach($products as $product)
                    <div class="relative bg-slate-50 rounded-3xl p-4 border border-slate-100 group">
                        <button 
                            wire:click="removeItem({{ $product->id }})" 
                            class="absolute -top-2 -right-2 h-8 w-8 bg-white border border-slate-200 rounded-full text-slate-400 hover:text-red-500 shadow-sm flex items-center justify-center transition-colors z-10"
                        >
                            <x-heroicon-o-x-mark class="w-4 h-4" />
                        </button>
                        
                        <div class="aspect-square bg-white rounded-2xl p-4 mb-4 flex items-center justify-center">
                            @if($product->hasMedia('feature_image'))
                                <img src="{{ $product->getFirstMediaUrl('feature_image') }}" class="max-h-full max-w-full object-contain">
                            @else
                                <x-heroicon-o-cube class="w-10 h-10 text-slate-200" />
                            @endif
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm line-clamp-1 mb-1">{{ $product->name }}</h4>
                        <p class="text-teal-600 font-black text-sm">${{ number_format($product->price, 2) }}</p>
                    </div>
                @endforeach

                @for($i = count($products); $i < 4; $i++)
                    <div class="border-2 border-dashed border-slate-100 rounded-3xl p-4 flex flex-col items-center justify-center text-slate-300 min-h-[12rem]">
                        <x-heroicon-o-plus-circle class="w-10 h-10 mb-2 opacity-50" />
                        <span class="text-xs font-bold uppercase tracking-widest opacity-50">Empty Slot</span>
                    </div>
                @endfor
            </div>

            @if(count($productIds) >= 2)
                <div class="mt-8 flex justify-center">
                    <a 
                        href="{{ route('store.compare') }}" 
                        class="px-12 py-4 bg-slate-900 text-white rounded-2xl font-black text-lg hover:bg-teal-600 transition-all shadow-xl shadow-slate-200"
                    >
                        Compare Side-by-Side
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Overlay -->
    <div 
        x-show="open" 
        @click="open = false"
        x-transition:opacity
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[55]"
        style="display: none;"
    ></div>
</div>
