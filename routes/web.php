<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use Illuminate\Support\Facades\Route;


Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::resource('books', BookController::class)->except(['index']);
// index already assigned to '/', but you may want Route::resource fully if desired

// Borrowing routes
Route::post('/borrow', [BorrowController::class, 'borrow'])->name('borrow.store');
Route::post('/return/{id}', [BorrowController::class, 'return'])->name('borrow.return');
