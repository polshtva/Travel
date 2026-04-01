<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

// get запрос открытия станицы с авторизации
Route::get('/', [AuthController::class, 'index'])->name("login");

Route::post("post-login", [AuthController::class, 'postLogin'])->name('login.post');

Route::get('reg',  [AuthController::class, 'registeration'])->name("register");

 Route::post('post-reg',  [AuthController::class, 'postRegisteration'])->name("register.post");

 Route::get('dashboard', [AuthController::class, 'dashboard'])->name("dashboard");

Route::post('logout', [AuthController::class, 'logout'])->name("logout");

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('auth.dashboard');
    })->name('dashboard');

    // Маршруты для путешествий
    Route::resource('trips', TripController::class);
});
Route::resource('trips', TripController::class);

  // Маршруты для альбомов (вложенные в путешествия)
    Route::prefix('trips/{trip}')->group(function () {
        Route::resource('albums', AlbumController::class);

        // Маршруты для фото (вложенные в альбомы)
        Route::prefix('albums/{album}')->group(function () {
            Route::resource('photos', PhotoController::class)->except(['index', 'show']);
            Route::get('photos/create', [PhotoController::class, 'create'])->name('photos.create');
        });
    });
