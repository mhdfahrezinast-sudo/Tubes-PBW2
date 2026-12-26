<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Panel') - SobatJalan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
</head>

<body class="ad">

    @php
        $roleLabel = Auth::user()->role === 'admin' ? 'Admin' : 'Pemilik wisata';
    @endphp

    <div class="ad-shell">

        <!-- MENU SAMPING -->
        <aside class="ad-side" id="adSide">
            <a href="{{ route('admin.dashboard') }}" class="ad-logo">Sobat<span>Jalan.</span></a>
            <span class="ad-role">{{ $roleLabel }}</span>

            <nav class="ad-nav" aria-label="Menu panel">

                {{-- Admin dan pemilik wisata --}}
                @can('kelola-destinasi')
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="9" rx="1.5" />
                            <rect x="14" y="3" width="7" height="5" rx="1.5" />
                            <rect x="14" y="12" width="7" height="9" rx="1.5" />
                            <rect x="3" y="16" width="7" height="5" rx="1.5" />
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.destinations.index') }}"
                        class="{{ request()->routeIs('admin.destinations.*') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        Destinasi
                    </a>

                    <a href="{{ route('admin.vehicles.index') }}"
                        class="{{ request()->routeIs('admin.vehicles.*') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 17h14M3 13l2-6h14l2 6v4H3z" />
                            <circle cx="7.5" cy="17" r="1.5" />
                            <circle cx="16.5" cy="17" r="1.5" />
                        </svg>
                        Kendaraan
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z" />
                            <path d="M14 6v12" stroke-dasharray="2 3" />
                        </svg>
                        Pesanan
                    </a>
                @endcan

                {{-- Khusus admin --}}
                @can('kelola-kategori')
                    @php
                        $pendingOwners = \App\Models\User::where('owner_status', 'pending')->count();
                    @endphp

                    <span class="ad-group">Khusus admin</span>

                    <a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 12 12 20 4 12V4h8z" />
                            <circle cx="8.5" cy="8.5" r="1.2" />
                        </svg>
                        Kategori
                    </a>

                    <a href="{{ route('admin.owners.index') }}"
                        class="{{ request()->routeIs('admin.owners.*') ? 'is-active' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M19 8v6M22 11h-6" />
                        </svg>
                        Pendaftaran Mitra
                        @if ($pendingOwners > 0)
                            <span class="ad-badge">{{ $pendingOwners }}</span>
                        @endif
                    </a>
                @endcan
            </nav>

            <div class="ad-foot">
                <div class="ad-user">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>{{ Auth::user()->email }}</span>
                </div>

                <a href="{{ url('/') }}" class="ad-foot-link">Lihat situs</a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="ad-logout">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- ISI -->
        <div class="ad-main">
            <header class="ad-top">
                <button type="button" class="ad-burger" id="adBurger" aria-label="Buka menu" aria-expanded="false"
                    aria-controls="adSide">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
                <span class="ad-top-logo">Sobat<span>Jalan.</span></span>
            </header>

            <main class="ad-content">
                @yield('content')
            </main>
        </div>

    </div>

    <script>
        (function () {
            const burger = document.getElementById('adBurger');
            const side = document.getElementById('adSide');

            burger.addEventListener('click', function () {
                const open = !side.classList.contains('is-open');
                side.classList.toggle('is-open', open);
                burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        })();
    </script>

</body>

</html>