<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PhotoController extends Controller
{
    /**
     * Показать форму загрузки фото
     */
    public function create(Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        return view('photos.create', compact('trip', 'album'));
    }

    /**
     * Загрузить фото
     */
    public function store(Request $request, Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        $validated = $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'photo_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ]);

        $uploadedPhotos = [];

        foreach ($request->file('photos') as $index => $photo) {
            // Оригинальное фото
            $originalPath = $photo->store('photos/original', 'public');

            // Создаем миниатюру
            $thumbnailPath = 'photos/thumbnails/' . basename($originalPath);
            $thumbnail = Image::make($photo)
                ->fit(300, 300)
                ->encode('jpg', 80);
            Storage::disk('public')->put($thumbnailPath, $thumbnail);

            // Сохраняем в базу
            $photoModel = Photo::create([
                'user_id' => Auth::id(),
                'album_id' => $album->id,
                'trip_id' => $trip->id,
                'title' => $request->title ?? 'Фото ' . ($index + 1),
                'description' => $request->description,
                'photo_path' => $originalPath,
                'thumbnail_path' => $thumbnailPath,
                'photo_date' => $request->photo_date,
                'location' => $request->location,
                'sort_order' => $album->photos()->count() + $index,
            ]);

            $uploadedPhotos[] = $photoModel;
        }

        // Если это первое фото в альбоме и нет обложки, устанавливаем его как обложку
        if ($album->photos()->count() == count($uploadedPhotos) && !$album->cover_photo) {
            $album->cover_photo = $uploadedPhotos[0]->thumbnail_path;
            $album->save();
        }

        return redirect()->route('albums.show', [$trip, $album])
            ->with('success', 'Фотографии загружены!');
    }

    /**
     * Редактировать фото
     */
    public function edit(Trip $trip, Album $album, Photo $photo)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id || $photo->album_id !== $album->id) {
            abort(403);
        }

        return view('photos.edit', compact('trip', 'album', 'photo'));
    }

    /**
     * Обновить фото
     */
    public function update(Request $request, Trip $trip, Album $album, Photo $photo)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id || $photo->album_id !== $album->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'photo_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ]);

        $photo->update($validated);

        return redirect()->route('albums.show', [$trip, $album])
            ->with('success', 'Информация о фото обновлена!');
    }

    /**
     * Удалить фото
     */
    public function destroy(Trip $trip, Album $album, Photo $photo)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id || $photo->album_id !== $album->id) {
            abort(403);
        }

        // Удаляем файлы
        Storage::disk('public')->delete($photo->photo_path);
        if ($photo->thumbnail_path) {
            Storage::disk('public')->delete($photo->thumbnail_path);
        }

        $photo->delete();

        // Если это была обложка, устанавливаем новую
        if ($album->cover_photo == $photo->thumbnail_path) {
            $newCover = $album->photos()->first();
            $album->cover_photo = $newCover ? $newCover->thumbnail_path : null;
            $album->save();
        }

        return redirect()->route('albums.show', [$trip, $album])
            ->with('success', 'Фото удалено!');
    }
}
