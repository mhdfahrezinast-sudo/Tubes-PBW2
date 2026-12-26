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

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="au">

    <div class="au-shell">

        <!-- PANEL KIRI -->
        <aside class="au-side">
            <a href="{{ url('/') }}" class="au-logo">Sobat<span>Jalan.</span></a>

            <div class="au-side-text">
                <h2>Tiket wisata dan sewa kendaraan, dalam satu akun.</h2>
                <p>Pesan tiket destinasi, tambahkan kendaraan bila perlu, dan pantau semua bookingmu di satu tempat.</p>
            </div>

            <svg viewBox="0 0 600 260" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                <circle cx="470" cy="70" r="40" fill="#FACC15" />
                <path d="M-20 200 L110 110 L180 160 L290 70 L400 170 L500 120 L620 200 V260 H-20Z" fill="#4ADE80" />
                <path d="M-20 225 Q150 175 320 218 T620 205 V260 H-20Z" fill="#16A34A" />
                <path d="M-20 248 Q200 222 380 244 T620 236 V260 H-20Z" fill="#0F6B3A" />
            </svg>
        </aside>

        <!-- PANEL KANAN -->
        <main class="au-main">
            <a href="{{ url('/') }}" class="au-logo au-logo-mobile">Sobat<span>Jalan.</span></a>

            <div class="au-card">
                @yield('content')
            </div>
        </main>

    </div>

    <script>
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.toggle);
                const show = input.type === 'password';

                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>

</body>

</html>