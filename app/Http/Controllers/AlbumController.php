<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Auth::user()->albums()
            ->with('trip')
            ->withCount('photos')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('albums.index', compact('albums'));
    }

    public function create()
    {
        $trips = Auth::user()->trips()->orderBy('start_date', 'desc')->get();
        return view('albums.create', compact('trips'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trip_id' => 'nullable|exists:trips,id',
            'is_public' => 'boolean',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('cover_photo')) {
            $path = $request->file('cover_photo')->store('albums/covers', 'public');
            $validated['cover_photo'] = $path;
        }

        $album = Album::create($validated);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Альбом создан!');
    }

    public function show(Album $album)
    {
        if (!$album->is_public && $album->user_id !== Auth::id()) {
            abort(403);
        }

        $album->load('photos', 'trip');

        return view('albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        $trips = Auth::user()->trips()->orderBy('start_date', 'desc')->get();

        return view('albums.edit', compact('album', 'trips'));
    }

    public function update(Request $request, Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trip_id' => 'nullable|exists:trips,id',
            'is_public' => 'boolean',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('cover_photo')) {
            if ($album->cover_photo) {
                Storage::disk('public')->delete($album->cover_photo);
            }
            $path = $request->file('cover_photo')->store('albums/covers', 'public');
            $validated['cover_photo'] = $path;
        }

        $album->update($validated);

        return redirect()->route('albums.show', $album)
            ->with('success', 'Альбом обновлен!');
    }

    public function destroy(Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        foreach ($album->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
            if ($photo->thumbnail_path) {
                Storage::disk('public')->delete($photo->thumbnail_path);
            }
            $photo->delete();
        }

        if ($album->cover_photo) {
            Storage::disk('public')->delete($album->cover_photo);
        }

        $album->delete();

        return redirect()->route('albums.index')
            ->with('success', 'Альбом удален');
    }
}
