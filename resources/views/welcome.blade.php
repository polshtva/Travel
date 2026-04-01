@extends('layout.main')

@section('name')
    Главная страница
@endsection

@section('content')
    <a href="{{route('login')}}">Войти</a>
    <a href="{{route('register')}}">Регистрация</a>
@endsection
