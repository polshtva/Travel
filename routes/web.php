<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Route;

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ (НЕ ТРЕБУЮТ АВТОРИЗАЦИИ) ====================

// Главная страница (авторизация)
Route::get('/', [AuthController::class, 'index'])->name('login');

// Обработка входа
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post');

// Страница регистрации
Route::get('reg', [AuthController::class, 'registeration'])->name('register');

// Обработка регистрации
Route::post('post-reg', [AuthController::class, 'postRegisteration'])->name('register.post');

// ==================== ЗАЩИЩЕННЫЕ МАРШРУТЫ (ТРЕБУЮТ АВТОРИЗАЦИЮ) ====================

Route::middleware(['auth'])->group(function () {

    // Дашборд (личный кабинет)
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Выход из системы
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // ==================== МАРШРУТЫ ДЛЯ ПУТЕШЕСТВИЙ ====================
    // Все CRUD операции для путешествий
    Route::resource('trips', TripController::class);

    // ==================== МАРШРУТЫ ДЛЯ АЛЬБОМОВ (ВЛОЖЕННЫЕ) ====================
    // Альбомы привязаны к конкретному путешествию

        Route::middleware(['auth'])->group(function () {
            Route::get('/dashboard', function () {
                return view('auth.dashboard');
            })->name('dashboard');

            Route::resource('trips', TripController::class);
            Route::resource('albums', AlbumController::class);

            Route::post('albums/{album}/photos', [PhotoController::class, 'store'])->name('photos.store');
            Route::delete('photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
        });

});
