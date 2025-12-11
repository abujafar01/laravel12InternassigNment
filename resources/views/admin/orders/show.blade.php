@extends('layouts.app')

@section('content')
<h2>Order Details</h2>

<p><strong>Customer:</strong> {{ $order->name }}</p>
<p><strong>Phone:</strong> {{ $order->phone }}</p>
<p><strong>Address:</strong> {{ $order->address }}</p>
<p><strong>Total:</strong> {{ $order->total }} Tk</p>

<form action="{{ route('admin.orders.updateStatus',$order->id) }}" method="POST">
@csrf
<select name="status">
<option {{ $order->status=='Pending'?'selected':'' }}>Pending</option>
<option {{ $order->status=='Processing'?'selected':'' }}>Processing</option>
<option {{ $order->status=='Completed'?'selected':'' }}>Completed</option>
<option {{ $order->status=='Cancelled'?'selected':'' }}>Cancelled</option>
</select>
<button type="submit">Update</button>
</form>

<hr>
<h4>Order Items</h4>
<table border="1" width="100%">
<tr><th>Product</th><th>Qty</th><th>Price</th></tr>
@foreach($order->items as $i)
<tr>
<td>{{ $i->product->name }}</td>
<td>{{ $i->quantity }}</td>
<td>{{ $i->price }}</td>
</tr>
@endforeach
</table>

<br>
<a href="{{ route('admin.orders.invoice',$order->id) }}">Download Invoice PDF</a>
@endsection
