@extends('layouts.app')

@section('content')
<h2>My Cart</h2>

@if(session('cart'))
<table>
<tr><th>Name</th><th>Qty</th><th>Price</th><th>Action</th></tr>
@foreach($cart as $id => $item)
<tr>
<td>{{ $item['name'] }}</td>
<td>
<form action="{{ route('cart.update',$id) }}" method="POST">@csrf
<input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1">
<button type="submit">Update</button>
</form>
</td>
<td>{{ $item['price'] * $item['quantity'] }}</td>
<td>
<form action="{{ route('cart.remove',$id) }}" method="POST">@csrf
<button type="submit">Remove</button>
</form>
</td>
</tr>
@endforeach
</table>

<a href="{{ route('checkout.index') }}">Proceed to Checkout</a>

@else
<h4>Cart is empty!</h4>
@endif
@endsection
