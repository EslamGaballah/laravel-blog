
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
                    <img src="{{ asset('images/posts/' . $post->image) }}" alt="{{ $post->image_alt ?? '' }}">
                </td>
                <td>{{ $post->image_alt }}</td>

                <td>
                    <a href="{{ route('posts.show', $post->id) }}">Show</a> |
                    <a href="{{ route('posts.edit', $post->id) }}">Edit</a> |
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">No posts yet.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
