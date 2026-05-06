<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use TomatoPHP\FilamentEcommerce\Models\Order;
use TomatoPHP\FilamentEcommerce\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Jobs\FulfillDigitalOrder;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['ordersItems.product', 'orderMetas'])
            ->latest()
            ->paginate(15);

        return response()->json($orders);
    }

    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->with(['ordersItems.product', 'orderMetas'])
            ->findOrFail($id);

        return response()->json($order);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
            'recipient' => 'required|string',
            'payment_method' => 'required|in:wallet', // For now, only wallet via API
        ]);

        $user = $request->user();
        $product = Product::findOrFail($request->product_id);
        $total = $product->price * $request->qty;

        if ($user->wallet_balance < $total) {
            return response()->json(['message' => 'Insufficient wallet balance'], 400);
        }

        \DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'uuid' => (string) Str::uuid(),
                'status' => 'pending',
                'total' => $total,
                'payment_method' => 'wallet',
                'is_payed' => true,
                'payed_at' => now(),
            ]);

            $order->ordersItems()->create([
                'product_id' => $product->id,
                'qty' => $request->qty,
                'price' => $product->price,
                'total' => $total,
            ]);

            // Store recipient in meta
            $order->meta("recipient_for_product_{$product->id}", $request->recipient);

            $user->withdraw($total, "API Purchase: " . $product->name . " (Order #" . $order->id . ")");
            
            $order->status = 'paid';
            $order->save();

            \DB::commit();

            // Trigger fulfillment
            dispatch(new FulfillDigitalOrder($order));

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => $order->load('ordersItems')
            ], 201);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json(['message' => 'Failed to create order: ' . $e->getMessage()], 500);
        }
    }
}
