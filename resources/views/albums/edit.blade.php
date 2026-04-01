@extends('layout.main')

@section('title')
    Редактирование - {{ $album->title }}
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 px-8 py-6">
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    ✏️ Редактирование альбома
                </h1>
                <p class="text-amber-100 mt-1">Измените информацию об альбоме</p>
            </div>

            <form method="POST" action="{{ route('albums.update', $album) }}" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Название альбома *</label>
                        <input type="text" name="title" required
                               value="{{ old('title', $album->title) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                        @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Описание</label>
                        <textarea name="description" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">{{ old('description', $album->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Связать с путешествием</label>
                            <select name="trip_id" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                                <option value="">Не привязывать</option>
                                @foreach($trips as $trip)
                                    <option value="{{ $trip->id }}" {{ old('trip_id', $album->trip_id) == $trip->id ? 'selected' : '' }}>
                                        ✈️ {{ $trip->title }} ({{ $trip->city }}, {{ $trip->start_date->format('d.m.Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Местоположение</label>
                            <input type="text" name="location"
                                   value="{{ old('location', $album->location) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Дата съемки</label>
                            <input type="date" name="date_taken"
                                   value="{{ old('date_taken', $album->date_taken ? $album->date_taken->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Новая обложка</label>
                            <input type="file" name="cover_image" accept="image/*"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500">
                            @if($album->cover_image)
                                <p class="text-xs text-gray-500 mt-1">Текущая обложка: {{ basename($album->cover_image) }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_public" value="1" {{ old('is_public', $album->is_public) ? 'checked' : '' }}
                                   class="w-5 h-5 text-amber-500 rounded focus:ring-amber-500">
                            <span class="text-gray-700">Сделать альбом публичным</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-4 mt-8 pt-6 border-t border-gray-200">
                    <button type="submit"
                            class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all font-bold">
                        💾 Сохранить изменения
                    </button>
                    <a href="{{ route('albums.show', $album) }}"
                       class="px-6 py-3 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-all font-bold text-center">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
