@extends('layout.main')

@section('title')
    Фотоальбомы - {{ $trip->title }} - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 px-8 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('trips.show', $trip) }}" class="text-white/80 hover:text-white">
                                ← Назад
                            </a>
                            <h1 class="text-2xl font-bold text-white">
                                📸 Фотоальбомы: {{ $trip->title }}
                            </h1>
                        </div>
                        <p class="text-amber-100 mt-1">Все воспоминания о путешествии</p>
                    </div>
                    <a href="{{ route('albums.create', $trip) }}"
                       class="px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all font-medium">
                        + Новый альбом
                    </a>
                </div>
            </div>

            <div class="p-8">
                @if($albums->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($albums as $album)
                            <a href="{{ route('albums.show', [$trip, $album]) }}"
                               class="group bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-xl transition-all hover:border-amber-300">
                                <div class="aspect-video bg-gray-200 relative">
                                    <img src="{{ $album->cover_url }}"
                                         alt="{{ $album->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute bottom-3 right-3 bg-black/60 text-white text-sm px-2 py-1 rounded-full">
                                        📷 {{ $album->photos_count }} {{ trans_choice('фото|фотографии|фотографий', $album->photos_count) }}
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-gray-800 text-lg group-hover:text-amber-600 transition-colors">
                                        {{ $album->title }}
                                    </h3>
                                    @if($album->description)
                                        <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $album->description }}</p>
                                    @endif
                                    <p class="text-xs text-gray-400 mt-2">
                                        {{ $album->created_at->format('d.m.Y') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="text-8xl mb-4">📸</div>
                        <p class="text-gray-500 text-lg mb-4">У этого путешествия пока нет альбомов</p>
                        <a href="{{ route('albums.create', $trip) }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all">
                            <span>➕</span>
                            <span>Создать первый альбом</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
