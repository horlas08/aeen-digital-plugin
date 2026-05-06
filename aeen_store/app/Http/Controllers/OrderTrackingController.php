<?php

namespace App\Http\Controllers;

use TomatoPHP\FilamentEcommerce\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index()
    {
        return view('order-tracking.index');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $order = Order::where('uuid', $request->order_id)
            ->orWhere('id', $request->order_id)
            ->first();

        if (!$order) {
            return back()->withErrors(['order_id' => 'Order not found.']);
        }

        return view('order-tracking.show', compact('order'));
    }
}
