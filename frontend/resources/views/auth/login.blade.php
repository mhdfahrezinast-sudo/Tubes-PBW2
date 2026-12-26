@extends('layouts.auth')

@section('title', 'Masuk - SobatJalan')

@section('content')
    <h1>Masuk</h1>
    <p class="au-sub">Selamat datang kembali. Masuk untuk memesan tiket dan melihat bookingmu.</p>

    @if (session('success'))
        <div class="au-alert au-alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="au-alert au-alert-error" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.process') }}" class="au-form" novalidate>
        @csrf

        <div class="au-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                autofocus class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
        </div>

        <div class="au-field">
            <label for="password">Kata sandi</label>
            <div class="au-pass">
                <input id="password" type="password" name="password" autocomplete="current-password" required
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <button type="button" class="au-eye" data-toggle="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
        </div>

        <button type="submit" class="au-submit">Masuk</button>
    </form>

    <p class="au-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection