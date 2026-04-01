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
        'photo_path',      // ← у вас photo_path
        'thumbnail_path',
        'photo_date',      // ← у вас photo_date
        'location',
        'sort_order'
    ];

    protected $casts = [
        'photo_date' => 'date',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->photo_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path) {
            return asset('storage/' . $this->thumbnail_path);
        }
        return $this->image_url;
    }
}
