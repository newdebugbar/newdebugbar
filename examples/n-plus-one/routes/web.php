<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books/before');

Route::get('/books/before', function () {
    $books = Book::query()->orderBy('id')->get();

    return view('books', compact('books'));
});

Route::get('/books/after', function () {
    $books = Book::query()->with('author')->orderBy('id')->get();

    return view('books', compact('books'));
});
