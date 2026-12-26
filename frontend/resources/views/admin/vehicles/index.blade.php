@extends('layouts.admin')

@section('title', 'Kelola Kendaraan')

@section('content')
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Kelola Kendaraan Rental</h1>
                <p>Daftar armada motor dan mobil yang tersedia untuk disewa di lokasi wisata.</p>
            </div>
            <a href="{{ route('admin.vehicles.create') }}" class="btn-admin-primary">+ Tambah Kendaraan</a>
        </div>

        @if (session('success'))
            <div class="admin-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="admin-alert-error">{{ session('error') }}</div>
        @endif

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama Kendaraan</th>
                        <th>Jenis</th>
                        <th>Nomor Plat</th>
                        <th>Destinasi Wisata</th>
                        <th>Harga / Hari</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehicles as $vehicle)
                        <tr>
                            <td><strong>{{ $vehicle['name'] }}</strong></td>
                            <td><span class="vehicle-type-badge">{{ $vehicle['type'] }}</span></td>
                            <td><span class="vehicle-plate">{{ $vehicle['plate_number'] }}</span></td>
                            <td>{{ $vehicle['destination']['name'] ?? '-' }}</td>
                            <td>Rp{{ number_format($vehicle['daily_price'], 0, ',', '.') }}</td>
                            <td>{{ $vehicle['stock'] }} unit</td>
                            <td>
                                @if ($vehicle['is_available'] && $vehicle['stock'] > 0)
                                    <span class="badge-active">Tersedia</span>
                                @else
                                    <span class="badge-inactive">Tidak Tersedia</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle['id']) }}"
                                        class="btn-sm-edit">Edit</a>
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm-delete"
                                            onclick="return confirm('Hapus kendaraan ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="vehicle-empty-cell">Belum ada data kendaraan rental.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection