<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SobatJalan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/destinations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>

<body>

    <a href="#main" class="sj-skip">Lewati ke konten</a>

    <!-- NAVBAR -->
    <header class="sj-nav">
        <div class="sj-nav-inner">

            <a href="{{ url('/') }}" class="sj-logo">Sobat<span>Jalan.</span></a>

            <nav class="sj-links" id="sjLinks" aria-label="Menu utama">
                <a href="{{ url('/') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ url('/destinations') }}"
                    class="{{ request()->is('destinations*') ? 'is-active' : '' }}">Destinasi</a>
                <a href="{{ url('/#about') }}">Tentang</a>
                <a href="{{ url('/#help') }}">Asisten</a>
            </nav>

            <div class="sj-actions">

                @auth
                    <div class="sj-profile">
                        <button type="button" class="sj-profile-btn" id="sjProfileBtn" aria-haspopup="menu"
                            aria-expanded="false" aria-controls="sjProfileMenu">
                            <span class="sj-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="sj-profile-name">{{ explode(' ', trim(Auth::user()->name))[0] }}</span>
                            <svg class="sj-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div class="sj-menu" id="sjProfileMenu" role="menu" hidden>
                            <div class="sj-menu-head">
                                <strong>{{ Auth::user()->name }}</strong>
                                <span>{{ Auth::user()->email }}</span>
                            </div>

                            <a href="{{ route('bookings.index') }}" role="menuitem">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z" />
                                    <path d="M14 6v12" stroke-dasharray="2 3" />
                                </svg>
                                Booking Saya
                            </a>

                            @can('kelola-destinasi')
                                <a href="{{ route('admin.dashboard') }}" role="menuitem">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                                    </svg>
                                    Kelola Wisata
                                </a>
                            @endcan

                            <div class="sj-menu-sep"></div>

                            <form action="{{ url('/logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="sj-menu-danger" role="menuitem">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <path d="m16 17 5-5-5-5" />
                                        <path d="M21 12H9" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('register') }}" class="sj-link-quiet">Daftar</a>
                    <a href="{{ route('login') }}" class="sj-btn">Masuk</a>
                @endauth

                <button type="button" class="sj-burger" id="sjBurger" aria-label="Buka menu" aria-expanded="false"
                    aria-controls="sjLinks">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main id="main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="sj-footer" id="help">
        <div class="sj-footer-inner">
            <div>
                <a href="{{ url('/') }}" class="sj-logo">Sobat<span>Jalan.</span></a>
                <p class="sj-footer-tag">Temukan perjalanan, ciptakan cerita.</p>
            </div>

            <nav class="sj-footer-links" aria-label="Tautan footer">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/destinations') }}">Destinasi</a>
                <a href="{{ url('/#about') }}">Tentang</a>
                <a href="{{ url('/#help') }}">Bantuan</a>
            </nav>
        </div>

        <div class="sj-footer-bottom">
            © {{ date('Y') }} SobatJalan. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('sjProfileBtn');
            const menu = document.getElementById('sjProfileMenu');
            const burger = document.getElementById('sjBurger');
            const links = document.getElementById('sjLinks');

            function setMenu(open) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                menu.hidden = !open;
            }

            if (btn && menu) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setMenu(menu.hidden);
                });

                document.addEventListener('click', function (e) {
                    if (!menu.hidden && !menu.contains(e.target)) setMenu(false);
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !menu.hidden) {
                        setMenu(false);
                        btn.focus();
                    }
                });
            }

            if (burger && links) {
                burger.addEventListener('click', function () {
                    const open = !links.classList.contains('is-open');
                    links.classList.toggle('is-open', open);
                    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
        })();
    </script>

    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>
