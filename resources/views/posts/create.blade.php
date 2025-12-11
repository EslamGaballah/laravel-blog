@extends('layout')

@section('content')
<h1>Create Post</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label>title</label><br>
        <input type="text" name="title" value="{{ old('title') }}">
    </div>
    <div>
        <label>category</label><br>
       <select name="category_id" class="form-control">
            <option value="">Choose Category </option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
        </select>
    </div>
    <div>
        <label>content</label><br>
        <textarea type="text" name="content" value="{{ old('content') }}"></textarea>
    </div>
    <h3>Images</h3>

    <div id="images-area">
        <div class="image-item">
            <input type="file" name="image[]" >
            <input type="text" name="image_alt[]" placeholder="Alt text" >
        </div>
    </div>

    <button type="button" onclick="addImageField()">Add another image</button>

    <div>
        <button type="submit">Save</button>
        <a href="{{ route('posts.index') }}">Back</a>
    </div>
</form>

    <script>
    function addImageField() {
        document.getElementById('images-area').innerHTML += `
            <div class="image-item">
                <input type="file" name="image[]" required>
                <input type="text" name="image_alt[]" placeholder="Alt text">
            </div>
        `;
    }
    </script>
@endsection
