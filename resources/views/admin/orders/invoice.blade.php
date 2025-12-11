<!DOCTYPE html>
<html>
<head>
    <style>
        body{font-family: sans-serif;}
        table{width:100%;border-collapse:collapse;}
        th,td{border:1px solid #333;padding:6px;text-align:left;}
    </style>
</head>
<body>
    <h2>INVOICE #{{ $order->id }}</h2>
    <p>Name: {{ $order->name }}</p>
    <p>Phone: {{ $order->phone }}</p>
    <p>Address: {{ $order->address }}</p>
    <p>Status: {{ $order->status }}</p>

    <h4>Items</h4>
    <table>
    <tr><th>Product</th><th>Qty</th><th>Price</th></tr>
    @foreach($order->items as $i)
    <tr>
        <td>{{ $i->product->name }}</td>
        <td>{{ $i->quantity }}</td>
        <td>{{ $i->price }}</td>
    </tr>
    @endforeach
    </table>

    <h3>Total: {{ $order->total }} Tk</h3>
</body>
</html>
