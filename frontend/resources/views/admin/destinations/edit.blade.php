@extends('layouts.admin')

@section('title', 'Edit Destinasi')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <div class="admin-container-sm">
        <a href="{{ route('admin.destinations.index') }}" class="admin-back">&larr; Kembali ke Daftar Destinasi</a>

        <div class="admin-header">
            <div>
                <h1>Edit Destinasi Wisata</h1>
                <p>Perbarui informasi destinasi wisata {{ $destination['name'] }}.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="admin-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="admin-card">
            <form action="{{ route('admin.destinations.update', $destination['id']) }}" method="POST"
                enctype="multipart/form-data" class="admin-form">
                @csrf
                @method('PUT')

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="category_id">Kategori Wisata</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] }}"
                                    {{ old('category_id', $destination['category_id']) == $category['id'] ? 'selected' : '' }}>
                                    {{ $category['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-field">
                        <label for="name">Nama Destinasi</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $destination['name']) }}"
                            required>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="description">Deskripsi Wisata</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description', $destination['description']) }}</textarea>
                </div>

                <div class="admin-field">
                    <label for="address">Alamat Lengkap</label>
                    <input type="text" id="address" name="address"
                        value="{{ old('address', $destination['address']) }}" required>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="city">Kota / Kabupaten</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $destination['city']) }}"
                            required>
                    </div>

                    <div class="admin-field">
                        <label for="province">Provinsi</label>
                        <input type="text" id="province" name="province"
                            value="{{ old('province', $destination['province']) }}" required>
                    </div>
                </div>

                <div class="osm-picker-box">
                    <div class="admin-field">
                        <label for="osmSearchInput">Cari Lokasi & Koordinat</label>
                        <div class="osm-search-row">
                            <input type="text" id="osmSearchInput"
                                placeholder="Ketik nama tempat untuk memperbarui titik koordinat...">
                            <button type="button" id="osmSearchBtn" class="btn-admin-secondary">Cari</button>
                        </div>
                    </div>

                    <div id="osmStatusMsg" class="osm-status-msg"></div>
                    <div id="osmResults" class="osm-results"></div>
                    <div id="osmPickerMap" class="osm-picker-map"></div>
                    <p class="osm-hint">Pilih hasil pencarian di atas, klik langsung pada peta, atau geser pin untuk menyesuaikan titik koordinat.</p>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="latitude">Latitude</label>
                        <input type="text" id="latitude" name="latitude"
                            value="{{ old('latitude', $destination['latitude']) }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="longitude">Longitude</label>
                        <input type="text" id="longitude" name="longitude"
                            value="{{ old('longitude', $destination['longitude']) }}" required>
                    </div>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="ticket_price">Harga Tiket (Rp)</label>
                        <input type="number" id="ticket_price" name="ticket_price"
                            value="{{ old('ticket_price', $destination['ticket_price']) }}" min="0" required>
                    </div>

                    <div class="admin-field">
                        <label for="quota_per_day">Kuota per Hari</label>
                        <input type="number" id="quota_per_day" name="quota_per_day"
                            value="{{ old('quota_per_day', $destination['quota_per_day']) }}" min="1" required>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="facilities">Fasilitas Wisata (pisahkan dengan koma)</label>
                    <input type="text" id="facilities" name="facilities"
                        value="{{ old('facilities', is_array($destination['facilities'] ?? null) ? implode(', ', $destination['facilities']) : ($destination['facilities'] ?? '')) }}"
                        placeholder="Contoh: Area Parkir, Toilet Umum, Musholla, Spot Foto">
                </div>

                <div class="admin-field">
                    <label for="image">Ganti Gambar Destinasi (Opsional)</label>
                    @if (!empty($destination['image_url']))
                        <img src="{{ $destination['image_url'] }}" alt="{{ $destination['name'] }}"
                            style="width: 160px; height: 110px; object-fit: cover; border-radius: 10px; margin-bottom: 6px;">
                    @endif
                    <input type="file" id="image" name="image" accept="image/*">
                </div>

                <label class="admin-checkbox">
                    <input type="checkbox" name="status" value="1"
                        {{ old('status', $destination['status']) ? 'checked' : '' }}>
                    <span>Destinasi Aktif / Tampilkan di Publik</span>
                </label>

                <div class="admin-form-actions">
                    <button type="submit" class="btn-admin-primary">Update Destinasi</button>
                    <a href="{{ route('admin.destinations.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('osmSearchInput');
            const searchBtn = document.getElementById('osmSearchBtn');
            const resultsBox = document.getElementById('osmResults');
            const statusMsg = document.getElementById('osmStatusMsg');
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            const hasInitial = latInput.value !== '' && lngInput.value !== '';
            const startLat = hasInitial ? parseFloat(latInput.value) : -2.5489;
            const startLng = hasInitial ? parseFloat(lngInput.value) : 118.0149;
            const startZoom = hasInitial ? 15 : 5;

            const map = L.map('osmPickerMap').setView([startLat, startLng], startZoom);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = null;

            function setCoordinate(lat, lng, zoomLevel = 15) {
                const fixedLat = Number(lat).toFixed(6);
                const fixedLng = Number(lng).toFixed(6);

                latInput.value = fixedLat;
                lngInput.value = fixedLng;

                if (!marker) {
                    marker = L.marker([fixedLat, fixedLng], { draggable: true }).addTo(map);
                    marker.on('dragend', function (e) {
                        const pos = e.target.getLatLng();
                        latInput.value = pos.lat.toFixed(6);
                        lngInput.value = pos.lng.toFixed(6);
                    });
                } else {
                    marker.setLatLng([fixedLat, fixedLng]);
                }

                map.setView([fixedLat, fixedLng], zoomLevel);
            }

            if (hasInitial) {
                setCoordinate(startLat, startLng, 15);
            }

            map.on('click', function (e) {
                setCoordinate(e.latlng.lat, e.latlng.lng, Math.max(map.getZoom(), 14));
            });

            function syncFromInput() {
                const lat = parseFloat(latInput.value.replace(',', '.'));
                const lng = parseFloat(lngInput.value.replace(',', '.'));
                if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    setCoordinate(lat, lng, Math.max(map.getZoom(), 14));
                }
            }

            latInput.addEventListener('change', syncFromInput);
            lngInput.addEventListener('change', syncFromInput);

            async function searchCoordinate() {
                const query = searchInput.value.trim();
                if (!query) {
                    statusMsg.textContent = 'Masukkan nama tempat wisata yang ingin dicari.';
                    return;
                }

                searchBtn.disabled = true;
                searchBtn.textContent = 'Mencari...';
                statusMsg.textContent = 'Mencari lokasi...';
                resultsBox.classList.remove('show');
                resultsBox.innerHTML = '';

                try {
                    const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=5&countrycodes=id&accept-language=id&q=${encodeURIComponent(query)}`;
                    const response = await fetch(url, {
                        headers: { 'Accept': 'application/json' }
                    });

                    if (!response.ok) {
                        throw new Error('Gagal menghubungi server peta.');
                    }

                    const data = await response.json();

                    if (!Array.isArray(data) || data.length === 0) {
                        statusMsg.textContent = 'Lokasi tidak ditemukan. Coba tambahkan nama kota atau kabupaten.';
                        return;
                    }

                    statusMsg.textContent = `Ditemukan ${data.length} hasil.`;

                    data.forEach(function (item) {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'osm-result-item';
                        btn.innerHTML = `
                            <span class="osm-result-name">${item.display_name}</span>
                            <span class="osm-result-coords">Lat: ${Number(item.lat).toFixed(6)}, Lng: ${Number(item.lon).toFixed(6)}</span>
                        `;

                        btn.addEventListener('click', function () {
                            setCoordinate(item.lat, item.lon, 15);
                            resultsBox.classList.remove('show');
                            statusMsg.textContent = 'Koordinat berhasil diperbarui.';
                        });

                        resultsBox.appendChild(btn);
                    });

                    resultsBox.classList.add('show');
                } catch (err) {
                    statusMsg.textContent = 'Terjadi kendala saat mencari lokasi. Silakan coba lagi.';
                } finally {
                    searchBtn.disabled = false;
                    searchBtn.textContent = 'Cari';
                }
            }

            searchBtn.addEventListener('click', searchCoordinate);

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchCoordinate();
                }
            });
        });
    </script>
@endsection
