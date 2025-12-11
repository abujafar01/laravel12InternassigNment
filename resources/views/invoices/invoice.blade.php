<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        .header { display:flex; justify-content:space-between; align-items:center; }
        .company { text-align:right; }
        table { width:100%; border-collapse: collapse; margin-top:15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding:8px; text-align:left; }
        .right { text-align:right; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>Your Company Name</h2>
            <div>Address line 1</div>
            <div>Phone: +8801xxxxxxxxx</div>
            <div>Email: support@company.com</div>
        </div>
        <div class="company">
            <h3>Invoice</h3>
            <div>No: #{{ $order->id }}</div>
            <div>Date: {{ $order->created_at->format('Y-m-d') }}</div>
            <div>Status: {{ ucfirst($order->status) }}</div>
        </div>
    </div>

    <hr />

    <div>
        <strong>Bill To:</strong>
        <div>{{ $order->user->name }}</div>
        @if(is_array($order->shipping_address))
            <div>Phone: {{ $order->shipping_address['phone'] ?? '' }}</div>
        @endif
        <div>Email: {{ $order->user->email }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; @endphp
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="right">{{ number_format($item->price,2) }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->subtotal,2) }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="4" class="right"><strong>Total</strong></td>
                <td class="right"><strong>{{ number_format($order->total,2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:30px; font-size:12px;">Thank you for your business.</div>
</body>
</html>
