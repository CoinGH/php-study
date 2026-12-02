@extends('layouts.app')
@section('title', 'Вхід')

@section('content')
    <div class="auth-page">
        <h1>Вхід</h1>
        <form class="stack panel" method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <x-input-error :messages="$errors->get('email')" />
            </div>
            <div>
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <button type="submit" class="button">Увійти</button>
        </form>
        <p class="auth-footer">Ще немає облікового запису? <a href="{{ route('register') }}">Зареєструватися</a></p>
    </div>
@endsection
