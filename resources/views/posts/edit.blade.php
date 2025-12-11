@extends('layout')

@section('content')
<h1>Edit Category</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ old('title', $post->title) }}">
    </div>
    <div>
        <label>Category</label><br>
       <select name="category_id" class="form-control">
        <option value="">اختر القسم</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                 </option>
            @endforeach
        </select>
    </div>
     <div>
        <label>Content</label><br>
        <textarea type="text" name="content" value="{{ old('content', $post->content) }}"></textarea>
    </div>
    <div>
        <button type="submit">Update</button>
        <a href="{{ route('posts.index') }}">Back</a>
    </div>
</form>
@endsection
