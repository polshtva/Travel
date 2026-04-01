<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    protected $fillable = [
        'user_id',
        'trip_id',
        'title',
        'description',
        'cover_photo'
    ];

    /**
     * Связь с пользователем 1:1
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Связь с путешествием 1:1???
     */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * Связь с фотографиями 1:m
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order');
    }

    /**
     * Получить количество фотографий в альбоме
     */
    public function getPhotosCountAttribute(): int
    {
        return $this->photos()->count();
    }

    /**
     * Получить URL обложки
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_photo) {
            return asset('storage/' . $this->cover_photo);
        }

        // Если нет обложки, берем первую фотографию
        $firstPhoto = $this->photos()->first();
        if ($firstPhoto) {
            return asset('storage/' . $firstPhoto->thumbnail_path ?? $firstPhoto->photo_path);
        }

        return asset('images/default-album.jpg');
    }
}
