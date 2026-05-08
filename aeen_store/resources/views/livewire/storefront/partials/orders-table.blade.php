@if(count($orders) > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Order ID</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Date</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Items</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Total</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($orders as $order)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-6">
                            <span class="font-medium text-slate-900">#{{ $order->uuid ?? $order->id }}</span>
                        </td>
                        <td class="py-4 px-6 text-slate-500">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                        <td class="py-4 px-6 text-slate-500">
                            {{ $order->ordersItems->count() }} items
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-900">
                            ${{ number_format($order->total, 2) }}
                        </td>
                        <td class="py-4 px-6">
                            @if($order->status === 'paid')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Paid</span>
                            @elseif($order->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Pending</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">{{ ucfirst($order->status) }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <button wire:click="viewOrder({{ $order->id }})" class="text-slate-600 hover:text-teal-600 font-medium text-sm flex items-center gap-1 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    Details
                                </button>
                                <a href="{{ route('store.invoice', ['id' => $order->id]) }}" class="text-teal-600 hover:text-teal-700 font-medium text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Receipt
                                </a>
                                @if($order->status === 'completed')
                                    @foreach($order->ordersItems as $item)
                                        @if($item->product)
                                            @php
                                                $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                                                    ->where('product_id', $item->product_id)
                                                    ->exists();
                                            @endphp
                                            @if(!$alreadyReviewed)
                                                <button
                                                    wire:click="openReviewModal({{ $item->product_id }}, '{{ addslashes($item->product->name) }}')"
                                                    class="text-amber-600 hover:text-amber-700 font-medium text-sm flex items-center gap-1 cursor-pointer"
                                                    title="Review {{ $item->product->name }}"
                                                >
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                                                    Review
                                                </button>
                                            @else
                                                <span class="text-slate-400 text-xs font-medium flex items-center gap-1">
                                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                                    Reviewed
                                                </span>
                                            @endif
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="py-12 text-center">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
        </div>
        <h4 class="text-slate-900 font-medium">No transactions found</h4>
        <p class="text-slate-500 text-sm mt-1">When you make a purchase, it will appear here.</p>
        <a href="/" class="mt-4 inline-block text-teal-600 font-medium hover:text-teal-700">Browse Catalog</a>
    </div>
@endif
