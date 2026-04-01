<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $fillable = [
        'user_id',
        'album_id',
        'trip_id',
        'title',
        'description',
        'photo_path',
        'thumbnail_path',
        'photo_date',
        'location',
        'sort_order'
    ];

    protected $casts = [
        'photo_date' => 'date',
    ];

    /**
     * Связь с пользователем
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Связь с альбомом
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * Связь с путешествием
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Получить URL фотографии
     */
    public function getPhotoUrlAttribute(): string
    {
        return asset('storage/' . $this->photo_path);
    }

    /**
     * Получить URL миниатюры
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path) {
            return asset('storage/' . $this->thumbnail_path);
        }
        return $this->photo_url;
    }

    /**
     * Форматированная дата съемки
     */
    public function getFormattedDateAttribute(): string
    {
        if ($this->photo_date) {
            return $this->photo_date->format('d.m.Y');
        }
        return $this->created_at->format('d.m.Y');
    }
}
