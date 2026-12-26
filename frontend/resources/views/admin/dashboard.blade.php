@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $firstName = explode(' ', trim($user->name))[0];
        $pendingOwners = $isAdmin ? \App\Models\User::where('owner_status', 'pending')->count() : 0;
    @endphp

    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Halo, {{ $firstName }}</h1>
                <p>Kamu masuk sebagai {{ $isAdmin ? 'admin' : 'pemilik wisata' }}. Pilih yang ingin dikelola.</p>
            </div>

            @can('kelola-destinasi')
                <a href="{{ route('admin.destinations.create') }}" class="btn-admin-primary">+ Tambah Destinasi</a>
            @endcan
        </div>

        <div class="dash-grid">
            @can('kelola-destinasi')
                <a href="{{ route('admin.destinations.index') }}" class="dash-card">
                    <span class="dash-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    <h3>Kelola Destinasi</h3>
                    <p>
                        {{ $user->role === 'pemilik_wisata'
                            ? 'Tambah, ubah, dan hapus data destinasi wisata milik Anda.'
                            : 'Tambah, ubah, dan hapus data destinasi wisata.' }}
                    </p>
                </a>

                <a href="{{ route('admin.vehicles.index') }}" class="dash-card">
                    <span class="dash-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 17h14M3 13l2-6h14l2 6v4H3z" />
                            <circle cx="7.5" cy="17" r="1.5" />
                            <circle cx="16.5" cy="17" r="1.5" />
                        </svg>
                    </span>
                    <h3>Kelola Kendaraan Rental</h3>
                    <p>
                        {{ $user->role === 'pemilik_wisata'
                            ? 'Tambah dan kelola armada motor atau mobil rental di destinasi Anda.'
                            : 'Atur armada kendaraan rental untuk setiap destinasi wisata.' }}
                    </p>
                </a>
            @endcan

            @can('kelola-kategori')
                <a href="{{ route('admin.categories.index') }}" class="dash-card">
                    <span class="dash-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 12 12 20 4 12V4h8z" />
                            <circle cx="8.5" cy="8.5" r="1.2" />
                        </svg>
                    </span>
                    <h3>Kelola Kategori</h3>
                    <p>Atur kategori wisata yang tersedia.</p>
                </a>

                <a href="{{ route('admin.owners.index') }}" class="dash-card">
                    @if ($pendingOwners > 0)
                        <span class="dash-count">{{ $pendingOwners }}</span>
                    @endif
                    <span class="dash-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M19 8v6M22 11h-6" />
                        </svg>
                    </span>
                    <h3>Pendaftaran Mitra</h3>
                    <p>Tinjau pemilik wisata yang mendaftar, lalu setujui atau tolak.</p>
                </a>
            @endcan
        </div>
    </div>
@endsection