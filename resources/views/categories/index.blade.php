@extends('layouts.app')
@section('content')
<div class="container">
<h1>Categories <a href="{{ route('categories.create') }}" class="btn btn-primary float-end">Create</a></h1>


@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<table class="table">
<thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Actions</th></tr></thead>
<tbody>
@foreach($categories as $category)
<tr>
<td>{{ $category->id }}</td>
<td>{{ $category->name }}</td>
<td>{{ $category->slug }}</td>
<td>
<a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
<form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline-block">
@csrf @method('DELETE')
<button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>


{{ $categories->links() }}
</div>
@endsection
