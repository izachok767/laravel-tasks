<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Мій сайт на Laravel' }}</title>

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-base-200 text-base-content flex flex-col">
    <header class="navbar bg-base-100 shadow-sm border-b border-base-300 px-4 lg:px-8">
        <div class="navbar-start gap-2">
            <a href="/" class="btn btn-ghost text-lg font-bold">
                {{ config('app.name', 'Laravel') }}
            </a>

            @auth
                @if(auth()->user()->is_admin)
                    <span class="badge badge-error badge-sm font-semibold">Адмін</span>
                @endif
            @endauth
        </div>

     <nav class="navbar-center hidden sm:flex">
    <ul class="menu menu-horizontal gap-1 px-1">
        <li><a href="/">Головна</a></li>
        @auth
            <li><a href="{{ route('tasks.index') }}">Завдання</a></li>
        @endauth
        <li><a href="/about">Про нас</a></li>
        <li><a href="/feedback">Зворотний зв'язок</a></li>
    </ul>
</nav>

        <div class="navbar-end gap-2">
            @guest
                <a href="/login" class="btn btn-ghost btn-sm">Вхід</a>
                <a href="/register" class="btn btn-primary btn-sm">Реєстрація</a>
            @endguest

            @auth
                <span class="text-sm font-medium">
                    @if(auth()->user()->is_admin)
                        Адмін:
                    @endif
                    {{ auth()->user()->name }}
                </span>

                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Вийти</button>
                </form>
            @endauth
        </div>
    </header>

    <main class="flex-1 container mx-auto px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
