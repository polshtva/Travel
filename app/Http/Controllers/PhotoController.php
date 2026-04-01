<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PhotoController extends Controller
{
    public function store(Request $request, Album $album)
    {
        if ($album->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $uploadedPhotos = [];
        $manager = new ImageManager(new Driver());

        foreach ($request->file('photos') as $file) {
            // Сохраняем оригинал
            $originalPath = $file->store('albums/' . $album->id . '/originals', 'public');
            $originalFullPath = Storage::disk('public')->path($originalPath);

            // Создаем миниатюру
            $thumbnailName = uniqid() . '.jpg';
            $thumbnailPath = 'albums/' . $album->id . '/thumbnails/' . $thumbnailName;
            $thumbnailFullPath = Storage::disk('public')->path($thumbnailPath);

            if (!file_exists(dirname($thumbnailFullPath))) {
                mkdir(dirname($thumbnailFullPath), 0755, true);
            }

            try {
                $image = $manager->read($originalFullPath);
                $image->cover(300, 300);
                $image->save($thumbnailFullPath, 80);
            } catch (\Exception $e) {
                $thumbnailPath = $originalPath;
            }

            // Создаем запись в БД
            $photo = Photo::create([
                'album_id' => $album->id,
                'user_id' => Auth::id(),
                'trip_id' => $album->trip_id,
                'photo_path' => $originalPath,
                'thumbnail_path' => $thumbnailPath,
                'sort_order' => $album->photos()->count()
            ]);

            $uploadedPhotos[] = $photo;
        }

        // Если это первое фото, делаем его обложкой
        if ($album->photos()->count() == count($uploadedPhotos) && !$album->cover_photo) {
            $album->update(['cover_photo' => $uploadedPhotos[0]->thumbnail_path]);
        }

        return response()->json(['success' => true, 'photos' => $uploadedPhotos]);
    }

    public function destroy(Photo $photo)
    {
        if ($photo->album->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($photo->photo_path);
        if ($photo->thumbnail_path && $photo->thumbnail_path !== $photo->photo_path) {
            Storage::disk('public')->delete($photo->thumbnail_path);
        }

        $photo->delete();

        return response()->json(['success' => true]);
    }
}
