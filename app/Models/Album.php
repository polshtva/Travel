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
        'cover_photo',  // ← у вас cover_photo, а не cover_image
        'is_public'     // добавьте это поле в миграцию
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order');
    }

    public function getPhotosCountAttribute(): int
    {
        return $this->photos()->count();
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_photo) {
            return asset('storage/' . $this->cover_photo);
        }

        $firstPhoto = $this->photos()->first();
        if ($firstPhoto) {
            return asset('storage/' . ($firstPhoto->thumbnail_path ?: $firstPhoto->photo_path));
        }

        return 'https://via.placeholder.com/300x200?text=No+Photo';
    }
}
