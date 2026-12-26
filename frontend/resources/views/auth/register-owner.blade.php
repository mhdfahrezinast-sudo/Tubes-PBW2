@extends('layouts.auth')

@section('title', 'Daftar Mitra - SobatJalan')

@section('content')
    <h1>Daftar sebagai pemilik wisata</h1>
    <p class="au-sub">Kelola destinasi, tiket, dan kendaraan rentalmu di SobatJalan.</p>

    @if ($errors->any())
        <div class="au-alert au-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.owner.process') }}" class="au-form" novalidate>
        @csrf

        <div class="au-field">
            <label for="name">Nama penanggung jawab</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="business_name">Nama tempat wisata atau usaha</label>
            <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" required
                class="{{ $errors->has('business_name') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="phone">Nomor HP</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel"
                placeholder="081234567890" required class="{{ $errors->has('phone') ? 'is-invalid' : '' }}">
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

        <button type="submit" class="au-submit">Kirim pendaftaran</button>
    </form>

    <div class="au-owner">
        <strong>Setelah dikirim</strong>
        <span>Admin akan meninjau pendaftaranmu. Selama menunggu, kamu bisa masuk sebagai pengguna biasa.</span>
    </div>

    <p class="au-switch">Hanya ingin memesan tiket? <a href="{{ route('register') }}">Daftar sebagai pengguna</a></p>
@endsection