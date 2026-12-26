@extends('layouts.admin')

@section('title', 'Kelola Destinasi')

@section('content')
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Kelola Destinasi Wisata</h1>
                <p>Daftar seluruh objek wisata beserta harga tiket, kuota harian, dan status aktif.</p>
            </div>
            <a href="{{ route('admin.destinations.create') }}" class="btn-admin-primary">+ Tambah Destinasi</a>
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
                        <th>Gambar</th>
                        <th>Nama Destinasi</th>
                        <th>Kategori</th>
                        <th>Kota / Provinsi</th>
                        <th>Harga Tiket</th>
                        <th>Kuota/Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destinations as $destination)
                        <tr>
                            <td>
                                @if (!empty($destination['image_url']))
                                    <img src="{{ $destination['image_url'] }}" alt="{{ $destination['name'] }}"
                                        class="admin-thumb">
                                @else
                                    <div class="admin-thumb"></div>
                                @endif
                            </td>
                            <td><strong>{{ $destination['name'] }}</strong></td>
                            <td>{{ $destination['category']['name'] ?? '-' }}</td>
                            <td>{{ $destination['city'] }}, {{ $destination['province'] }}</td>
                            <td>Rp{{ number_format($destination['ticket_price'], 0, ',', '.') }}</td>
                            <td>{{ $destination['quota_per_day'] }} tiket</td>
                            <td>
                                @if ($destination['status'])
                                    <span class="badge-active">Aktif</span>
                                @else
                                    <span class="badge-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('destinations.detail', $destination['slug']) }}"
                                        class="btn-sm-edit">Detail</a>
                                    <a href="{{ route('admin.destinations.edit', $destination['id']) }}"
                                        class="btn-sm-edit">Edit</a>
                                    <form action="{{ route('admin.destinations.destroy', $destination['id']) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm-delete"
                                            onclick="return confirm('Hapus destinasi ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="vehicle-empty-cell">Belum ada data destinasi wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection