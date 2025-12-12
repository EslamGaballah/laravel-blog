@extends('layout')

@section('content')
<h1>Show Post</h1>

<p><strong>ID:</strong> {{ $post->id }}</p>
<p><strong>title:</strong> {{ $post->title }}</p>
<p><strong>Content:</strong> {{ $post->content }}</p>
<p><strong>Category:</strong> {{ $post->categories->name }}</p>
@foreach ($post->images as $img)
    {{-- domain/storage/posts/image.jpg --}}
    <img src="{{ Storage::url($img->image) }}" alt="{{ $img->image_alt ?? '' }}" width="200" height="100">

        {{-- domain/storage/posts/image.jpg  (must have 'storage/') --}}
    {{-- <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->image_alt ?? '' }}" width="300" height="200"> --}}
@endforeach




<a href="{{ route('posts.index') }}">Back</a>

@can('update', $post)
    <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
@endcan

{{-- comments and replies--}}
 {{-- @include('posts.partials.comments-V1', ['post' => $post]) --}}

 {{-- Comments-V2 for nested comments and replies --}}
<h2>Comments</h2>
  <!--Add Comment  -->
<form action="{{ route('comments.store', $post->id) }}" method="POST">
    @csrf
    <textarea name="comment" rows="2" required></textarea>
    <input type="hidden" name="post_id" value="{{ $post->id }}">
    <button type="submit">Add Comment</button>
</form>

@foreach ($comments as $comment)
    @include('posts.partials.comments-V2', ['comment' => $comment, 'level' => 0])
@endforeach

@if($comments->isEmpty())
    <p>No comments yet</p>
@endif




 {{-- @include('posts.partials.comments-V2', ['post' => $post]) --}}
@endsection
