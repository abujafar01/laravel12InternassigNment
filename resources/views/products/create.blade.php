@extends('layouts.app')
@section('content')
<div class="container">
<h1>Create Product</h1>
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name') }}">
@error('name')<small class="text-danger">{{ $message }}</small>@enderror
</div>


<div class="mb-3">
<label>Slug (optional)</label>
<input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
@error('slug')<small class="text-danger">{{ $message }}</small>@enderror
</div>


<div class="mb-3">
<label>Category</label>
<select name="category_id" class="form-control">
@foreach($categories as $id => $name)
<option value="{{ $id }}">{{ $name }}</option>
@endforeach
</select>
</div>


<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control">{{ old('description') }}</textarea>
</div>


<div class="mb-3">
<label>Price</label>
<input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', 0) }}">
</div>


<div class="mb-3">
<label>Stock</label>
<input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}">
</div>


<div class="mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control">
</div>


<button class="btn btn-primary">Save</button>
</form>
</div>
@endsection
