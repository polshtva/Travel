@extends('layout.main')

@section('title')
    {{ $trip->title }} - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="px-8 py-6
                @if($trip->status == 'planning') bg-gradient-to-r from-yellow-400 to-orange-500
                @elseif($trip->status == 'active') bg-gradient-to-r from-green-400 to-emerald-500
                @elseif($trip->status == 'completed') bg-gradient-to-r from-blue-400 to-indigo-500
                @else bg-gradient-to-r from-gray-400 to-gray-500 @endif">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <h1 class="text-3xl font-bold text-white">{{ $trip->title }}</h1>
                            <span class="px-3 py-1 bg-white/20 rounded-full text-white text-sm backdrop-blur-sm">
                                @if($trip->status == 'planning') 📅 Планируется
                                @elseif($trip->status == 'active') 🚀 В пути
                                @elseif($trip->status == 'completed') ✅ Завершено
                                @else ❌ Отменено @endif
                            </span>
                        </div>
                        <p class="text-white/90 text-lg">
                            📍 {{ $trip->city }}, {{ $trip->country }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('trips.edit', $trip) }}"
                           class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all">
                            ✏️ Редактировать
                        </a>
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all">
                            ← Назад
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-sm text-gray-500 mb-1">📅 Даты поездки</div>
                        <div class="font-medium text-gray-800">
                            {{ $trip->start_date->format('d.m.Y') }} — {{ $trip->end_date->format('d.m.Y') }}
                        </div>
                        <div class="text-sm text-gray-500 mt-1">
                            Длительность: {{ $trip->duration }}
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-sm text-gray-500 mb-1">🏷️ Категория</div>
                        <div class="font-medium text-gray-800">
                            @if($trip->category == 'relax') 🏖️ Отдых и релакс
                            @elseif($trip->category == 'adventure') ⛰️ Приключения
                            @elseif($trip->category == 'business') 💼 Бизнес поездка
                            @elseif($trip->category == 'romance') 💕 Романтическое
                            @else 👨‍👩‍👧‍👦 Семейное @endif
                        </div>
                    </div>

                    @if($trip->budget)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-sm text-gray-500 mb-1">💰 Бюджет</div>
                        <div class="font-medium text-gray-800">{{ $trip->budget }}</div>
                    </div>
                    @endif

                    @if($trip->accommodation)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="text-sm text-gray-500 mb-1">🏨 Проживание</div>
                        <div class="font-medium text-gray-800">{{ $trip->accommodation }}</div>
                    </div>
                    @endif
                </div>

                @if(count($trip->places_array) > 0)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📍 Куда хотим сходить
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($trip->places_array as $place)
                            <div class="bg-amber-50 rounded-lg p-3 flex items-center gap-2">
                                <span class="text-xl">📍</span>
                                <span class="text-gray-700">{{ $place }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if(count($trip->packing_array) > 0)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        🎒 Что взять с собой
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($trip->packing_array as $item)
                            <div class="bg-blue-50 rounded-lg p-3 flex items-center gap-2">
                                <span class="text-xl">✅</span>
                                <span class="text-gray-700">{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($trip->description)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📝 Описание и планы
                    </h2>
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $trip->description }}</p>
                    </div>
                </div>
                @endif

                @if($trip->notes)
                <div class="mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        📔 Дополнительные заметки
                    </h2>
                    <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $trip->notes }}</p>
                    </div>
                </div>
                @endif

                <!-- Фотоальбомы -->
                <div class="mb-8 p-4 bg-gray-50/50 rounded-2xl">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            📸 Фотоальбомы
                        </h2>
                        <div class="flex gap-3">
                            <a href="{{ route('albums.create', ['trip_id' => $trip->id]) }}"
                               class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-2 rounded-xl text-sm hover:from-amber-600 hover:to-orange-600 transition-all">
                                + Новый альбом
                            </a>
                            @if($trip->albums->count() > 0)
                                <a href="{{ route('albums.index') }}"
                                   class="text-amber-600 hover:text-amber-700 text-sm font-medium px-4 py-2 border border-amber-200 rounded-xl hover:bg-amber-50 transition-all">
                                    Все альбомы →
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($trip->albums->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($trip->albums->take(3) as $album)
                                <a href="{{ route('albums.show', $album) }}"
                                   class="group bg-white rounded-xl overflow-hidden hover:shadow-lg transition-all border border-gray-200 hover:border-amber-300">
                                    <div class="aspect-square bg-gray-200 relative">
                                        <img src="{{ $album->cover_url }}"
                                             alt="{{ $album->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        <div class="absolute bottom-2 right-2 bg-black/60 text-white text-xs px-2 py-1 rounded-full">
                                            📷 {{ $album->photos_count }}
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        <h3 class="font-medium text-gray-800 group-hover:text-amber-600 transition-colors">
                                            {{ $album->title }}
                                        </h3>
                                        @if($album->description)
                                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $album->description }}</p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if($trip->albums->count() > 3)
                            <div class="mt-4 text-center">
                                <a href="{{ route('albums.index') }}"
                                   class="text-amber-600 hover:text-amber-700 text-sm">
                                    Показать все {{ $trip->albums->count() }} альбомов →
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8 bg-white rounded-xl">
                            <div class="text-5xl mb-3">📸</div>
                            <p class="text-gray-500 mb-3">У этого путешествия пока нет фотоальбомов</p>
                            <a href="{{ route('albums.create', ['trip_id' => $trip->id]) }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all">
                                Создать первый альбом
                            </a>
                        </div>
                    @endif
                </div>

                <div class="flex gap-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('trips.edit', $trip) }}"
                       class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all">
                        ✏️ Редактировать
                    </a>
                    <button type="button"
                            onclick="confirmDelete()"
                            class="px-6 py-2.5 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-all">
                        🗑️ Удалить
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" action="{{ route('trips.destroy', $trip) }}" class="hidden">
    @csrf
    @method('DELETE')
</form>

<script>
function confirmDelete() {
    if (confirm('Вы уверены, что хотите удалить путешествие "{{ $trip->title }}"?')) {
        document.getElementById('deleteForm').submit();
    }
}
</script>
@endsection
