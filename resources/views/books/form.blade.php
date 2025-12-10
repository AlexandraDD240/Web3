@extends('layouts.app')

@section('title', $mode === 'create' ? 'Добавить книгу' : 'Редактировать книгу')

@section('content')
<div class="container py-4">
  <h1 class="mb-4">
    {{ $mode === 'create' ? 'Добавление книги' : 'Редактирование книги' }}
  </h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form
    action="{{ $mode === 'create' ? route('books.store') : route('books.update', $book) }}"
    method="POST"
    enctype="multipart/form-data"
    class="row g-3"
  >
    @csrf
    @if($mode === 'edit')
      @method('PUT')
    @endif

    <div class="col-md-6">
      <label class="form-label">Название</label>
      <input
        type="text"
        name="title"
        class="form-control"
        required
        value="{{ old('title', $book->title) }}"
      >
    </div>

    <div class="col-md-3">
      <label class="form-label">Тип</label>
      <input
        type="text"
        name="type"
        class="form-control"
        required
        value="{{ old('type', $book->type) }}"
      >
    </div>

    <div class="col-md-3">
      <label class="form-label">Slug (URL)</label>
      <input
        type="text"
        name="slug"
        class="form-control"
        required
        pattern="[a-z0-9\-]+"
        title="Только латинские буквы, цифры и тире"
        value="{{ old('slug', $book->slug) }}"
      >
    </div>

    <div class="col-md-4">
      <label class="form-label">Дата публикации</label>
      <input
        type="date"
        name="published_at"
        class="form-control"
        value="{{ old('published_at', optional($book->published_at)->format('Y-m-d')) }}"
      >
    </div>

    <div class="col-12">
      <label class="form-label">Краткое описание</label>
      <textarea
        name="short_description"
        class="form-control"
        rows="3"
        required
      >{{ old('short_description', $book->short_description) }}</textarea>
    </div>

    <div class="col-12">
      <label class="form-label">Полное описание</label>
      <textarea
        name="full_description"
        class="form-control"
        rows="6"
        required
      >{{ old('full_description', $book->full_description) }}</textarea>
    </div>

    <div class="col-md-6">
      <label class="form-label">Обложка</label>
        <input
            type="file"
            name="cover"
            class="form-control"
            @if($mode === 'create') required @endif
            accept="image/*"
       />

      @if($mode === 'edit' && $book->cover_path)
        <small class="text-muted d-block mt-1">
          Текущая: <img src="{{ asset('storage/'.$book->cover_path) }}" alt="" style="height:60px;">
        </small>
      @endif
    </div>

    <div class="col-12 d-flex gap-2">
      <button type="submit" class="btn btn-primary">
        {{ $mode === 'create' ? 'Создать' : 'Сохранить' }}
      </button>
      <a href="{{ route('books.index') }}" class="btn btn-secondary">Отмена</a>
    </div>
  </form>
</div>
@endsection
