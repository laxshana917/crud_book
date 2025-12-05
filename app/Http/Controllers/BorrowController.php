<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrwRecord;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    // issue a book
    public function borrow(Request $request)
    {
        // expects member_id and book_id from form
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock < 1) {
            return back()->with('error', 'Book out of stock.');
        }

        // reduce stock
        $book->decrement('stock');

        $record = BorrwRecord::create([
            'member_id' => $request->member_id,
            'book_id' => $book->id,
            'borrow_date' => now(),
        ]);

        return back()->with('success', 'Book issued.');
    }

    // return a book
    public function return(Request $request, $id)
    {
        $record = BorrwRecord::findOrFail($id);

        if ($record->return_date) {
            return back()->with('error', 'This book is already returned.');
        }

        $book = $record->book;
        $book->increment('stock');

        $record->update(['return_date' => now()]);

        return back()->with('success', 'Book returned.');
    }
}
