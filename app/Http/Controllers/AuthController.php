<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Правильный импорт Auth facade
use Illuminate\Support\Facades\Hash; // Добавляем Hash для шифрования пароля
use Illuminate\Support\Facades\Session; // Правильный импорт Session фасада
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuthController extends Controller
{
    public function index(){
        return view("auth.login");
    }

    public function registeration(){
        return view("auth.registration");
    }

    // Регистрация
    public function postRegisteration(Request $request) : RedirectResponse{
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|min:2|max:255|unique:users',
            'pass' => [
                'required',
                'min:8',
                'max:15',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/'
            ],
            'second-pass' => 'required|same:pass',
        ], [
            'name.required' => 'Поле "Имя" обязательно для заполнения',
            'name.string' => 'Поле "Имя" должно быть строкой',
            'name.min' => 'Поле "Имя" должно содержать минимум :min символа',
            'name.max' => 'Поле "Имя" должно содержать максимум :max символов',

            'email.required' => 'Поле "Email" обязательно для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'email.min' => 'Поле "Email" должно содержать минимум :min символа',
            'email.max' => 'Поле "Email" должно содержать максимум :max символов',
            'email.unique' => 'Пользователь с таким email уже зарегистрирован',

            'pass.required' => 'Поле "Пароль" обязательно для заполнения',
            'pass.min' => 'Пароль должен содержать минимум :min символов',
            'pass.max' => 'Пароль должен содержать максимум :max символов',
            'pass.regex' => 'Пароль должен содержать хотя бы одну заглавную букву, одну строчную букву, одну цифру и один специальный символ (@$!%*?&)',

            'second-pass.required' => 'Поле "Подтверждение пароля" обязательно для заполнения',
            'second-pass.same' => 'Пароли не совпадают',
        ]);

        // Создаем пользователя
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->pass),
        ]);

        // Авторизуем пользователя
        Auth::login($user);

        // Перенаправляем на дашборд с сообщением
        return redirect()->route('dashboard')->with('success', 'Регистрация успешно завершена!');
    }

    // Авторизация
    public function postLogin(Request $request) : RedirectResponse{
        $request->validate([
            'email' => "required|email",
            'password' => "required"
        ], [
            'email.required' => 'Поле "Email" обязательно для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'password.required' => 'Поле "Пароль" обязательно для заполнения',
        ]);

        $data = $request->only('email', 'password');

        if(Auth::attempt($data)){
            $request->session()->regenerate(); // Регенерируем сессию для безопасности
            return redirect()->route('dashboard')->with('success', "Вы успешно авторизовались");
        }

        return back()->withErrors([
            'email' => 'Неверный email или пароль.',
        ])->onlyInput('email');
    }

    public function dashboard(){
        return view("auth.dashboard");
    }

    // ИСПРАВЛЕННЫЙ МЕТОД LOGOUT
    public function logout(Request $request){ // Добавляем Request
        // Очищаем сессию
        Auth::logout();

        // Инвалидируем сессию
        $request->session()->invalidate();

        // Регенерируем токен CSRF
        $request->session()->regenerateToken();

        // Перенаправляем на страницу входа с сообщением
        return redirect()->route('login')->with('success', 'Вы вышли из системы');
    }
}
