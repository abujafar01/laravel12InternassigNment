@extends('layouts.app')
@section('content')
<h3>Order #{{ $order->id }}</h3>
<p>Total: {{ $order->total }}</p>
<p>Status: {{ $order->status }}</p>
<ul>
@foreach($order->items as $i)
<li>{{ $i->product->name }} × {{ $i->quantity }} = {{ $i->price * $i->quantity }}</li>
@endforeach
</ul>
@endsection
