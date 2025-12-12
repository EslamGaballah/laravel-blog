
@extends('layout')

@section('content')
<h1>Posts</h1>

<a href="{{ route('posts.create') }}">Create new post</a>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>category</th>
            <th>Content</th>
            <th>Image</th>
            <th>image alt</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{$post ? $post->categories->name: 'there is no category' }}</td>
                <td>{{ $post->content }}</td>
                <td>
                   @foreach ($post->images as $img)
                    {{-- domain/storage/posts/image.jpg --}}
                    <img src="{{ Storage::url($img->image) }}" alt="{{ $img->image_alt ?? '' }}" width="200" height="100">

                        {{-- domain/storage/posts/image.jpg  (must have 'storage/') --}}
                    {{-- <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->image_alt ?? '' }}"> --}}
                     @endforeach
                </td>
                 <td>
                     @foreach ($post->images as $img)
                    {{-- domain/storage/posts/image.jpg --}}
                   {{ $img->image_alt ?? '' }}

                        {{-- domain/storage/posts/image.jpg  (must have 'storage/') --}}
                    {{-- <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->image_alt ?? '' }}"> --}}
                     @endforeach
                </td>

                <td>
                    <a href="{{ route('posts.show', $post->id) }}">Show</a> 
                    @can('update', $post)
                     <a href="{{ route('posts.edit', $post->id) }}">Edit</a> 
                    @endcan
                    @can('delete', $post)
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No posts yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
