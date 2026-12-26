@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Kelola Kategori Wisata</h1>
                <p>Tambah, ubah, dan hapus kategori untuk pengelompokan destinasi wisata.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="btn-admin-primary">+ Tambah Kategori</a>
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
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Destinasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category['id'] }}</td>
                            <td><strong>{{ $category['name'] }}</strong></td>
                            <td>{{ $category['slug'] }}</td>
                            <td>{{ $category['destinations_count'] ?? 0 }} wisata</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.categories.edit', $category['id']) }}"
                                        class="btn-sm-edit">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category['id']) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-sm-delete"
                                            onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="vehicle-empty-cell">Belum ada data kategori wisata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection