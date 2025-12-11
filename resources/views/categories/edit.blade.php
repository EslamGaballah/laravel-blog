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

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name', $category->name) }}">
    </div>
    <div>
        <label>Parent</label><br>
       <select name="parent_id" class="form-control">
        <option value="">اختر القسم</option>

            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}">
                    {{ $parent->name }}
                 </option>
            @endforeach
        </select>
    </div>
    <div>
        <button type="submit">Update</button>
        <a href="{{ route('categories.index') }}">Back</a>
    </div>
</form>
@endsection
