@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto my-10 bg-white p-8 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Order Details: #{{ $order->id }}</h1>
        <span class="px-3 py-1 rounded-full text-sm font-semibold 
            @if($order->status == 'completed') bg-green-100 text-green-800 
            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800 
            @else bg-gray-100 text-gray-800 @endif">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="mb-8">
        <h2 class="text-lg font-semibold mb-2 border-bottom pb-2">Information</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 uppercase">UUID</p>
                <p class="font-medium">{{ $order->uuid }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 uppercase">Date</p>
                <p class="font-medium">{{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-lg font-semibold mb-4 border-bottom pb-2">Purchased Items</h2>
        <div class="space-y-4">
            @foreach($order->ordersItems as $item)
                <div class="flex justify-between items-center border-b pb-4">
                    <div>
                        <p class="font-semibold">{{ $item->product->name }}</p>
                        @if($item->options)
                            <p class="text-xs text-gray-500 italic">{{ json_encode($item->options) }}</p>
                        @endif
                        <p class="text-sm text-gray-600">Qty: {{ $item->qty }} x {{ number_format($item->price, 2) }}</p>
                    </div>
                    <p class="font-bold">{{ number_format($item->total, 2) }}</p>
                </div>
            @endforeach
        </div>
    </div>

    @if($order->status == 'completed')
        <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
            <h3 class="text-blue-800 font-bold mb-2">Fulfillment Data</h3>
            <pre class="text-xs text-blue-700 bg-white p-2 rounded border">{{ json_encode($order->meta, JSON_PRETTY_PRINT) }}</pre>
        </div>
    @endif

    <div class="mt-8 pt-6 border-t flex justify-between items-center">
        <div class="text-right w-full">
            <p class="text-gray-600">Total Amount</p>
            <p class="text-3xl font-extrabold text-blue-600">{{ number_format($order->total, 2) }}</p>
        </div>
    </div>
    
    <div class="mt-6 text-center">
        <a href="{{ route('order.track') }}" class="text-blue-600 hover:underline">← Track another order</a>
    </div>
</div>
@endsection
