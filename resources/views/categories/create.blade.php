@extends('layouts.app')
@section('content')
<div class="container">
<h1>Create Category</h1>
<form action="{{ route('categories.store') }}" method="POST">
@csrf
<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name') }}">
@error('name')<small class="text-danger">{{ $message }}</small>@enderror
</div>
<div class="mb-3">
<label>Slug</label>
<input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
@error('slug')<small class="text-danger">{{ $message }}</small>@enderror
</div>
<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control">{{ old('description') }}</textarea>
</div>
<button class="btn btn-primary">Save</button>
</form>
</div>
@endsection
