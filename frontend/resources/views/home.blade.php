@extends('layouts.app')

@section('title', 'SobatJalan - Pesan tiket wisata Indonesia')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <div class="hm">

        <!-- HERO -->
        <section class="hm-hero hm-wrap">
            <div class="hm-hero-text">
                <h1>Pesan tiket wisata dan sewa kendaraan di satu tempat.</h1>
                <p>
                    Pilih destinasi, tentukan tanggal kunjungan, lalu tambahkan sewa kendaraan
                    bila perlu. Semua pesananmu tersimpan di akun.
                </p>

                <form class="hm-search" method="GET" action="{{ route('destinations.index') }}" role="search">
                    <label class="hm-search-main">
                        <span>Mau pergi ke mana?</span>
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Nama destinasi atau kota">
                    </label>
                    <button type="submit" class="hm-search-stub">Cari</button>
                </form>
            </div>

            <div class="hm-hero-art">
                <svg viewBox="0 0 600 500" preserveAspectRatio="xMidYMid slice" role="img"
                    aria-label="Ilustrasi gunung berapi dan sawah berundak">
                    <rect width="600" height="500" fill="#E6F8EC" />
                    <circle cx="448" cy="138" r="54" fill="#FACC15" />
                    <path d="M-20 340 L130 210 L175 245 L250 150 L340 250 L430 200 L620 350 V500 H-20Z" fill="#BDEFD0" />
                    <path d="M120 400 L262 118 Q270 104 278 118 L420 400Z" fill="#86DDA8" />
                    <path d="M246 140 Q270 128 294 140 L288 156 Q270 146 252 156Z" fill="#3FCB7A" />
                    <path d="M-20 390 Q120 330 250 380 T620 360 V500 H-20Z" fill="#3FCB7A" />
                    <path d="M-20 430 Q150 380 300 425 T620 410 V500 H-20Z" fill="#1FA85B" />
                    <g fill="none" stroke="#17934E" stroke-width="2" stroke-linecap="round" opacity=".7">
                        <path d="M40 436 Q150 410 260 432" />
                        <path d="M60 452 Q170 428 290 448" />
                        <path d="M330 430 Q440 408 560 428" />
                        <path d="M350 448 Q450 428 580 444" />
                    </g>
                    <path d="M-20 470 Q150 445 300 465 T620 452 V500 H-20Z" fill="#0F6B3A" />
                </svg>
            </div>
        </section>

        <!-- DESTINASI FAVORIT -->
        <section class="hm-section hm-wrap">
            <div class="hm-head">
                <h2>Destinasi favorit</h2>
                <a href="{{ route('destinations.index') }}">Lihat semua destinasi</a>
            </div>

            @if (!empty($featuredDestinations))
                <div class="hm-grid">
                    @foreach ($featuredDestinations as $destination)
                        <a href="{{ route('destinations.detail', $destination['slug']) }}" class="hm-ticket">
                            <div class="hm-ticket-media">
                                @if (!empty($destination['image_url']))
                                    <img src="{{ $destination['image_url'] }}" alt="{{ $destination['name'] }}"
                                        loading="lazy">
                                @else
                                    <svg viewBox="0 0 300 225" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                                        <rect width="300" height="225" fill="#E6F8EC" />
                                        <path d="M-10 170 L90 90 L150 140 L210 80 L310 170 V225 H-10Z" fill="#BDEFD0" />
                                        <path d="M-10 195 Q80 160 160 190 T310 180 V225 H-10Z" fill="#3FCB7A" />
                                    </svg>
                                @endif
                            </div>

                            <div class="hm-ticket-body">
                                @if (!empty($destination['category']['name']))
                                    <span class="hm-ticket-cat">{{ $destination['category']['name'] }}</span>
                                @endif
                                <h3>{{ $destination['name'] }}</h3>
                                <p>{{ $destination['city'] }}, {{ $destination['province'] }}</p>
                            </div>

                            <div class="hm-ticket-stub">
                                <span class="hm-ticket-price">
                                    <small>Mulai dari</small>
                                    Rp{{ number_format($destination['ticket_price'], 0, ',', '.') }}
                                </span>
                                <span class="hm-ticket-cta">Pesan</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="hm-empty">
                    <strong>Belum ada destinasi yang bisa dipesan.</strong>
                    <p>Destinasi yang berstatus aktif akan tampil di sini.</p>
                    @can('kelola-destinasi')
                        <a href="{{ route('admin.destinations.create') }}" class="hm-btn">Tambah destinasi</a>
                    @endcan
                </div>
            @endif
        </section>

        <!-- KENAPA SOBATJALAN -->
        <section class="hm-why" id="about">
            <div class="hm-wrap hm-why-grid">
                <div>
                    <h2>Satu pesanan untuk seluruh kunjunganmu.</h2>
                    <p>
                        SobatJalan menyatukan tiket masuk dan sewa kendaraan di tempat wisata,
                        jadi kamu tidak perlu mengurusnya terpisah.
                    </p>
                </div>

                <ul class="hm-why-list">
                    <li>
                        <strong>Tiket dan kendaraan sekaligus</strong>
                        <p>Tambahkan sewa kendaraan saat memesan tiket. Total biayanya langsung terlihat sebelum kamu memesan.</p>
                    </li>
                    <li>
                        <strong>Kuota dijaga setiap hari</strong>
                        <p>Setiap destinasi punya batas pengunjung harian, jadi tiket yang sudah kamu pesan tetap aman.</p>
                    </li>
                    <li>
                        <strong>Riwayat pesanan di satu tempat</strong>
                        <p>Kode booking, tanggal kunjungan, dan rincian biaya tersimpan di akunmu dan bisa dibuka kapan saja.</p>
                    </li>
                </ul>
            </div>
        </section>

    </div>
@endsection