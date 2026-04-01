@extends('layout.main')

@section('title')
    Регистрация
@endsection

@section('content')
<div class="min-h-screen bg-cover bg-center relative">

    <div class="travel-bg min-h-screen flex items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl overflow-hidden  w-full">
            <!-- Декоративная полоса -->
            <div class="h-2 bg-gradient-to-r from-amber-400 via-orange-500 to-amber-400"></div>

            <div class="p-8">
                <div class="text-center mb-8">
                    <div class="inline-block p-4 bg-amber-100 rounded-full mb-4 animate-pulse">
                        <svg class="w-12 h-12 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Создай аккаунт</h1>
                    <p class="text-gray-500">Начни свое приключение вместе с нами</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-xl">
                        <div class="font-medium text-orange-700 mb-2">⚠️ Ошибки при заполнении:</div>
                        <ul class="text-sm text-orange-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                             Имя
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name') }}"
                               placeholder="Иван"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition-all @error('name') border-red-400 bg-red-50 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                             Email
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               placeholder="ivan@example.com"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition-all @error('email') border-red-400 bg-red-50 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Пароль
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="pass"
                                   id="password"
                                   placeholder="Минимум 6 символов"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition-all @error('pass') border-red-400 bg-red-50 @enderror">
                            <button type="button"
                                    id="togglePassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">

                            </button>
                        </div>
                        @error('pass')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            ✓ Подтверждение пароля
                        </label>
                        <input type="password"
                               name="second-pass"
                               id="confirmPass"
                               placeholder="Повторите пароль"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition-all">
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="show" class="w-4 h-4 text-amber-500 border-gray-300 rounded focus:ring-amber-500">
                        <span class="text-sm text-gray-600">👁️ Показать пароли</span>
                    </label>

                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white font-semibold rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all transform hover:scale-[1.02] active:scale-95 shadow-md">
                        <span class="flex items-center justify-center gap-2">
                             Создать аккаунт
                        </span>
                    </button>

                    <div class="text-center text-sm text-gray-500 pt-4">
                        Уже есть аккаунт?
                        <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-semibold transition-colors">
                            Войти в путешествие →
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection
