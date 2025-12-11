@extends('layouts.app')

@section('content')
<h2>Checkout</h2>

<form action="{{ route('checkout.placeOrder') }}" method="POST">
@csrf
<input type="text" name="name" placeholder="Name">
<input type="text" name="phone" placeholder="Phone">
<textarea name="address" placeholder="Address"></textarea>
<button type="submit">Place Order</button>
</form>

@endsection
