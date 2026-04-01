@extends('layout.main')

@section('title')
    Личный кабинет - Travel Notes
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-sky-400 via-amber-100 to-orange-200 py-12 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- ==================== ПРОФИЛЬ ПОЛЬЗОВАТЕЛЯ ==================== -->
        <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl overflow-hidden mb-8">
            <div class="h-32 bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400 relative">
                <div class="absolute -bottom-12 left-8">
                    <div class="w-24 h-24 bg-white rounded-2xl shadow-lg flex items-center justify-center text-4xl border-4 border-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            <div class="pt-16 pb-8 px-8">
                <div class="flex justify-between items-start flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">
                            {{ Auth::user()->name }}
                        </h1>
                        <p class="text-gray-500 mt-1 flex items-center gap-2">
                            📧 {{ Auth::user()->email }}
                        </p>
                        <p class="text-sm text-gray-400 mt-2">
                            Участник с {{ Auth::user()->created_at->format('d.m.Y') }}
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="#" class="px-5 py-2.5 bg-white border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-amber-300 transition-all font-medium flex items-center gap-2">
                            ⚙️ Настройки
                        </a>
                        <button type="button"
                                onclick="openLogoutModal()"
                                class="px-5 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transition-all font-medium flex items-center gap-2 shadow-md">
                            🚪 Выйти
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== FLASH СООБЩЕНИЯ ==================== -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl animate-slide-down">
                <div class="flex items-center gap-2 text-green-700">
                    <span class="text-xl">✅</span>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl animate-slide-down">
                <div class="flex items-center gap-2 text-red-700">
                    <span class="text-xl">⚠️</span>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- ==================== СТАТИСТИКА ==================== -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all text-center group cursor-pointer">
                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">✈️</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Trip::where('user_id', Auth::id())->count() }}</div>
                <div class="text-sm text-gray-500">Путешествий</div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all text-center group cursor-pointer">
                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🌍</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Trip::where('user_id', Auth::id())->distinct('country')->count('country') }}</div>
                <div class="text-sm text-gray-500">Стран</div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all text-center group cursor-pointer">
                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">📸</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Album::where('user_id', Auth::id())->count() }}</div>
                <div class="text-sm text-gray-500">Альбомов</div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all text-center group cursor-pointer">
                <div class="text-4xl mb-3 group-hover:scale-110 transition-transform">🖼️</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Photo::where('user_id', Auth::id())->count() }}</div>
                <div class="text-sm text-gray-500">Фотографий</div>
            </div>
        </div>

        <!-- ==================== ОСНОВНОЙ КОНТЕНТ ==================== -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- ========== ЛЕВАЯ КОЛОНКА - БЫСТРЫЕ ДЕЙСТВИЯ ========== -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 shadow-md sticky top-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                        🚀 Быстрые действия
                    </h2>
                    <div class="space-y-3">
                        <a href="{{ route('trips.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 transition-all group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">✈️</span>
                            <span class="font-medium text-gray-700 group-hover:text-amber-600">Новое путешествие</span>
                        </a>
                        <a href="{{ route('albums.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 transition-all group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">📸</span>
                            <span class="font-medium text-gray-700 group-hover:text-amber-600">Создать альбом</span>
                        </a>
                        <a href="#travel" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 transition-all group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">📍</span>
                            <span class="font-medium text-gray-700 group-hover:text-amber-600">Мои маршруты</span>
                        </a>
                        <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 transition-all group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">✏️</span>
                            <span class="font-medium text-gray-700 group-hover:text-amber-600">Редактировать профиль</span>
                        </a>
                    </div>


                </div>
            </div>

            <!-- ========== ПРАВАЯ КОЛОНКА - ПУТЕШЕСТВИЯ И АЛЬБОМЫ ========== -->
            <div class="lg:col-span-2 space-y-6" id="travel">
                <!-- БЛОК: МОИ ПУТЕШЕСТВИЯ -->
                <div class="bg-white rounded-2xl p-6 shadow-md">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            ✈️ Мои путешествия
                        </h2>
                        <a href="{{ route('trips.create') }}" class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-2 rounded-xl text-sm hover:from-amber-600 hover:to-orange-600 transition-all">
                            + Новое
                        </a>
                    </div>

                    @php
                        $trips = \App\Models\Trip::where('user_id', Auth::id())
                            ->orderBy('start_date', 'desc')
                            ->take(3)
                            ->get();
                    @endphp

                    @if($trips->count() > 0)
                        <div class="space-y-4">
                            @foreach($trips as $trip)
                                <a href="{{ route('trips.show', $trip) }}" class="block border border-gray-200 rounded-xl p-4 hover:shadow-md transition-all hover:border-amber-200">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <h3 class="font-bold text-gray-800 text-lg">{{ $trip->title }}</h3>
                                                <span class="px-2 py-1 text-xs rounded-full
                                                    @if($trip->status == 'planning') bg-yellow-100 text-yellow-800
                                                    @elseif($trip->status == 'active') bg-green-100 text-green-800
                                                    @elseif($trip->status == 'completed') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ $trip->status == 'planning' ? '📅 Планируется' : ($trip->status == 'active' ? '🚀 В пути' : ($trip->status == 'completed' ? '✅ Завершено' : '❌ Отменено')) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-600 text-sm flex items-center gap-1">
                                                📍 {{ $trip->city }}, {{ $trip->country }}
                                            </p>
                                            <p class="text-gray-500 text-xs mt-1 flex items-center gap-1">
                                                📅 {{ $trip->start_date->format('d.m.Y') }} - {{ $trip->end_date->format('d.m.Y') }}
                                                <span class="text-gray-400">({{ $trip->duration }})</span>
                                            </p>

                                            @if(count($trip->places_array) > 0)
                                                <div class="mt-2">
                                                    <p class="text-xs text-gray-500 font-medium">📍 Хочу посетить:</p>
                                                    <div class="flex flex-wrap gap-1 mt-1">
                                                        @foreach(array_slice($trip->places_array, 0, 3) as $place)
                                                            <span class="text-xs bg-amber-50 text-amber-700 px-2 py-1 rounded-full">📌 {{ $place }}</span>
                                                        @endforeach
                                                        @if(count($trip->places_array) > 3)
                                                            <span class="text-xs text-gray-400">+{{ count($trip->places_array) - 3 }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if(\App\Models\Trip::where('user_id', Auth::id())->count() > 3)
                        <div class="mt-4 text-center">
                            <a href="{{ route('trips.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium">Показать все путешествия →</a>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4 animate-bounce">✈️</div>
                            <p class="text-gray-500 mb-3">У вас пока нет запланированных путешествий</p>
                            <a href="{{ route('trips.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all transform hover:scale-105">
                                <span>➕</span>
                                <span>Создать первое путешествие</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- БЛОК: ПОСЛЕДНИЕ ФОТОАЛЬБОМЫ -->
                <div class="bg-white rounded-2xl p-6 shadow-md">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            📸 Последние альбомы
                        </h2>
                        <a href="{{ route('albums.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium transition-colors">
                            Все альбомы →
                        </a>
                    </div>

                    @php
                        $albums = \App\Models\Album::where('user_id', Auth::id())
                            ->withCount('photos')
                            ->orderBy('created_at', 'desc')
                            ->take(3)
                            ->get();
                    @endphp

                    @if($albums->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($albums as $album)
                                <a href="{{ route('albums.show', $album) }}"
                                   class="group relative overflow-hidden rounded-xl aspect-square bg-gray-100">
                                    <img src="{{ $album->cover_url }}"
                                         alt="{{ $album->title }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                        <div class="absolute bottom-3 left-3 right-3">
                                            <h3 class="text-white font-bold text-sm truncate">{{ $album->title }}</h3>
                                            <p class="text-white/80 text-xs">📸 {{ $album->photos_count }} фото</p>
                                        </div>
                                    </div>
                                    @if($album->trip)
                                        <div class="absolute top-2 left-2 bg-black/50 text-white text-xs px-2 py-1 rounded-full">
                                            ✈️ {{ $album->trip->title }}
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-6xl mb-4">📸</div>
                            <p class="text-gray-500 mb-3">У вас пока нет фотоальбомов</p>
                            <a href="{{ route('albums.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all transform hover:scale-105">
                                <span>➕</span>
                                <span>Создать первый альбом</span>
                            </a>
                        </div>
                    @endif
                </div>


            </div>
        </div>

        <!-- ==================== ВДОХНОВЛЯЮЩАЯ ЦИТАТА ==================== -->
        <div class="mt-8 text-center">
            <div class="inline-block bg-white/80 backdrop-blur-sm rounded-full px-6 py-3 shadow-md hover:shadow-lg transition-all">
                <p class="text-gray-600 text-sm">
                    🌟 "Путешествия — это единственная вещь, покупая которую, становишься богаче" 🌟
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ==================== МОДАЛЬНОЕ ОКНО ПОДТВЕРЖДЕНИЯ ВЫХОДА ==================== -->
<div id="logoutModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0 modal-content">
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-t-2xl p-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center text-2xl">
                    🚪
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white">Выход из системы</h3>
                    <p class="text-red-100 text-sm">Пожалуйста, подтвердите действие</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="bg-amber-50 rounded-xl p-4 mb-6 border border-amber-200">
                <div class="flex gap-3">
                    <div class="text-3xl">⚠️</div>
                    <div>
                        <p class="text-gray-700 font-medium mb-1">Вы собираетесь выйти из аккаунта</p>
                        <p class="text-sm text-gray-500">Все несохраненные изменения будут потеряны.</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button onclick="closeLogoutModal()"
                        class="flex-1 px-4 py-2.5 border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all font-medium">
                    ❌ Отмена
                </button>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                            class="w-full px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transition-all font-medium shadow-md group">
                        <span class="flex items-center justify-center gap-2 group-hover:gap-3 transition-all">
                            🚪 Выйти
                        </span>
                    </button>
                </form>
            </div>
        </div>

        <div class="p-4 bg-gray-50 rounded-b-2xl text-center">
            <p class="text-xs text-gray-400">
                ✨ Вы всегда сможете войти снова в любой момент
            </p>
        </div>
    </div>
</div>

@endsection

<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-down {
        animation: slideDown 0.3s ease-out;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .animate-bounce {
        animation: bounce 1s ease-in-out infinite;
    }

    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #f59e0b, #f97316);
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #d97706, #ea580c);
    }

    .modal-content {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('logoutModal');
        const modalContent = modal.querySelector('.modal-content');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logoutModal');
        const modalContent = modal.querySelector('.modal-content');

        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('logoutModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeLogoutModal();
                }
            });
        }
    });
</script>
