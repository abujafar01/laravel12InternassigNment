@extends('layouts.app')
@section('content')
<div class="container">
<h1>Products <a href="{{ route('products.create') }}" class="btn btn-primary float-end">Create</a></h1>


@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<table class="table">
<thead><tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
<tbody>
@foreach($products as $product)
<tr>
<td>{{ $product->id }}</td>
<td>
@if($product->image)
<img src="{{ asset('storage/' . $product->image) }}" alt="" width="60">
@endif
</td>
<td>{{ $product->name }}</td>
<td>{{ $product->category?->name }}</td>
<td>{{ $product->price }}</td>
<td>{{ $product->stock }}</td>
<td>
<a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">View</a>
<a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
<form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline-block">
@csrf @method('DELETE')
<button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>


{{ $products->links() }}
</div>
@endsection
