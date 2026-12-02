<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Новини') · {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header class="site-header">
        <nav class="wrap nav" aria-label="Головна навігація">
            <a class="brand" href="{{ route('news.index') }}">{{ config('app.name') }}</a>
            <div class="nav-links">
                @auth
                    <a href="{{ route('news.create') }}">Додати новину</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="link">Вийти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Увійти</a>
                    <a class="button button-small" href="{{ route('register') }}">Реєстрація</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="wrap page">
        @yield('content')
    </main>
</body>
</html>
