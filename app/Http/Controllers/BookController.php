<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image; // если будешь использовать Intervention

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::orderBy('id')->get();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $book = new Book(); // чтобы форма могла использовать те же имена полей

        return view('books.form', [
            'book' => $book,
            'mode' => 'create',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|string|max:50',
            'slug'              => 'required|string|max:255|unique:books,slug',
            'short_description' => 'required|string',
            'full_description'  => 'required|string',
            'published_at'      => 'nullable|date',
            'cover'             => 'required|image|max:2048',
        ]);

        // Сохраняем картинку
        $path = $request->file('cover')->store('covers', 'public');
        $data['cover_path'] = $path;
        unset($data['cover']);

        Book::create($data);

        return redirect()
            ->route('books.index')
            ->with('status', 'Книга успешно добавлена!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        return view('books.form', [
            'book' => $book,
            'mode' => 'edit',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|string|max:50',
            'slug'              => 'required|string|max:255|unique:books,slug,' . $book->id,
            'short_description' => 'required|string',
            'full_description'  => 'required|string',
            'published_at'      => 'nullable|date',
            'cover'             => 'nullable|image|max:2048',
        ]);

        // Если загружена новая обложка
        if ($request->hasFile('cover')) {

            // Удаляем старую
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }

            $path = $request->file('cover')->store('covers', 'public');
            $data['cover_path'] = $path;
        }

        unset($data['cover']);

        $book->update($data);

        return redirect()->route('books.index')
            ->with('status', 'Книга обновлена');
    }

    public function modal(Book $book)
    {
        return view('books.partials.modal_body', compact('book'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete(); // Soft delete

        return redirect()->route('books.index')
            ->with('status', 'Книга удалена');
    }
}
