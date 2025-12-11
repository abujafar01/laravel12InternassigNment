@extends('layouts.app')
@section('content')
<h2>Products</h2>
<a href="{{ route('admin.products.create') }}">Add New</a>
<table border="1" width="100%">
<tr><th>ID</th><th>Name</th><th>Image</th><th>Price</th><th>Category</th><th>Action</th></tr>
@foreach($products as $p)
<tr>
<td>{{ $p->id }}</td>
<td>{{ $p->name }}</td>
<td>
@if($p->image)
<img src="{{ asset('storage/'.$p->image) }}" width="50">
@endif
</td>
<td>{{ $p->price }} Tk</td>
<td>{{ $p->category->name }}</td>
<td>
<a href="{{ route('admin.products.edit',$p->id) }}">Edit</a>
<form action="{{ route('admin.products.destroy',$p->id) }}" method="POST" style="display:inline-block;">
@csrf
@method('DELETE')
<button onclick="return confirm('Delete?')">Delete</button>
</form>
</td>
</tr>
@endforeach
</table>
{{ $products->links() }}
@endsection
