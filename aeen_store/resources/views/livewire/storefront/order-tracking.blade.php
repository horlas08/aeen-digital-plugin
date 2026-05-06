<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-black text-slate-900 mb-4">Track Your Order</h1>
        <p class="text-slate-500">Enter your order ID or UUID to check the current status of your digital goods.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 md:p-12 mb-8">
        <form wire:submit.prevent="track" class="flex flex-col md:flex-row gap-4">
            <input type="text" wire:model="uuid" placeholder="Order UUID (e.g. AEEN-XXXX-XXXX)" class="flex-1 px-6 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-lg font-bold">
            <button type="submit" class="px-10 py-4 bg-teal-600 text-white rounded-2xl font-black hover:bg-teal-700 transition-all shadow-lg shadow-teal-100">
                Check Status
            </button>
        </form>
    </div>

    @if($notFound)
        <div class="bg-red-50 border border-red-100 rounded-2xl p-8 text-center text-red-800">
            <x-heroicon-o-magnifying-glass-circle class="w-16 h-16 text-red-200 mx-auto mb-4" />
            <p class="font-bold">Order not found.</p>
            <p class="text-sm">Please check your UUID and try again. If the problem persists, contact our support team.</p>
        </div>
    @endif

    @if($order)
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex flex-col sm:flex-row justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-black text-slate-900 mb-1">Order #{{ substr($order->uuid ?? $order->id, 0, 8) }}</h3>
                    <p class="text-sm text-slate-500 font-medium">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-black uppercase tracking-widest {{ $order->status === 'paid' || $order->status === 'completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                        {{ $order->status }}
                    </span>
                </div>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    @foreach($order->ordersItems as $item)
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center border border-slate-100">
                                    <x-heroicon-o-gift class="w-6 h-6 text-teal-500" />
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $item->product->name ?? 'Digital Item' }}</p>
                                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Qty: {{ $item->qty }}</p>
                                </div>
                            </div>
                            <p class="font-black text-slate-900">${{ number_format($item->total, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                @if($order->status === 'paid' || $order->status === 'completed')
                    <div class="mt-10 p-6 bg-teal-50 rounded-2xl border border-teal-100 flex items-start gap-4">
                        <x-heroicon-s-check-circle class="w-6 h-6 text-teal-600 mt-1" />
                        <div>
                            <p class="font-bold text-teal-900">Your order is ready!</p>
                            <p class="text-sm text-teal-700 mb-4">Please log in to your account to retrieve your PIN codes and artifacts.</p>
                            <a href="{{ route('login') }}" class="inline-block px-6 py-2 bg-teal-600 text-white rounded-xl font-bold text-sm hover:bg-teal-700 transition-colors">Go to Dashboard</a>
                        </div>
                    </div>
                @else
                    <div class="mt-10 p-6 bg-amber-50 rounded-2xl border border-amber-100 flex items-start gap-4">
                        <x-heroicon-s-clock class="w-6 h-6 text-amber-600 mt-1" />
                        <div>
                            <p class="font-bold text-amber-900">Payment Pending</p>
                            <p class="text-sm text-amber-700">We're waiting for payment confirmation before delivering your digital items.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
