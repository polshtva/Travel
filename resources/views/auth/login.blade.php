@extends('layout.main')

@section('title')
    Авторизация
@endsection

@section('content')
<div class="travel-bg min-h-screen flex items-center justify-center p-4">
    <div class="form-card">
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">✈️</div>
            <h1 class="travel-title">Добро пожаловать</h1>
            <p class="text-gray-500 text-sm">Войдите в свой тревел-аккаунт</p>
        </div>

        @if ($errors->any())
            <div class="alert-danger">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="travel-label">
                    <span class="flex items-center gap-2">
                        Email
                    </span>
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="ваша@почта.com"
                       class="input-base @error('email') input-error @enderror">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="travel-label">
                    <span class="flex items-center gap-2">
                        Пароль
                    </span>
                </label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="••••••••"
                       class="input-base @error('password') input-error @enderror">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" id="show" class="travel-checkbox">
                <span class="text-sm text-gray-600">👁️ Показать пароль</span>
            </label>

            <button type="submit" class="btn-primary">
                <span class="flex items-center justify-center gap-2">
                    ✨ Войти
                </span>
            </button>

            <div class="text-center text-sm text-gray-600 pt-4">
                Нет аккаунта?
                <a href="{{ route('register') }}" class="travel-link font-semibold">
                    Зарегистрироваться →
                </a>
            </div>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
            <p class="text-xs text-gray-400">
                🌍 Исследуй мир вместе с нами
            </p>
        </div>
    </div>
</div>

@endsection
