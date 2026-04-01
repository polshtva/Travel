@extends('layout.main')

@section('title')
    Создать альбом - {{ $trip->title }} - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 px-8 py-6">
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    📸 Новый фотоальбом
                </h1>
                <p class="text-amber-100 mt-1">Создайте альбом для путешествия "{{ $trip->title }}"</p>
            </div>

            <form method="POST" action="{{ route('albums.store', $trip) }}" enctype="multipart/form-data" class="p-8">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Название альбома *</label>
                    <input type="text" name="title" required
                           value="{{ old('title') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                           placeholder="Например: Пляжный отдых">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Описание</label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500"
                              placeholder="Расскажите об этом альбоме...">{{ old('description') }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Обложка альбома</label>
                    <input type="file" name="cover_photo" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                    <p class="text-xs text-gray-500 mt-1">Рекомендуемый размер: 1200x800px. Максимум 5MB</p>
                    @error('cover_photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all font-bold">
                        ✨ Создать альбом
                    </button>
                    <a href="{{ route('trips.show', $trip) }}"
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-bold text-center">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
