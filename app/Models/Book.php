<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'type',
        'slug',
        'cover_path',
        'short_description',
        'full_description',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'date',
    ];

    // === Мутатор для даты (set...) ===
    public function setPublishedAtAttribute($value): void
    {
        if (empty($value)) {
            $this->attributes['published_at'] = null;
            return;
        }

        // ожидаем строку вида "2020-05-01" или "01.05.2020"
        $this->attributes['published_at'] = Carbon::parse($value);
    }

    // === Аксессор для красивого формата (get...) ===
    public function getPublishedAtFormattedAttribute(): ?string
    {
        return $this->published_at?->format('d.m.Y');
    }

    // Можно добавить удобный URL
    public function getRouteKeyName(): string
    {
        return 'slug'; // тогда /books/ice-fire вместо /books/1
    }
}
