@extends('layouts.app')
@section('content')
<div class="container">
<div class="row">
<div class="col-md-3">
<h4>Categories</h4>
<ul>
@foreach($categories as $c)
<li><a href="{{ route('shop.category', $c->slug) }}">{{ $c->name }}</a></li>
@endforeach
</ul>
</div>
<div class="col-md-9">
<div class="row">
@foreach($products as $p)
<div class="col-md-4 mb-3">
<div class="card p-2">
@if($p->image)
<img src="{{ asset('storage/'.$p->image) }}" class="img-fluid">
@endif
<h5>{{ $p->name }}</h5>
<p>{{ number_format($p->price,2) }} Tk</p>
<a href="{{ route('shop.product',$p->slug) }}">View</a>
</div>
</div>
@endforeach
</div>


{{ $products->links() }}
</div>
</div>
</div>
@endsection
