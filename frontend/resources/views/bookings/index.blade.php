@extends('layouts.app')

@section('title', 'Booking Saya - SobatJalan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">

    @php
        $statusLabels = [
            'pending'   => 'Menunggu pembayaran',
            'paid'      => 'Lunas',
            'cancelled' => 'Dibatalkan',
            'expired'   => 'Kedaluwarsa',
        ];
    @endphp

    <div class="bk-page">
        <h1>Booking Saya</h1>

        @if (session('success'))
            <div class="bk-alert bk-alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($bookings as $booking)
            <a href="{{ route('bookings.show', $booking['id']) }}" class="bk-card">
                <div>
                    <strong>{{ $booking['destination_name'] }}</strong>
                    <p>{{ $booking['booking_code'] }}</p>
                    <p>
                        {{ \Carbon\Carbon::parse($booking['visit_date'])->translatedFormat('d F Y') }}
                        · {{ $booking['quantity'] }} tiket
                    </p>
                </div>
                <div class="bk-card-right">
                    <strong>Rp{{ number_format((float) $booking['total_price'], 0, ',', '.') }}</strong>
                    <span class="bk-status bk-status-{{ $booking['status'] }}">
                        {{ $statusLabels[$booking['status']] ?? $booking['status'] }}
                    </span>
                </div>
            </a>
        @empty
            <div class="bk-empty">
                <p>Kamu belum punya booking.</p>
                <a href="{{ route('destinations.index') }}" class="booking-button">Jelajahi destinasi</a>
            </div>
        @endforelse
    </div>
@endsection
