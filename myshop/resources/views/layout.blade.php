<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учи.ру — Онлайн курсы</title>
    <link rel="stylesheet" href="{{ asset('demotest/myshop/public/css/style.css') }}">
</head>

<body>
    <!-- Шапка сайта -->
    <header class="header">
        <div class="logo">📚 Учи.ру</div>
        <nav class="nav">
            <a href="{{ route('home') }}">Главная</a>
            @auth
            <a href="/cabinet">Кабинет</a>
            <a href="{{ route('logout') }}">Выйти</a>
            @else
            <a href="{{ route('register') }}">Регистрация</a>
            <a href="{{ route('login') }}">Войти</a>
            @endauth
        </nav>
    </header>

    <!-- Контент страницы -->
    <main class="main">
        @yield('content')
    </main>

    <!-- Подвал -->
    <footer class="footer">
        <p>© 2025 Учи.ру — учимся с удовольствием</p>
    </footer>
</body>

</html>