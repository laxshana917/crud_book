@extends('layouts.app')

@section('content')
<h2>Edit Book</h2>

@if ($errors->any())
<div style="color:red">
    <ul>
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('books.update', $book) }}">
    @csrf
    @method('PUT')

    Title: <input type="text" name="title" value="{{ old('title',$book->title) }}"><br><br>
    Author: <input type="text" name="author" value="{{ old('author',$book->author) }}"><br><br>
    Price: <input type="text" name="price" value="{{ old('price',$book->price) }}"><br><br>
    Stock: <input type="number" name="stock" value="{{ old('stock',$book->stock) }}"><br><br>

    Category:
    <select name="book_category_id">
        <option value="">-- select --</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}" @if($book->book_category_id==$cat->id) selected @endif>{{ $cat->name }}</option>
        @endforeach
    </select>
    <br><br>

    <button type="submit">Update</button>
</form>
@endsection