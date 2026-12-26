@extends('layouts.admin')

@section('title', 'Tambah Kendaraan')

@section('content')
    <div class="admin-container-sm">
        <a href="{{ route('admin.vehicles.index') }}" class="admin-back">&larr; Kembali ke Daftar Kendaraan</a>

        <div class="admin-header">
            <div>
                <h1>Tambah Kendaraan Rental</h1>
                <p>Tambahkan unit motor atau mobil baru pada destinasi wisata Anda.</p>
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

        @if (auth()->user()->role === 'pemilik_wisata' && count($destinations) === 0)
            <div class="admin-alert-warning">
                Anda belum memiliki destinasi wisata. Silakan
                <a href="{{ route('admin.destinations.create') }}">tambah destinasi terlebih dahulu</a>
                sebelum menambahkan kendaraan rental.
            </div>
        @endif

        <div class="admin-card">
            <form action="{{ route('admin.vehicles.store') }}" method="POST" class="admin-form">
                @csrf

                <div class="admin-field">
                    <label for="destination_id">Destinasi Wisata</label>
                    <select id="destination_id" name="destination_id" required>
                        <option value="">-- Pilih Destinasi Wisata --</option>
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination['id'] }}"
                                {{ old('destination_id') == $destination['id'] ? 'selected' : '' }}>
                                {{ $destination['name'] }} ({{ $destination['city'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="name">Nama Kendaraan</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Contoh: Honda Vario 160" required>
                    </div>

                    <div class="admin-field">
                        <label for="type">Jenis Kendaraan</label>
                        <select id="type" name="type" required>
                            <option value="motor" {{ old('type') === 'motor' ? 'selected' : '' }}>Motor</option>
                            <option value="mobil" {{ old('type') === 'mobil' ? 'selected' : '' }}>Mobil</option>
                        </select>
                    </div>
                </div>

                <div class="admin-form-grid-3">
                    <div class="admin-field">
                        <label for="plate_number">Nomor Plat</label>
                        <input type="text" id="plate_number" name="plate_number" value="{{ old('plate_number') }}"
                            placeholder="D 1234 ABC" required>
                    </div>

                    <div class="admin-field">
                        <label for="daily_price">Harga Sewa / Hari (Rp)</label>
                        <input type="number" id="daily_price" name="daily_price"
                            value="{{ old('daily_price', 75000) }}" min="10000" step="1000" required>
                    </div>

                    <div class="admin-field">
                        <label for="stock">Jumlah Stok Unit</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', 1) }}" min="0"
                            required>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="description">Deskripsi / Kelengkapan</label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Contoh: Termasuk 2 helm SNI dan jas hujan.">{{ old('description') }}</textarea>
                </div>

                <label class="admin-checkbox">
                    <input type="checkbox" name="is_available" value="1"
                        {{ old('is_available', true) ? 'checked' : '' }}>
                    <span>Tersedia untuk disewa</span>
                </label>

                <div class="admin-form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Kendaraan</button>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection