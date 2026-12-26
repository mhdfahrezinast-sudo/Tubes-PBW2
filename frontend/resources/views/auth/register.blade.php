@extends('layouts.auth')

@section('title', 'Daftar - SobatJalan')

@section('content')
    <h1>Buat akun</h1>
    <p class="au-sub">Daftar gratis untuk mulai memesan tiket wisata dan sewa kendaraan.</p>

    @if ($errors->any())
        <div class="au-alert au-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.process') }}" class="au-form" novalidate>
        @csrf

        <div class="au-field">
            <label for="name">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="password">Kata sandi</label>
            <div class="au-pass">
                <input id="password" type="password" name="password" autocomplete="new-password" required
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <button type="button" class="au-eye" data-toggle="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
        </div>

        <div class="au-field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                required>
        </div>

        <button type="submit" class="au-submit">Daftar</button>
    </form>

    <p class="au-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

    {{-- Muncul otomatis setelah route pendaftaran pemilik dibuat. --}}
    @if (Route::has('register.owner'))
        <div class="au-owner">
            <strong>Punya tempat wisata?</strong>
            <a href="{{ route('register.owner') }}">Daftar sebagai pemilik wisata</a>
        </div>
    @endif
@endsection