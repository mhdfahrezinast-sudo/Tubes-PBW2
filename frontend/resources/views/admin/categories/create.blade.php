@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="admin-container-sm">
        <a href="{{ route('admin.categories.index') }}" class="admin-back">&larr; Kembali ke Daftar Kategori</a>

        <div class="admin-header">
            <div>
                <h1>Tambah Kategori Baru</h1>
                <p>Slug kategori akan dibuat secara otomatis dari nama kategori.</p>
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
            <form action="{{ route('admin.categories.store') }}" method="POST" class="admin-form">
                @csrf

                <div class="admin-field">
                    <label for="name">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        placeholder="Contoh: Wisata Alam, Pantai, Edukasi" required>
                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Kategori</button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection