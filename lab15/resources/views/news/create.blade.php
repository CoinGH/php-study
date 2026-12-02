@extends('layouts.app')
@section('title', 'Додати новину')

@section('content')
    <a class="back" href="{{ route('news.index') }}">← До новин</a>
    <h1>Додати новину</h1>

    <form class="stack panel" method="POST" action="{{ route('news.store') }}">
        @csrf
        <div>
            <label for="title">Заголовок</label>
            <input id="title" name="title" value="{{ old('title') }}" maxlength="150" required autofocus>
            <x-input-error :messages="$errors->get('title')" />
        </div>
        <div>
            <label for="body">Текст новини</label>
            <textarea id="body" name="body" rows="8" maxlength="10000" required>{{ old('body') }}</textarea>
            <x-input-error :messages="$errors->get('body')" />
        </div>
        <button type="submit" class="button">Опублікувати</button>
    </form>
@endsection
