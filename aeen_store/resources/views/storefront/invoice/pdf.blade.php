<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->uuid ?? $order->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); font-size: 16px; }
        .invoice-box table { width: 100%; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title { font-size: 35px; line-height: 35px; color: #0f766e; font-weight: bold; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.details td { padding-bottom: 20px; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; text-align: right; }
        .text-right { text-align: right; }
        .mb-20 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                Aeen Digital
                            </td>
                            <td class="text-right">
                                Invoice #: {{ $order->uuid ?? $order->id }}<br>
                                Created: {{ $order->created_at->format('F d, Y') }}<br>
                                Status: {{ ucfirst($order->status) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                Aeen Digital Inc.<br>
                                support@aeendigital.com
                            </td>
                            <td class="text-right">
                                {{ $user->name }}<br>
                                {{ $user->email }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            
            <tr class="heading">
                <td>Item</td>
                <td class="text-right">Price</td>
            </tr>
            
            @foreach($order->ordersItems as $item)
            <tr class="item {{ $loop->last ? 'last' : '' }}">
                <td>{{ $item->product->name ?? 'Digital Item' }}</td>
                <td class="text-right">${{ number_format($item->price, 2) }}</td>
            </tr>
            @endforeach
            
            <tr class="total">
                <td></td>
                <td>Total: ${{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
