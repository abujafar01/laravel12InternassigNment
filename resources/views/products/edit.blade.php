@extends('layouts.app')
@section('content')
<div class="container">
<h1>Edit Product</h1>
<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
</div>
<!-- বাকি field গুলো আগের মতই -->
<button class="btn btn-primary">Update</button>
</form>
</div>
@endsection
