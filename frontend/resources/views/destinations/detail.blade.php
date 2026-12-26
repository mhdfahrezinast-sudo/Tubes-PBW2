@extends('layouts.app')

@section('title', ($destination['name'] ?? 'Detail Destinasi') . ' - SobatJalan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/explore.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    @php
        $raw = $destination['facilities'] ?? null;
        if (is_string($raw)) {
            $raw = preg_split('/[\r\n,]+/', $raw, -1, PREG_SPLIT_NO_EMPTY);
        }
        $facilities = !empty($raw) ? array_values(array_filter(array_map('trim', $raw))) : [];
        $isOpen = !empty($destination['status']);
        $hasCoords =
            isset($destination['latitude'], $destination['longitude']) &&
            $destination['latitude'] !== '' &&
            $destination['longitude'] !== '';
    @endphp

    <div class="ex">
        <div class="ex-wrap">

            <a href="{{ route('destinations.index') }}" class="ex-back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Semua destinasi
            </a>

            <div class="ex-cover">
                @if (!empty($destination['image_url']))
                    <img src="{{ $destination['image_url'] }}" alt="{{ $destination['name'] }}">
                @else
                    <svg viewBox="0 0 700 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                        <rect width="700" height="300" fill="#E6F8EC" />
                        <circle cx="560" cy="80" r="36" fill="#FACC15" />
                        <path d="M-20 230 L120 120 L190 180 L300 80 L420 200 L520 140 L720 240 V300 H-20Z" fill="#BDEFD0" />
                        <path d="M-20 260 Q150 210 320 255 T720 240 V300 H-20Z" fill="#3FCB7A" />
                        <path d="M-20 285 Q200 262 380 280 T720 272 V300 H-20Z" fill="#1FA85B" />
                    </svg>
                @endif
            </div>

            <div class="ex-detail-grid">

                <!-- KONTEN -->
                <article class="ex-detail">
                    @if (!empty($destination['category']['name']))
                        <span class="ex-cat">{{ $destination['category']['name'] }}</span>
                    @endif

                    <h1>{{ $destination['name'] }}</h1>
                    <p class="ex-loc">
                        {{ $destination['address'] }}, {{ $destination['city'] }}, {{ $destination['province'] }}
                    </p>

                    <section class="ex-sec">
                        <h2>Tentang destinasi</h2>
                        <p>{{ $destination['description'] }}</p>
                    </section>

                    <section class="ex-sec">
                        <h2>Informasi</h2>
                        <dl class="ex-facts">
                            <div>
                                <dt>Lokasi</dt>
                                <dd>{{ $destination['city'] }}, {{ $destination['province'] }}</dd>
                            </div>
                            <div>
                                <dt>Kategori</dt>
                                <dd>{{ $destination['category']['name'] ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt>Kuota harian</dt>
                                <dd>{{ $destination['quota_per_day'] }} pengunjung</dd>
                            </div>
                            <div>
                                <dt>Status</dt>
                                <dd>{{ $isOpen ? 'Buka' : 'Tutup' }}</dd>
                            </div>
                        </dl>
                    </section>

                    @if (!empty($facilities))
                        <section class="ex-sec">
                            <h2>Fasilitas</h2>
                            <ul class="ex-fac">
                                @foreach ($facilities as $facility)
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.6" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 5 5L20 7" />
                                        </svg>
                                        {{ $facility }}
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <section class="ex-sec">
                        <div class="ex-map-head">
                            <h2>Lokasi & peta</h2>

                            @if ($hasCoords)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $destination['latitude'] }},{{ $destination['longitude'] }}"
                                    target="_blank" rel="noopener noreferrer" class="ex-map-link">
                                    Buka di Google Maps
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                        <polyline points="15 3 21 3 21 9" />
                                        <line x1="10" y1="14" x2="21" y2="3" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                        @if ($hasCoords)
                            <div id="destinationMap" class="ex-map-box"></div>
                            <p class="ex-map-coords">
                                Koordinat: {{ $destination['latitude'] }}, {{ $destination['longitude'] }}
                            </p>
                        @else
                            <div class="ex-map-empty">
                                Koordinat peta untuk destinasi ini belum tersedia.
                            </div>
                        @endif
                    </section>
                </article>

                <!-- TIKET / PEMESANAN -->
                <aside class="ex-book">
                    <div class="ex-book-top">
                        <small>Harga tiket</small>
                        <div class="ex-price">
                            Rp{{ number_format($destination['ticket_price'], 0, ',', '.') }}
                            <span>per orang</span>
                        </div>

                        <ul class="ex-book-meta">
                            <li>
                                <span>Kuota harian</span>
                                <strong>{{ $destination['quota_per_day'] }} pengunjung</strong>
                            </li>
                            <li>
                                <span>Status</span>
                                <strong class="ex-status {{ $isOpen ? 'is-open' : '' }}">
                                    {{ $isOpen ? 'Buka' : 'Tutup' }}
                                </strong>
                            </li>
                        </ul>
                    </div>

                    <div class="ex-book-stub">
                        @if (session('error'))
                            <div class="ex-alert">{{ session('error') }}</div>
                        @endif

                        @if (!$isOpen)
                            <button type="button" class="ex-cta" disabled>Destinasi sedang tutup</button>
                        @else
                            @guest
                                <a href="{{ route('login') }}" class="ex-cta">Masuk untuk memesan</a>
                            @else
                                <a href="{{ route('bookings.create', $destination['slug']) }}" class="ex-cta">Pesan tiket</a>
                            @endguest
                            <p class="ex-note">Kamu bisa menambahkan sewa kendaraan saat memesan.</p>
                        @endif
                    </div>
                </aside>

            </div>
        </div>
    </div>

    @if ($hasCoords)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lat = {{ (float) $destination['latitude'] }};
                const lng = {{ (float) $destination['longitude'] }};
                const title = @json($destination['name']);
                const address = @json($destination['address'] . ', ' . $destination['city']);

                const map = L.map('destinationMap').setView([lat, lng], 15);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup(`<strong>${title}</strong><br>${address}`)
                    .openPopup();
            });
        </script>
    @endif
@endsection
