@extends('layouts.app')
@section('title', 'Реєстрація')

@section('content')
    <div class="auth-page">
        <h1>Реєстрація</h1>
        <form class="stack panel" method="POST" action="{{ route('register') }}">
            @csrf
            <div>
                <label for="name">Ім’я</label>
                <input id="name" name="name" value="{{ old('name') }}" maxlength="255" required autofocus autocomplete="name">
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div>
                <label for="email">Електронна пошта</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" required autocomplete="username">
                <x-input-error :messages="$errors->get('email')" />
            </div>
            <div>
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" minlength="8" required autocomplete="new-password" aria-describedby="password-hint">
                <p class="hint" id="password-hint">Щонайменше 8 символів.</p>
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <label for="password_confirmation">Підтвердження пароля</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="button">Зареєструватися</button>
        </form>
        <p class="auth-footer">Вже маєте обліковий запис? <a href="{{ route('login') }}">Увійти</a></p>
    </div>
@endsection
