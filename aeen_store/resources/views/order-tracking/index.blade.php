@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-10 bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Track Your Order</h1>
    <form action="{{ route('order.track.post') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="order_id" class="block text-gray-700 font-medium mb-2">Order ID or UUID</label>
            <input type="text" name="order_id" id="order_id" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
            @error('order_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition duration-300">Track Order</button>
    </form>
</div>
@endsection
