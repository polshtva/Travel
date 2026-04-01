@extends('layout.main')

@section('title', 'Создать альбом')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden p-8">
            <h1 class="text-2xl font-bold mb-6">📸 Создать альбом</h1>

            <form method="POST" action="{{ route('albums.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2">Название *</label>
                    <input type="text" name="title" class="w-full px-4 py-2 border rounded-xl" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Описание</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-xl"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Связать с путешествием</label>
                    <select name="trip_id" class="w-full px-4 py-2 border rounded-xl">
                        <option value="">Не привязывать</option>
                        @foreach($trips as $trip)  {{-- ← ИСПРАВЛЕНО: $trips, а не $trip --}}
                            <option value="{{ $trip->id }}">✈️ {{ $trip->title }} ({{ $trip->city }}, {{ $trip->start_date->format('d.m.Y') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Обложка</label>
                    <input type="file" name="cover_photo" class="w-full px-4 py-2 border rounded-xl">
                </div>

                <div class="mb-4">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_public" value="1">
                        <span>Сделать альбом публичным</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl">
                    ✨ Создать альбом
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
