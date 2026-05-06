<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use TomatoPHP\FilamentEcommerce\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function show($id)
    {
        $order = Order::with(['ordersItems.product'])->findOrFail($id);

        // Ensure user owns this order or is admin
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $pdf = Pdf::loadView('storefront.invoice.pdf', [
            'order' => $order,
            'user' => Auth::user(),
        ]);

        return $pdf->download("invoice-{$order->uuid}.pdf");
    }
}
