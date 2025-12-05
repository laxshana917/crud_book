<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCate;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        //  category filter
        $categoryId = $request->query('category');

        $categories = BookCate::all();

        $books = Book::with('category')
            ->when($categoryId, fn($q) => $q->where('book_category_id', $categoryId))
            ->get();

        return view('books.index', compact('books', 'categories', 'categoryId'));
    }

    public function create()
    {
        $categories = BookCate::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validation rules
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'book_category_id' => 'nullable|exists:book_cates,id',
        ]);

        Book::create($request->only(['title', 'author', 'price', 'stock', 'book_category_id']));

        return redirect()->route('books.index')->with('success', 'Book added.');
    }

    public function edit(Book $book)
    {
        $categories = BookCate::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer|min:0',
            'book_category_id' => 'nullable|exists:book_cates,id',
        ]);

        $book->update($request->only(['title', 'author', 'price', 'stock', 'book_category_id']));

        return redirect()->route('books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
