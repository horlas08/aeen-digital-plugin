<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8 border-b border-slate-200 pb-4">
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">My Dashboard</h1>
        <div class="text-right">
            <p class="text-slate-600 font-medium">{{ auth()->user()->name }}</p>
            <p class="text-slate-500 text-sm">{{ auth()->user()->email }}</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-16 text-center">
            <x-heroicon-o-document-text class="mx-auto h-20 w-20 text-slate-200 mb-6" />
            <h3 class="text-2xl font-bold text-slate-900 mb-2">No orders found</h3>
            <p class="text-slate-500 mb-8">You haven't placed any orders yet.</p>
            <a href="{{ route('store.index') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-medium rounded-xl text-white bg-teal-600 hover:bg-teal-700 md:text-lg transition-colors shadow-sm">
                Start Shopping
            </a>
        </div>
    @else
        <div class="space-y-8">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Order Placed</p>
                            <p class="font-medium text-slate-900">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Total</p>
                            <p class="font-medium text-slate-900">${{ number_format($order->total, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 mb-1">Order #</p>
                            <p class="font-medium text-slate-900">{{ substr($order->uuid, 0, 8) }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            @if($order->status === 'completed')
                                <span class="bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1 border border-teal-200">
                                    <x-heroicon-s-check-circle class="w-4 h-4" />
                                    Completed
                                </span>
                            @elseif($order->status === 'paid')
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1 border border-blue-200">
                                    <x-heroicon-s-arrow-path class="w-4 h-4 animate-spin" />
                                    Processing
                                </span>
                            @elseif($order->status === 'failed')
                                <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1 border border-red-200">
                                    <x-heroicon-s-exclamation-circle class="w-4 h-4" />
                                    Failed
                                </span>
                            @else
                                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1 border border-amber-200">
                                    <x-heroicon-s-clock class="w-4 h-4" />
                                    Pending Payment
                                </span>
                                <button wire:click="mockPayment({{ $order->id }})" class="bg-slate-900 text-white text-xs font-bold px-4 py-1.5 rounded-full hover:bg-slate-800 transition-colors shadow-sm">
                                    Pay Now (Demo)
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="p-6">
                        <ul class="divide-y divide-slate-100">
                            @foreach($order->ordersItems as $item)
                                <li class="py-4 flex flex-col md:flex-row gap-6">
                                    <div class="w-20 h-20 flex-shrink-0 bg-slate-100 rounded-xl overflow-hidden shadow-sm flex items-center justify-center">
                                        @if($item->product && $item->product->hasMedia('feature_image'))
                                            <img src="{{ $item->product->getFirstMediaUrl('feature_image') }}" alt="{{ $item->product->name }}" class="w-full h-full object-center object-cover">
                                        @else
                                            <x-heroicon-o-cube class="w-8 h-8 text-slate-300" />
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-lg font-bold text-slate-900">{{ $item->product?->name ?? 'Unknown Product' }}</h4>
                                        <p class="text-sm text-slate-500 mt-1">
                                            Qty: {{ $item->qty }} &bull; ${{ number_format($item->price, 2) }} each
                                        </p>
                                        
                                        <!-- Artifacts & PINs -->
                                        @php
                                            $artifactsKey = "fulfillment_artifact_{$item->id}_0"; // simplified for 1 qty
                                            $artifactDataJson = $order->orderMetas->where('key', $artifactsKey)->first()?->value;
                                            $artifactData = $artifactDataJson ? json_decode($artifactDataJson, true) : null;
                                        @endphp
                                        
                                        @if($artifactData && isset($artifactData['artifacts']))
                                            <div class="mt-4 bg-teal-50 border border-teal-100 rounded-xl p-4">
                                                <h5 class="text-sm font-bold text-teal-900 mb-2 flex items-center gap-2">
                                                    <x-heroicon-s-key class="w-4 h-4 text-teal-600" />
                                                    Digital Content Delivered
                                                </h5>
                                                <div class="text-sm text-teal-800 space-y-1">
                                                    @foreach($artifactData['artifacts'] as $key => $val)
                                                        @if($key === 'qrCode')
                                                            <div class="mt-2">
                                                                <span class="block font-semibold mb-1">QR Code:</span>
                                                                <img src="data:image/png;base64,{{ $val }}" class="w-32 h-32 border border-teal-200 rounded-lg bg-white p-1">
                                                            </div>
                                                        @else
                                                            <p><span class="font-semibold uppercase">{{ $key }}:</span> <span class="bg-white px-2 py-0.5 rounded font-mono border border-teal-200 ml-1">{{ $val }}</span></p>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif($order->status === 'paid' || $order->status === 'completed')
                                            @if($order->status === 'paid')
                                                <div class="mt-4 text-sm text-blue-600 bg-blue-50 px-3 py-2 rounded-lg border border-blue-100 inline-flex items-center gap-2">
                                                    <x-heroicon-s-arrow-path class="w-4 h-4 animate-spin" />
                                                    Generating digital content... Refresh shortly.
                                                </div>
                                            @else
                                                <div class="mt-4 text-sm text-amber-600 bg-amber-50 px-3 py-2 rounded-lg border border-amber-100 inline-flex items-center gap-2">
                                                    <x-heroicon-s-information-circle class="w-4 h-4" />
                                                    Delivered directly to recipient.
                                                </div>
                                            @endif
                                        @endif
                                        
                                        <!-- Error display -->
                                        @php
                                            $errorKey = "fulfillment_error_{$item->id}";
                                            $errorData = $order->orderMetas->where('key', $errorKey)->first()?->value;
                                        @endphp
                                        
                                        @if($errorData)
                                            <div class="mt-4 text-sm text-red-600 bg-red-50 px-3 py-2 rounded-lg border border-red-100">
                                                <span class="font-bold">Error:</span> {{ $errorData }}
                                            </div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
