<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Pustaka Kita')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="site-body">

    <header class="main-header">
        <div class="header-container">

            <a href="{{ route('home') }}" class="main-brand">

                <div class="brand-logo-box">
                    📚
                </div>

                <div class="brand-text">
                    <strong>Pustaka Kita</strong>
                    <span>Bacaan hari ini, masa depan nanti</span>
                </div>

            </a>

            <nav class="main-nav">

                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'is-active' : '' }}">
                    🏠 Beranda
                </a>

                <a href="{{ route('buku.index') }}"
                   class="{{ request()->routeIs('buku.*') ? 'is-active' : '' }}">
                    📚 Daftar Buku
                </a>

            </nav>

        </div>
    </header>


    <main class="main-content">

        @yield('content')

    </main>


    <footer class="site-footer">

        <div class="footer-container">

            <p>
                &copy; {{ date('Y') }}
                Pustaka Kita — dijaga dan dirawat sejak 2026.
            </p>

            <p class="footer-note">
                Modul Laravel 13 · MVC · Blade Templating
            </p>

        </div>

    </footer>

</body>
</html>