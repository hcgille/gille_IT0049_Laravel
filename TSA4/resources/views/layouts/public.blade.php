<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Tasks for Today</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="nav-inner">
            <a class="brand" href="{{ route('welcome') }}">
                <span class="brand-mark">T</span>
                <span>
                    <strong>Tasks for Today</strong>
                    <small>FEU TECH</small>
                </span>
            </a>

            <nav class="site-nav">
                <a href="{{ route('welcome') }}">Welcome</a>
                <a href="{{ route('tasks.index') }}">Task List</a>
                <a href="{{ route('public.profile') }}">Profile</a>
                <a href="{{ route('about') }}">About</a>

                @guest
                    <a class="nav-login" href="{{ route('login') }}">Log in</a>
                @endguest

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="nav-logout" type="submit">Log out</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        Tasks for Today <span>•</span> Laravel TSA4
    </footer>
</body>
</html>