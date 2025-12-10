@extends('layouts.app')

@section('content')
    <h1 class="page-title mb-4">Популярное</h1>

    <div class="row g-4 books-row">
        @foreach($books as $book)
            <div class="col-12 col-sm-6 col-lg-4 col-xxxl-3">
                <article class="card book-card h-100">
                    <div class="book-cover-wrap">
                        <img
                            src="{{ asset('storage/' . $book->cover_path) }}"
                            class="card-img-top img-fluid"
                            alt="{{ $book->title }}. Обложка"
                        >
                        <span class="badge book-type-badge">
                            {{ ucfirst($book->type) }}
                        </span>
                    </div>

                    <div class="card-body">
                        <h3 class="card-title book-title">{{ $book->title }}</h3>
                        <p class="card-text book-text">
                            {{ $book->short_description }}
                        </p>

                        {{-- Кнопка модалки: грузим show через AJAX --}}
                        <a
                            href="{{ route('books.show', $book) }}"
                            class="btn btn-outline-primary btn-sm mt-2"
                            data-modal-url="{{ route('books.show', $book) }}"
                            data-bs-toggle="modal"
                            data-bs-target="#bookModal"
                        >
                            Подробнее
                        </a>

                        <div class="mt-3 d-flex gap-2 flex-wrap">
                            <a href="{{ route('books.edit', $book) }}"
                                class="btn btn-edit btn-sm">
                                    Редактировать
                            </a>

                            <form action="{{ route('books.destroy', $book) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-delete btn-sm"
                                    onclick="return confirm('Удалить книгу?')">
                                        Удалить
                                </button>
                            </form>

                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
