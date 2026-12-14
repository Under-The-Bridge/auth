<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>

<body>
    <header class="bg-body-tertiary">
        <nav class="container d-flex gap-3">
            @guest
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}">Личный кабинет</a>
            @endauth
        </nav>
    </header>

    <main class="container py-4">
        @if (session('status'))
            <p class="alert alert-success" role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>

</html>
