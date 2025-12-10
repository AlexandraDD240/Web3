<h3 class="d-none">{{ $book->title }}</h3>

<div class="book-details">
    <p><strong>Тип:</strong> {{ $book->type }}</p>

    <p><strong>Описание:</strong></p>
    <p>{!! nl2br(e($book->full_description)) !!}</p>

    @if($book->published_at)
        <p class="text-muted">
            Опубликовано: {{ $book->published_at->format('d.m.Y') }}
        </p>
    @endif
</div>
