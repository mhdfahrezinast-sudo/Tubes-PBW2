@extends('layouts.app')

@section('title', 'Jelajahi Destinasi - SobatJalan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/explore.css') }}">

    @php
        $keyword        = request('search') ?? request('q');
        $activeCategory = (string) request('category_id');
        $activeRegion   = (string) request('region');

        // PENTING: nilai 'key' harus sama dengan parameter region di link wilayah lamamu.
        // Arahkan kursor ke kartu "Sumatra" di halaman lama dan lihat URL di pojok kiri bawah browser.
        $regions = [
            ['key' => 'sumatra',            'name' => 'Sumatra'],
            ['key' => 'jawa',               'name' => 'Jawa'],
            ['key' => 'bali-nusa-tenggara', 'name' => 'Bali & Nusa Tenggara'],
            ['key' => 'kalimantan',         'name' => 'Kalimantan'],
            ['key' => 'sulawesi',           'name' => 'Sulawesi'],
            ['key' => 'maluku',             'name' => 'Maluku'],
            ['key' => 'papua',              'name' => 'Papua'],
        ];

        $activeRegionName = collect($regions)->firstWhere('key', $activeRegion)['name'] ?? null;
        $hasFilter = filled($keyword) || $activeCategory !== '' || $activeRegion !== '';

        // Susun parameter URL, nilai kosong dibuang.
        $params = fn (array $extra = []) => array_filter(
            array_merge(['search' => $keyword, 'category_id' => $activeCategory, 'region' => $activeRegion], $extra),
            fn ($value) => $value !== null && $value !== ''
        );
    @endphp

    <div class="ex">
        <div class="ex-wrap">

            <!-- KEPALA HALAMAN -->
            <header class="ex-head">
                <h1>Jelajahi Indonesia</h1>
                <p>
                    @if (filled($keyword))
                        {{ count($destinations) }} hasil untuk “{{ $keyword }}”.
                    @elseif ($activeRegionName)
                        {{ count($destinations) }} destinasi di wilayah {{ $activeRegionName }}.
                    @else
                        Temukan destinasi yang cocok untuk cerita perjalananmu berikutnya.
                    @endif
                </p>

                <form class="ex-search" method="GET" action="{{ route('destinations.index') }}" role="search">
                    @if ($activeCategory !== '')
                        <input type="hidden" name="category_id" value="{{ $activeCategory }}">
                    @endif
                    @if ($activeRegion !== '')
                        <input type="hidden" name="region" value="{{ $activeRegion }}">
                    @endif

                    <label class="ex-search-main">
                        <span>Cari destinasi</span>
                        <input type="search" name="search" value="{{ $keyword }}"
                            placeholder="Nama destinasi atau kota">
                    </label>
                    <button type="submit" class="ex-search-stub">Cari</button>
                </form>

                @if (!empty($categories))
                    <nav class="ex-chips" aria-label="Kategori destinasi">
                        <a href="{{ route('destinations.index', $params(['category_id' => null])) }}"
                            class="{{ $activeCategory === '' ? 'is-active' : '' }}">Semua</a>

                        @foreach ($categories as $category)
                            <a href="{{ route('destinations.index', $params(['category_id' => $category['id']])) }}"
                                class="{{ $activeCategory === (string) $category['id'] ? 'is-active' : '' }}">
                                {{ $category['name'] }}
                            </a>
                        @endforeach
                    </nav>
                @endif
            </header>

            <!-- HASIL -->
            <section class="ex-block">
                <div class="ex-block-head">
                    <h2>{{ $hasFilter ? 'Hasil pilihanmu' : 'Destinasi pilihan' }}</h2>

                    @if ($hasFilter)
                        <a href="{{ route('destinations.index') }}" class="ex-clear">Hapus filter</a>
                    @endif
                </div>

                @if (!empty($destinations))
                    <div class="ex-grid">
                        @foreach ($destinations as $destination)
                            <a href="{{ route('destinations.detail', $destination['slug']) }}" class="ex-ticket">
                                <div class="ex-ticket-media">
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

                                <div class="ex-ticket-body">
                                    @if (!empty($destination['category']['name']))
                                        <span class="ex-ticket-cat">{{ $destination['category']['name'] }}</span>
                                    @endif
                                    <h3>{{ $destination['name'] }}</h3>
                                    <p class="ex-ticket-loc">{{ $destination['city'] }}, {{ $destination['province'] }}</p>
                                    @if (!empty($destination['description']))
                                        <p class="ex-ticket-desc">{{ $destination['description'] }}</p>
                                    @endif
                                </div>

                                <div class="ex-ticket-stub">
                                    <span class="ex-ticket-price">
                                        <small>Mulai dari</small>
                                        Rp{{ number_format($destination['ticket_price'], 0, ',', '.') }}
                                    </span>
                                    <span class="ex-ticket-cta">Pesan</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="ex-empty">
                        @if ($hasFilter)
                            <strong>Tidak ada destinasi yang cocok.</strong>
                            <p>Coba kata kunci lain, atau hapus filter yang sedang aktif.</p>
                            <a href="{{ route('destinations.index') }}" class="ex-btn">Hapus filter</a>
                        @else
                            <strong>Belum ada destinasi yang bisa dipesan.</strong>
                            <p>Destinasi yang berstatus aktif akan tampil di sini.</p>
                            @can('kelola-destinasi')
                                <a href="{{ route('admin.destinations.create') }}" class="ex-btn">Tambah destinasi</a>
                            @endcan
                        @endif
                    </div>
                @endif
            </section>

            <!-- EKSPLORASI WILAYAH -->
            <section class="ex-block ex-block-last">
                <div class="ex-block-head">
                    <h2>Eksplorasi berdasarkan lokasi</h2>
                </div>
                <p class="ex-block-sub">Jelajahi keindahan Indonesia dari berbagai wilayah.</p>

                <div class="ex-regions">
                    @foreach ($regions as $region)
                        <a href="{{ route('destinations.index', ['region' => $region['key']]) }}"
                            class="ex-region {{ $activeRegion === $region['key'] ? 'is-active' : '' }}">
                            <span>{{ $region['name'] }}</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 6 6 6-6 6" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            </section>

        </div>
    </div>
@endsection