<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Главная страница — список книг
Route::get('/', [BookController::class, 'index'])->name('home');

// Полный набор CRUD-маршрутов для книг
Route::get('/books/{book}/modal', [BookController::class, 'modal'])
    ->name('books.show.modal');

Route::resource('books', BookController::class);

