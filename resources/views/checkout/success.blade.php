@extends('layouts.app')

@section('content')
<h2>Order Placed Successfully!</h2>

<p>Order ID: {{ $order->id }}</p>
<p>Total: {{ $order->total }} Tk</p>

<h4>Items:</h4>
<ul>
@foreach($order->items as $item)
<li>{{ $item->product->name }} × {{ $item->quantity }}</li>
@endforeach
</ul>

<a href="/products">Back to Shop</a>
@endsection
