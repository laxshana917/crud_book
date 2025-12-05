@extends('layouts.app')

@section('content')
<a href="{{ route('books.create') }}">Add new book</a>

<h2>Filter by category</h2>
<form method="GET" action="{{ route('books.index') }}">
    <select name="category">
        <option value="">-- All Categories --</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}" @if($categoryId==$cat->id) selected @endif>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit">Filter</button>
</form>

<h2>Books</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    @foreach($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ number_format($book->price,2) }}</td>
        <td>
            {{ $book->stock }}
            @if($book->stock == 0) <span style="color:red">(Out of stock)</span> @endif
        </td>
        <td>{{ optional($book->category)->name ?? '-' }}</td>

        <td>
            <a href="{{ route('books.edit', $book) }}">Edit</a>

            <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Delete?')">Delete</button>
            </form>

            <!-- Borrow form (choose member) -->
            <form action="{{ route('borrow.store') }}" method="POST" style="display:inline;">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <br>
                <!-- For demo: choose first member or provide member select; simple approach: use member id 1 -->
                <select name="member_id" required>
                    <option value="">Select member</option>
                    @foreach(\App\Models\Member::all() as $member)
                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                    @endforeach
                </select>

                <button type="submit" @if($book->stock == 0) disabled @endif>Borrow</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<h2>Currently Borrowed (Not Returned)</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Book</th>
        <th>Member</th>
        <th>Borrowed At</th>
        <th>Action</th>
    </tr>
    @foreach(\App\Models\BorrwRecord::whereNull('return_date')->with(['book','member'])->get() as $rec)
    <tr>
        <td>{{ $rec->book->title }}</td>
        <td>{{ $rec->member->name }}</td>
        <td>{{ $rec->borrow_date }}</td>
        <td>
            <form action="{{ route('borrow.return', $rec->id) }}" method="POST">
                @csrf
                <button type="submit">Return</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<h2>Borrow History (Returned Books)</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Book</th>
        <th>Member</th>
        <th>Borrowed At</th>
        <th>Returned At</th>
    </tr>

    @foreach(\App\Models\BorrwRecord::whereNotNull('return_date')->with(['book','member'])->get() as $rec)
    <tr>
        <td>{{ $rec->book->title }}</td>
        <td>{{ $rec->member->name }}</td>
        <td>{{ $rec->borrow_date }}</td>
        <td>{{ $rec->return_date }}</td>
    </tr>
    @endforeach
</table>

@endsection