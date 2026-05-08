<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Sidebar -->
        <div class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 space-y-6 sticky top-24">
                <div class="text-center">
                    <div class="h-20 w-20 bg-gradient-to-br from-teal-400 to-emerald-600 text-white rounded-2xl mx-auto flex items-center justify-center text-2xl font-bold mb-4 shadow-lg rotate-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-lg font-black text-slate-900">{{ $user->name }}</h2>
                    <p class="text-xs font-bold text-teal-600 uppercase tracking-widest mt-1">{{ $user->referral_code }}</p>
                </div>

                <nav class="space-y-1 pt-4 border-t border-slate-50">
                    <button wire:click="setTab('overview')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'overview' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-home class="w-5 h-5" />
                        <span class="font-bold">Overview</span>
                    </button>
                    <button wire:click="setTab('orders')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'orders' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-shopping-cart class="w-5 h-5" />
                        <span class="font-bold">My Orders</span>
                    </button>
                    <button wire:click="setTab('invoices')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'invoices' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-document-text class="w-5 h-5" />
                        <span class="font-bold">Invoices</span>
                    </button>
                    <button wire:click="setTab('wallet')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'wallet' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-wallet class="w-5 h-5" />
                        <span class="font-bold">Wallet</span>
                    </button>
                    <button wire:click="setTab('wishlist')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'wishlist' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-heart class="w-5 h-5" />
                        <span class="font-bold">Wishlist</span>
                    </button>
                    <button wire:click="setTab('referrals')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'referrals' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-users class="w-5 h-5" />
                        <span class="font-bold">Referrals</span>
                    </button>
                    <button wire:click="setTab('settings')" wire:loading.attr="disabled" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all cursor-pointer disabled:opacity-50 {{ $currentTab === 'settings' ? 'bg-slate-900 text-white shadow-lg shadow-slate-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                        <span class="font-bold">Settings</span>
                    </button>
                    
                    <form method="POST" action="{{ route('store.logout') }}" class="pt-4 mt-4 border-t border-slate-50">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition-colors font-bold">
                            <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
                            Sign Out
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            @if(session()->has('message'))
                <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 rounded-2xl p-4 flex items-center gap-3">
                    <x-heroicon-s-check-circle class="w-5 h-5 text-teal-500" />
                    <span class="font-bold text-sm">{{ session('message') }}</span>
                </div>
            @endif

            @if($currentTab === 'overview')
                <!-- Overview Tab -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex items-center gap-4">
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl">
                            <x-heroicon-o-shopping-bag class="w-8 h-8" />
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Orders</p>
                            <p class="text-3xl font-black text-slate-900">{{ $totalOrders }}</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 flex items-center gap-4">
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl">
                            <x-heroicon-o-currency-dollar class="w-8 h-8" />
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Spent</p>
                            <p class="text-3xl font-black text-slate-900">${{ number_format($totalSpent, 2) }}</p>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-teal-500 to-emerald-700 rounded-3xl shadow-lg p-6 flex items-center gap-4 text-white">
                        <div class="p-3 bg-white/20 rounded-2xl">
                            <x-heroicon-o-wallet class="w-8 h-8" />
                        </div>
                        <div>
                            <p class="text-xs font-bold text-teal-100 uppercase tracking-widest">Wallet Balance</p>
                            <p class="text-3xl font-black">${{ number_format($user->wallet_balance, 2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                        <h3 class="text-lg font-black text-slate-900">Recent Transactions</h3>
                        <button wire:click="setTab('orders')" class="text-sm text-teal-600 font-bold hover:text-teal-700">View All</button>
                    </div>
                    @include('livewire.storefront.partials.orders-table', ['orders' => $orders])
                </div>

            @elseif($currentTab === 'orders')
                <!-- Orders Tab -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h3 class="text-2xl font-black text-slate-900">Transaction History</h3>
                        <p class="text-sm text-slate-500 mt-1">Access your digital goods and download invoices.</p>
                    </div>
                    @include('livewire.storefront.partials.orders-table', ['orders' => $orders])
                    
                    @if(method_exists($orders, 'links'))
                        <div class="p-6 border-t border-slate-50">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>

            @elseif($currentTab === 'wallet')
                <!-- Wallet Tab -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden">
                        <x-heroicon-o-wallet class="absolute -right-4 -bottom-4 w-48 h-48 text-white/5" />
                        <div class="relative z-10">
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-2">Available Balance</p>
                            <h3 class="text-5xl font-black mb-8">${{ number_format($user->wallet_balance, 2) }}</h3>
                            
                            <div class="flex items-center gap-4 p-4 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/10">
                                <x-heroicon-o-shield-check class="w-6 h-6 text-teal-400" />
                                <p class="text-xs text-slate-300">Your funds are secure and can be used for instant checkout on any digital product.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-100 p-8 shadow-sm">
                        <h3 class="text-xl font-black text-slate-900 mb-2">Top Up Wallet</h3>
                        <p class="text-sm text-slate-500 mb-6">Enter an Aeen Gift Card code to instantly add funds to your wallet.</p>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Gift Card Code</label>
                                <input type="text" wire:model="topupCode" placeholder="XXXX-XXXX-XXXX" class="w-full px-4 py-4 rounded-2xl border border-slate-200 font-mono text-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all">
                            </div>
                            <button wire:click="applyGiftCard" wire:loading.attr="disabled" class="w-full py-4 bg-teal-600 text-white rounded-2xl font-black hover:bg-teal-700 transition-all shadow-lg shadow-teal-100 cursor-pointer disabled:opacity-50 flex justify-center items-center">
                                <span wire:loading.remove wire:target="applyGiftCard">Redeem Code</span>
                                <span wire:loading wire:target="applyGiftCard">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h3 class="text-xl font-black text-slate-900">Wallet Activity</h3>
                    </div>
                    
                    @if($transactions->isEmpty())
                        <div class="p-16 text-center">
                            <x-heroicon-o-document-text class="w-16 h-16 text-slate-100 mx-auto mb-4" />
                            <p class="text-slate-500 font-bold">No transaction history found.</p>
                        </div>
                    @else
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-widest">
                                <tr>
                                    <th class="px-8 py-4">Description</th>
                                    <th class="px-8 py-4">Type</th>
                                    <th class="px-8 py-4">Date</th>
                                    <th class="px-8 py-4 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($transactions as $trx)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-8 py-4">
                                            <p class="font-bold text-slate-900">{{ $trx->description }}</p>
                                        </td>
                                        <td class="px-8 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tighter {{ $trx->type === 'deposit' ? 'bg-emerald-50 text-emerald-600' : ($trx->type === 'reward' ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-600') }}">
                                                {{ $trx->type }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-4 text-sm text-slate-500">{{ $trx->created_at->format('M d, Y') }}</td>
                                        <td class="px-8 py-4 text-right font-black {{ $trx->amount > 0 ? 'text-emerald-600' : 'text-slate-900' }}">
                                            {{ $trx->amount > 0 ? '+' : '' }}{{ number_format($trx->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="p-6 border-t border-slate-50">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                </div>

            @elseif($currentTab === 'invoices')
                <!-- Invoices Tab -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                        <div>
                            <h3 class="text-2xl font-black text-slate-900">My Invoices</h3>
                            <p class="text-sm text-slate-500 mt-1">Download your billing documents.</p>
                        </div>
                        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl">
                            <x-heroicon-o-document-text class="w-8 h-8" />
                        </div>
                    </div>
                    
                    @if($invoices->isEmpty())
                        <div class="p-16 text-center">
                            <x-heroicon-o-document-text class="w-20 h-20 text-slate-100 mx-auto mb-4" />
                            <p class="text-slate-500 font-bold">You don't have any invoices yet.</p>
                        </div>
                    @else
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-widest">
                                <tr>
                                    <th class="px-8 py-4">Invoice #</th>
                                    <th class="px-8 py-4">Date</th>
                                    <th class="px-8 py-4">Total</th>
                                    <th class="px-8 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($invoices as $invoice)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-8 py-4">
                                            <span class="font-bold text-slate-900">{{ $invoice->id }}</span>
                                        </td>
                                        <td class="px-8 py-4 text-sm text-slate-500">{{ $invoice->created_at->format('M d, Y') }}</td>
                                        <td class="px-8 py-4 font-black text-slate-900">${{ number_format($invoice->total, 2) }}</td>
                                        <td class="px-8 py-4 text-right">
                                            <a href="{{ route('filament.admin.resources.invoices.view', $invoice->id) }}" target="_blank" class="text-indigo-600 font-bold hover:underline flex items-center justify-end gap-2">
                                                <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                                                Download PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="p-6 border-t border-slate-50">
                            {{ $invoices->links() }}
                        </div>
                    @endif
                </div>

            @elseif($currentTab === 'wishlist')
                <!-- Wishlist Tab -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h3 class="text-2xl font-black text-slate-900">My Wishlist</h3>
                        <p class="text-sm text-slate-500 mt-1">Products you've saved for later.</p>
                    </div>
                    
                    @if($wishlist->isEmpty())
                        <div class="p-16 text-center">
                            <x-heroicon-o-heart class="w-20 h-20 text-slate-100 mx-auto mb-4" />
                            <p class="text-slate-500 font-bold">Your wishlist is empty.</p>
                            <a href="{{ route('store.index') }}" class="text-teal-600 font-bold hover:underline mt-2 inline-block">Browse Catalog</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 p-8">
                            @foreach($wishlist as $item)
                                @if($item->product)
                                    <div class="group bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                                        <div class="aspect-square bg-white flex items-center justify-center p-6 relative">
                                            @if($item->product->hasMedia('feature_image'))
                                                <img src="{{ $item->product->getFirstMediaUrl('feature_image') }}" class="max-h-full max-w-full object-contain transform group-hover:scale-110 transition-transform duration-500">
                                            @else
                                                <x-heroicon-o-cube class="w-16 h-16 text-slate-200" />
                                            @endif
                                            <button wire:click="removeFromWishlist({{ $item->id }})" class="absolute top-4 right-4 p-2 bg-white/80 backdrop-blur-sm rounded-full text-red-500 shadow-sm opacity-0 group-hover:opacity-100 transition-opacity">
                                                <x-heroicon-s-trash class="w-4 h-4" />
                                            </button>
                                        </div>
                                        <div class="p-4">
                                            <h4 class="font-bold text-slate-900 line-clamp-1">{{ $item->product->name }}</h4>
                                            <p class="text-teal-600 font-black mt-1">${{ number_format($item->product->price, 2) }}</p>
                                            <a href="{{ route('store.product', $item->product->slug) }}" class="mt-4 w-full block text-center py-2 bg-white border border-slate-200 rounded-xl text-xs font-black text-slate-700 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all">
                                                View Product
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="p-6 border-t border-slate-50">
                            {{ $wishlist->links() }}
                        </div>
                    @endif
                </div>

            @elseif($currentTab === 'referrals')
                <!-- Referrals Tab -->
                <div class="space-y-8">
                    <div class="bg-gradient-to-br from-indigo-600 to-blue-700 rounded-3xl p-10 text-white shadow-2xl relative overflow-hidden">
                        <x-heroicon-o-gift class="absolute -right-8 -top-8 w-64 h-64 text-white/10 rotate-12" />
                        <div class="relative z-10 max-w-lg">
                            <h3 class="text-4xl font-black mb-4">Invite friends & earn rewards!</h3>
                            <p class="text-blue-100 mb-8 font-medium">Share your unique referral code with friends. When they sign up and make their first purchase, you both get a bonus in your Aeen Wallet.</p>
                            
                            <div class="flex flex-col sm:flex-row gap-4">
                                <div class="flex-1 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 flex items-center justify-between">
                                    <span class="font-black text-2xl tracking-widest">{{ $user->referral_code }}</span>
                                    <button onclick="navigator.clipboard.writeText('{{ $user->referral_code }}')" class="px-4 py-2 bg-white text-indigo-600 rounded-xl font-bold text-sm hover:bg-blue-50 transition-colors">Copy</button>
                                </div>
                                <div class="flex-1 bg-emerald-400/20 backdrop-blur-md rounded-2xl p-4 border border-emerald-400/20 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <x-heroicon-o-currency-dollar class="w-6 h-6 text-emerald-300" />
                                        <span class="font-bold text-emerald-100">Referral Earnings</span>
                                    </div>
                                    <span class="font-black text-2xl tracking-tight text-white">${{ number_format($totalEarned, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="p-8 border-b border-slate-50">
                            <h3 class="text-xl font-black text-slate-900">Your Referrals</h3>
                        </div>
                        
                        @if($referrals->isEmpty())
                            <div class="p-16 text-center">
                                <x-heroicon-o-users class="w-16 h-16 text-slate-100 mx-auto mb-4" />
                                <p class="text-slate-500 font-bold">You haven't referred anyone yet.</p>
                            </div>
                        @else
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-widest">
                                    <tr>
                                        <th class="px-8 py-4">User</th>
                                        <th class="px-8 py-4">Joined</th>
                                        <th class="px-8 py-4 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($referrals as $referral)
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-8 py-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="h-8 w-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xs">
                                                        {{ strtoupper(substr($referral->name, 0, 1)) }}
                                                    </div>
                                                    <span class="font-bold text-slate-900">{{ $referral->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-8 py-4 text-sm text-slate-500">{{ $referral->created_at->format('M d, Y') }}</td>
                                            <td class="px-8 py-4 text-right">
                                                <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-full text-xs font-bold">Active</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="p-6 border-t border-slate-50">
                                {{ $referrals->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            @elseif($currentTab === 'order-details' && $selectedOrder)
                <!-- Order Details View (High Fidelity Artifacts) -->
                <div class="space-y-6">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="p-8 border-b border-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <button wire:click="setTab('orders')" class="text-sm text-teal-600 font-black flex items-center gap-1 mb-4 group">
                                    <x-heroicon-o-arrow-left class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" />
                                    Back to Transactions
                                </button>
                                <h3 class="text-3xl font-black text-slate-900">Order #{{ substr($selectedOrder->uuid ?? $selectedOrder->id, 0, 8) }}</h3>
                                <p class="text-sm text-slate-500 font-medium">Placed on {{ $selectedOrder->created_at->format('F d, Y \a\t H:i') }}</p>
                            </div>
                            <div class="text-sm-right">
                                <span class="inline-flex items-center px-4 py-2 rounded-2xl text-sm font-black tracking-widest uppercase {{ $selectedOrder->status === 'paid' || $selectedOrder->status === 'completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    {{ $selectedOrder->status }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Fulfillment Log</h4>
                                    <div class="space-y-6">
                                        @foreach($selectedOrder->ordersItems as $item)
                                            @php
                                                $artifacts = [];
                                                $errors = [];
                                                for ($i = 0; $i < $item->qty; $i++) {
                                                    $artifactMeta = $selectedOrder->orderMetas()->where('key', "fulfillment_artifact_{$item->id}_{$i}")->first();
                                                    $errorMeta = $selectedOrder->orderMetas()->where('key', "fulfillment_error_{$item->id}")->first();
                                                    if ($artifactMeta?->value) $artifacts[] = json_decode($artifactMeta->value, true);
                                                    if ($errorMeta?->value && $i === 0) $errors[] = json_decode($errorMeta->value, true);
                                                }
                                                $domain = $item->product?->productMetas()->where('key','domain')->first()?->value ?? 'giftcards';
                                            @endphp
                                            
                                            <div class="space-y-4">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 font-bold text-slate-400">
                                                        {{ $loop->iteration }}
                                                    </div>
                                                    <div>
                                                        <p class="font-black text-slate-900">{{ $item->product->name ?? 'Digital Item' }}</p>
                                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $domain }} • Qty: {{ $item->qty }}</p>
                                                    </div>
                                                </div>

                                                @if(count($artifacts) > 0)
                                                    <div class="grid grid-cols-1 gap-4">
                                                        @foreach($artifacts as $idx => $artifact)
                                                            <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
                                                                <div class="absolute top-0 right-0 p-4 opacity-10">
                                                                    <x-heroicon-o-ticket class="w-24 h-24 rotate-12" />
                                                                </div>
                                                                
                                                                @if($item->qty > 1)
                                                                    <p class="text-[10px] font-black text-teal-400 uppercase tracking-widest mb-4">Serial #{{ $idx + 1 }}</p>
                                                                @endif

                                                                @if($domain === 'airtime' || $domain === 'utility')
                                                                    <div class="flex items-center gap-4">
                                                                        <div class="w-12 h-12 bg-teal-500/20 rounded-2xl flex items-center justify-center">
                                                                            <x-heroicon-s-check-circle class="w-8 h-8 text-teal-400" />
                                                                        </div>
                                                                        <div>
                                                                            <p class="font-black text-lg">Delivered Successfully</p>
                                                                            <p class="text-sm text-slate-400">Sent to <span class="text-white font-bold">{{ $artifact['recipient'] }}</span></p>
                                                                        </div>
                                                                    </div>
                                                                @elseif($domain === 'esim')
                                                                    <div class="space-y-6">
                                                                        @if($artifact['qr_code_url'])
                                                                            <div class="flex justify-center bg-white p-4 rounded-2xl">
                                                                                <img src="{{ $artifact['qr_code_url'] }}" class="w-40 h-40">
                                                                            </div>
                                                                        @endif
                                                                        @if($artifact['pin_code'])
                                                                            <div class="bg-white/10 rounded-xl p-4 flex items-center justify-between">
                                                                                <code class="font-mono text-teal-400 text-lg">{{ $artifact['pin_code'] }}</code>
                                                                                <button onclick="navigator.clipboard.writeText('{{ $artifact['pin_code'] }}')" class="text-xs font-black uppercase text-slate-400 hover:text-white">Copy</button>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @else
                                                                    <div class="space-y-6">
                                                                        @if($artifact['card_number'])
                                                                            <div>
                                                                                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Card Number</p>
                                                                                <div class="bg-white/10 rounded-xl p-4 flex items-center justify-between">
                                                                                    <span class="font-mono text-lg tracking-widest">{{ $artifact['card_number'] }}</span>
                                                                                    <button onclick="navigator.clipboard.writeText('{{ $artifact['card_number'] }}')" class="text-xs font-black uppercase text-slate-400 hover:text-white">Copy</button>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                        @if($artifact['pin_code'])
                                                                            <div>
                                                                                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">PIN / Secret Code</p>
                                                                                <div class="bg-teal-500/10 border border-teal-500/20 rounded-xl p-4 flex items-center justify-between">
                                                                                    <span class="font-mono text-2xl font-black text-teal-400 tracking-widest">{{ $artifact['pin_code'] }}</span>
                                                                                    <button onclick="navigator.clipboard.writeText('{{ $artifact['pin_code'] }}')" class="text-xs font-black uppercase text-teal-400 hover:text-teal-300">Copy</button>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @elseif(count($errors) > 0)
                                                    <div class="bg-red-50 border border-red-100 rounded-2xl p-6 text-red-800">
                                                        <div class="flex items-center gap-3 mb-2">
                                                            <x-heroicon-s-exclamation-circle class="w-6 h-6 text-red-500" />
                                                            <p class="font-black">Delivery Issue</p>
                                                        </div>
                                                        <p class="text-sm">We're having trouble delivering this item. Our team has been notified and is investigating.</p>
                                                    </div>
                                                @else
                                                    <div class="bg-slate-50 border border-slate-100 rounded-2xl p-8 text-center">
                                                        <div class="animate-spin rounded-full h-8 w-8 border-4 border-teal-500 border-t-transparent mx-auto mb-4"></div>
                                                        <p class="text-sm font-bold text-slate-500">Preparing your digital assets...</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="space-y-8">
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-6">Payment Details</h4>
                                        <div class="bg-slate-50 rounded-3xl p-8 space-y-4">
                                            <div class="flex justify-between items-center text-sm">
                                                <span class="text-slate-500 font-medium">Subtotal</span>
                                                <span class="text-slate-900 font-bold">${{ number_format($selectedOrder->total + ($selectedOrder->discount ?? 0), 2) }}</span>
                                            </div>
                                            @if($selectedOrder->discount > 0)
                                                <div class="flex justify-between items-center text-sm text-teal-600">
                                                    <span class="font-medium">Discount</span>
                                                    <span class="font-bold">-${{ number_format($selectedOrder->discount, 2) }}</span>
                                                </div>
                                            @endif
                                            <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                                                <span class="text-lg font-black text-slate-900">Total Paid</span>
                                                <span class="text-2xl font-black text-teal-600">${{ number_format($selectedOrder->total, 2) }}</span>
                                            </div>
                                            <div class="pt-4">
                                                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-2">Payment Method</p>
                                                <div class="flex items-center gap-2 text-slate-700">
                                                    <x-heroicon-o-credit-card class="w-5 h-5" />
                                                    <span class="font-bold capitalize">{{ $selectedOrder->payment_method ?? 'Online' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col gap-4">
                                        <a href="{{ route('store.invoice', ['id' => $selectedOrder->id]) }}" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black flex items-center justify-center gap-3 hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                                            <x-heroicon-o-arrow-down-tray class="w-5 h-5" />
                                            Download Invoice
                                        </a>
                                        <button class="w-full py-4 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black hover:bg-slate-50 transition-all">
                                            Need Help? Contact Support
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif($currentTab === 'settings')
                <!-- Settings Tab -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-10">
                    <h3 class="text-2xl font-black text-slate-900 mb-8">Account Settings</h3>
                    <form wire:submit.prevent="saveSettings" class="space-y-8 max-w-xl">
                        <div class="grid grid-cols-1 gap-8">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Full Name</label>
                                <input type="text" wire:model="name" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900">
                                @error('name') <span class="text-red-500 text-xs font-bold mt-2 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Email Address</label>
                                <input type="email" wire:model="email" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900">
                                @error('email') <span class="text-red-500 text-xs font-bold mt-2 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Phone Number</label>
                                <input type="tel" wire:model="phone" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900">
                                @error('phone') <span class="text-red-500 text-xs font-bold mt-2 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="pt-4">
                            <button type="submit" wire:loading.attr="disabled" class="px-10 py-4 bg-slate-900 text-white rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-200 cursor-pointer disabled:opacity-50 flex items-center justify-center">
                                <span wire:loading.remove wire:target="saveSettings">Save Changes</span>
                                <span wire:loading wire:target="saveSettings">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

    {{-- ── Review Modal ──────────────────────────────────────────────────── --}}
    @if($showReviewModal)
        <div
            x-data
            x-init="document.body.style.overflow = 'hidden'"
            x-destroy="document.body.style.overflow = ''"
            class="fixed inset-0 z-[70] flex items-center justify-center p-4"
        >
            {{-- Backdrop --}}
            <div
                wire:click="closeReviewModal"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
            ></div>

            {{-- Modal panel --}}
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 z-10">
                <button
                    wire:click="closeReviewModal"
                    class="absolute top-5 right-5 p-2 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 transition-colors cursor-pointer"
                >
                    <x-heroicon-o-x-mark class="w-5 h-5" />
                </button>

                <h3 class="text-xl font-black text-slate-900 mb-1">Leave a Review</h3>
                <p class="text-sm text-slate-500 mb-6 line-clamp-1">{{ $reviewProductName }}</p>

                <form wire:submit.prevent="submitReview" class="space-y-5">
                    {{-- Star picker --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Your Rating</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    wire:click="$set('reviewRating', {{ $i }})"
                                    class="p-1 transition-transform active:scale-90 cursor-pointer"
                                >
                                    @if($i <= $reviewRating)
                                        <x-heroicon-s-star class="w-9 h-9 text-amber-400" />
                                    @else
                                        <x-heroicon-o-star class="w-9 h-9 text-slate-200 hover:text-amber-200" />
                                    @endif
                                </button>
                            @endfor
                        </div>
                        @error('reviewRating') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Comment --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Comment <span class="normal-case font-normal">(optional)</span></label>
                        <textarea
                            wire:model="reviewComment"
                            rows="4"
                            placeholder="How was your experience with this product?"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all text-sm resize-none"
                        ></textarea>
                        @error('reviewComment') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button
                            type="button"
                            wire:click="closeReviewModal"
                            class="flex-1 py-3 border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50 transition-colors cursor-pointer"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="flex-1 py-3 bg-slate-900 text-white rounded-xl font-bold hover:bg-teal-600 transition-all cursor-pointer disabled:opacity-50 flex items-center justify-center"
                        >
                            <span wire:loading.remove wire:target="submitReview">Submit Review</span>
                            <span wire:loading wire:target="submitReview">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
