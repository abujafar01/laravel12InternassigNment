@extends('layouts.app')
@section('content')
<h2>Add Product</h2>
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<input type="text" name="name" placeholder="Name" required><br><br>
<input type="number" name="price" placeholder="Price" required><br><br>
<select name="category_id" required>
<option value="">Select Category</option>
@foreach($categories as $c)
<option value="{{ $c->id }}">{{ $c->name }}</option>
@endforeach
</select><br><br>
<input type="file" name="image"><br><br>
<button type="submit">Save</button>
</form>
@endsection
