@extends('layout')

@section('content')
<h1>Show Category</h1>

<p><strong>ID:</strong> {{ $category->id }}</p>
<p><strong>Name:</strong> {{ $category->name }}</p>
<p><strong>Parent:</strong> {{optional($category->parent)->name }}</p>

<a href="{{ route('categories.index') }}">Back</a>
<a href="{{ route('categories.edit', $category->id) }}">Edit</a>
@endsection
