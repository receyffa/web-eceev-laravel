
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Teknik Imut')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .hero-note {
            color: #587064;
            font-size: 0.95rem;
        }

        .site-header .navbar {
            position: relative;
        }

        .menu-dots {
            display: block;
            border: none;
            background: transparent;
            color: #173b63;
            font-size: 30px;
            line-height: 1;
            padding: 5px 10px;
            cursor: pointer;
        }

        .dots-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 1000;
            min-width: 160px;
            padding: 8px;
            background: #fffdf8;
            border: 1px solid #e7d8c9;
            border-radius: 12px;
            box-shadow: 0 8px 24px #00000015;
        }

        .dots-menu[hidden] {
            display: none !important;
        }

        .dots-menu a {
            display: block;
            padding: 10px 12px;
            color: #173b63;
            text-decoration: none;
            border-radius: 8px;
        }

        .dots-menu a:hover {
            background: #f5e8e7;
        }

        .site-header .nav-links {
            display: none !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">

            <a class="logo" href="{{ route('home') }}">
                hi<span> hallooo</span><b>.</b>
            </a>

            <button
                class="menu-dots"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="dots-menu"
                onclick="
                    const menu = document.getElementById('dots-menu');
                    const isClosed = menu.hidden;
                    menu.hidden = !isClosed;
                    this.setAttribute('aria-expanded', isClosed);
                "
            >
                ⋮
            </button>

            <div class="dots-menu" id="dots-menu" hidden>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('projek') }}">Projects</a>
                <a href="{{ route('kontak') }}">Contact</a>

                @auth
                    <a href="{{ route('admin.portofolio.index') }}">Kelola Portofolio</a>
                @endauth
            </div>

        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">

            <a class="logo" href="{{ route('home') }}">
                my<span>space</span><b>.</b>
            </a>

            <p>
                Personal Portfolio <span>-</span> © 2026 Reva
                <a href="{{ route('kontak') }}">Say hello ↗</a>
            </p>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
