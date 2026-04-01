<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'destination',
        'country',
        'city',
        'start_date',
        'end_date',
        'description',
        'packing_list',
        'places_to_visit',
        'category',
        'budget',
        'accommodation',
        'notes',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'packing_list' => 'array',
        'places_to_visit' => 'array',
    ];

    /**
     * Связь с пользователем
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Аксессор для получения длительности поездки
     */
    public function getDurationAttribute(): string
    {
        $days = $this->start_date->diffInDays($this->end_date);
        return $days . ' ' . $this->getDaysDeclension($days);
    }

    /**
     * Склонение слова "день"
     */
    private function getDaysDeclension(int $days): string
    {
        if ($days % 10 == 1 && $days % 100 != 11) {
            return 'день';
        } elseif ($days % 10 >= 2 && $days % 10 <= 4 && ($days % 100 < 10 || $days % 100 >= 20)) {
            return 'дня';
        } else {
            return 'дней';
        }
    }

    /**
     * Безопасное получение списка мест для посещения
     */
    public function getPlacesArrayAttribute(): array
    {
        $places = $this->places_to_visit;

        if (is_string($places)) {
            $places = json_decode($places, true);
        }

        return is_array($places) ? $places : [];
    }

    /**
     * Безопасное получение списка вещей
     */
    public function getPackingArrayAttribute(): array
    {
        $packing = $this->packing_list;

        if (is_string($packing)) {
            $packing = json_decode($packing, true);
        }

        return is_array($packing) ? $packing : [];
    }

           /**
     * Связь с альбомами
     */
    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    /**
     * Связь с фотографиями
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

}
