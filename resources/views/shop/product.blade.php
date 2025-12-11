@extends('layouts.app')
@section('content')
<div class="container">
<div class="row">
<div class="col-md-6">
@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="img-fluid">@endif
</div>
<div class="col-md-6">
<h2>{{ $product->name }}</h2>
<p>{{ number_format($product->price,2) }} Tk</p>
<p>{!! nl2br(e($product->description)) !!}</p>
<form action="{{ route('cart.add',$product->id) }}" method="POST">@csrf
<input type="number" name="quantity" value="1" min="1">
<button class="btn btn-primary">Add to Cart</button>
</form>
</div>
</div>
</div>
@endsection
