<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    /**
     * Показать список альбомов путешествия
     */
    public function index(Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403);
        }

        $albums = $trip->albums()->orderBy('created_at', 'desc')->get();
        return view('albums.index', compact('trip', 'albums'));
    }

    /**
     * Показать форму создания альбома
     */
    public function create(Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403);
        }

        return view('albums.create', compact('trip'));
    }

    /**
     * Сохранить новый альбом
     */
    public function store(Request $request, Trip $trip)
    {
        if ($trip->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['trip_id'] = $trip->id;

        // Обработка обложки
        if ($request->hasFile('cover_photo')) {
            $path = $request->file('cover_photo')->store('albums/covers', 'public');
            $validated['cover_photo'] = $path;
        }

        $album = Album::create($validated);

        return redirect()->route('albums.show', [$trip, $album])
            ->with('success', 'Альбом успешно создан!');
    }

    /**
     * Показать альбом
     */
    public function show(Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        $photos = $album->photos()->orderBy('sort_order')->get();
        return view('albums.show', compact('trip', 'album', 'photos'));
    }

    /**
     * Показать форму редактирования альбома
     */
    public function edit(Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        return view('albums.edit', compact('trip', 'album'));
    }

    /**
     * Обновить альбом
     */
    public function update(Request $request, Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Обработка новой обложки
        if ($request->hasFile('cover_photo')) {
            // Удаляем старую обложку
            if ($album->cover_photo) {
                Storage::disk('public')->delete($album->cover_photo);
            }
            $path = $request->file('cover_photo')->store('albums/covers', 'public');
            $validated['cover_photo'] = $path;
        }

        $album->update($validated);

        return redirect()->route('albums.show', [$trip, $album])
            ->with('success', 'Альбом обновлен!');
    }

    /**
     * Удалить альбом
     */
    public function destroy(Trip $trip, Album $album)
    {
        if ($trip->user_id !== Auth::id() || $album->trip_id !== $trip->id) {
            abort(403);
        }

        // Удаляем все фотографии альбома
        foreach ($album->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
            if ($photo->thumbnail_path) {
                Storage::disk('public')->delete($photo->thumbnail_path);
            }
            $photo->delete();
        }

        // Удаляем обложку
        if ($album->cover_photo) {
            Storage::disk('public')->delete($album->cover_photo);
        }

        $album->delete();

        return redirect()->route('trips.show', $trip)
            ->with('success', 'Альбом удален!');
    }
}
