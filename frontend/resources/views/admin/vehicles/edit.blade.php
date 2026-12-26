@extends('layouts.admin')

@section('title', 'Edit Kendaraan')

@section('content')
    <div class="admin-container-sm">
        <a href="{{ route('admin.vehicles.index') }}" class="admin-back">&larr; Kembali ke Daftar Kendaraan</a>

        <div class="admin-header">
            <div>
                <h1>Edit Kendaraan Rental</h1>
                <p>Perbarui informasi armada, harga sewa harian, maupun ketersediaan stok.</p>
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
            <form action="{{ route('admin.vehicles.update', $vehicle['id']) }}" method="POST" class="admin-form">
                @csrf
                @method('PUT')

                <div class="admin-field">
                    <label for="destination_id">Destinasi Wisata</label>
                    <select id="destination_id" name="destination_id" required>
                        <option value="">-- Pilih Destinasi Wisata --</option>
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination['id'] }}"
                                {{ old('destination_id', $vehicle['destination_id']) == $destination['id'] ? 'selected' : '' }}>
                                {{ $destination['name'] }} ({{ $destination['city'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="name">Nama Kendaraan</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $vehicle['name']) }}"
                            required>
                    </div>

                    <div class="admin-field">
                        <label for="type">Jenis Kendaraan</label>
                        <select id="type" name="type" required>
                            <option value="motor" {{ old('type', $vehicle['type']) === 'motor' ? 'selected' : '' }}>
                                Motor</option>
                            <option value="mobil" {{ old('type', $vehicle['type']) === 'mobil' ? 'selected' : '' }}>
                                Mobil</option>
                        </select>
                    </div>
                </div>

                <div class="admin-form-grid-3">
                    <div class="admin-field">
                        <label for="plate_number">Nomor Plat</label>
                        <input type="text" id="plate_number" name="plate_number"
                            value="{{ old('plate_number', $vehicle['plate_number']) }}" required>
                    </div>

                    <div class="admin-field">
                        <label for="daily_price">Harga Sewa / Hari (Rp)</label>
                        <input type="number" id="daily_price" name="daily_price"
                            value="{{ old('daily_price', (int) $vehicle['daily_price']) }}" min="10000"
                            step="1000" required>
                    </div>

                    <div class="admin-field">
                        <label for="stock">Jumlah Stok Unit</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $vehicle['stock']) }}"
                            min="0" required>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="description">Deskripsi / Kelengkapan</label>
                    <textarea id="description" name="description" rows="4">{{ old('description', $vehicle['description']) }}</textarea>
                </div>

                <label class="admin-checkbox">
                    <input type="checkbox" name="is_available" value="1"
                        {{ old('is_available', $vehicle['is_available']) ? 'checked' : '' }}>
                    <span>Tersedia untuk disewa</span>
                </label>

                <div class="admin-form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui Kendaraan</button>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection