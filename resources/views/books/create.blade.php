@extends('layouts.app')

@section('content')
<h2>Add Book</h2>

@if ($errors->any())
<div style="color:red">
    <ul>
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('books.store') }}">
    @csrf
    Title: <input type="text" name="title" value="{{ old('title') }}"><br><br>
    Author: <input type="text" name="author" value="{{ old('author') }}"><br><br>
    Price: <input type="text" name="price" value="{{ old('price') }}"><br><br>
    Stock: <input type="number" name="stock" value="{{ old('stock', 0) }}"><br><br>

    Category:
    <select name="book_category_id">
        <option value="">-- select --</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>
    <br><br>

    <button type="submit">Save</button>
</form>
@endsection