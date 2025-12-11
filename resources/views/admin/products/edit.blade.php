@extends('layouts.app')
@section('content')
<h2>Edit Product</h2>
<form action="{{ route('admin.products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')
<input type="text" name="name" value="{{ $product->name }}" required><br><br>
<input type="number" name="price" value="{{ $product->price }}" required><br><br>
<select name="category_id" required>
@foreach($categories as $c)
<option value="{{ $c->id }}" {{ $product->category_id==$c->id?'selected':'' }}>{{ $c->name }}</option>
@endforeach
</select><br><br>
@if($product->image)
<img src="{{ asset('storage/'.$product->image) }}" width="60"><br>
@endif
<input type="file" name="image"><br><br>
<button type="submit">Update</button>
</form>
@endsection
