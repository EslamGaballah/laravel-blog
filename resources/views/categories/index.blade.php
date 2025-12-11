
{{-- <h1> 
     Categories
 </h1>
@foreach ($categories as $category)
     <h1>   {{$category->name}} </h1>
@endforeach --}}

@extends('layout')

@section('content')
<h1>Categories</h1>

<a href="{{ route('categories.create') }}">Create new category</a>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Parent</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                @if ($category->parent)
                {{ $category->parent->name }}
                @endif
               </td>
                <td>
                    <a href="{{ route('categories.show', $category->id) }}">Show</a> |
                    <a href="{{ route('categories.edit', $category->id) }}">Edit</a> |
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No categories yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
