@extends('layout')

@section('content')
<h1>Create Category</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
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
        <button type="submit">Save</button>
        <a href="{{ route('categories.index') }}">Back</a>
    </div>
</form>
@endsection
