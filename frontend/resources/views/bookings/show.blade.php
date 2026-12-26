@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking['booking_code'] . ' - SobatJalan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">

    @php
        $statusLabels = [
            'pending' => 'Menunggu pembayaran',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
        ];
        $rp = fn($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
        $date = fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d F Y');
    @endphp

    <div class="bk-page">
        <a href="{{ route('bookings.index') }}" class="detail-back">← Kembali ke Booking Saya</a>

        @if (session('success'))
            <div class="bk-alert bk-alert-success">{{ session('success') }}</div>
        @endif

        <div class="bk-ticket">
            <div class="bk-ticket-head">
                <span>Kode booking</span>
                <h1>{{ $booking['booking_code'] }}</h1>
                <span class="bk-status bk-status-{{ $booking['status'] }}">
                    {{ $statusLabels[$booking['status']] ?? $booking['status'] }}
                </span>
            </div>

            <dl class="bk-rows">
                <div>
                    <dt>Destinasi</dt>
                    <dd>{{ $booking['destination_name'] }}</dd>
                </div>
                <div>
                    <dt>Lokasi</dt>
                    <dd>{{ $booking['destination_address'] ?? '-' }}, {{ $booking['destination_city'] ?? '' }}</dd>
                </div>
                <div>
                    <dt>Tanggal kunjungan</dt>
                    <dd>{{ $date($booking['visit_date']) }}</dd>
                </div>
                <div>
                    <dt>Jumlah tiket</dt>
                    <dd>{{ $booking['quantity'] }}</dd>
                </div>
                <div>
                    <dt>Harga tiket</dt>
                    <dd>{{ $rp($booking['ticket_price']) }} × {{ $booking['quantity'] }}</dd>
                </div>

                @if ($rental)
                    <div>
                        <dt>Kendaraan</dt>
                        <dd>{{ $rental['vehicle_name'] }} ({{ $rental['quantity'] }} unit)</dd>
                    </div>
                    <div>
                        <dt>Masa sewa</dt>
                        <dd>{{ $date($rental['start_date']) }} – {{ $date($rental['end_date']) }}</dd>
                    </div>
                    <div>
                        <dt>Biaya sewa</dt>
                        <dd>{{ $rp($rental['total_price']) }}</dd>
                    </div>
                @endif

                <div class="bk-rows-total">
                    <dt>Total</dt>
                    <dd>{{ $rp($booking['total_price']) }}</dd>
                </div>
            </dl>

            @if ($booking['status'] === 'pending')
                <div class="bk-pay">
                    <button type="button" id="payButton" class="bk-pay-btn"
                        data-pay-url="{{ route('bookings.pay', $booking['id']) }}"
                        data-sync-url="{{ route('bookings.sync', $booking['id']) }}">
                        Bayar sekarang
                    </button>
                    <p id="payMessage" class="bk-pay-msg" role="status"></p>
                </div>

                @include('partials.midtrans-snap')

                <script>
                    (function() {
                        const btn = document.getElementById('payButton');
                        const msg = document.getElementById('payMessage');
                        const csrf = '{{ csrf_token() }}';

                        const post = (url) => fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            },
                        }).then(async (r) => ({
                            ok: r.ok,
                            data: await r.json().catch(() => ({}))
                        }));

                        async function finish() {
                            msg.textContent = 'Memeriksa status pembayaran...';
                            await post(btn.dataset.syncUrl);
                            window.location.reload();
                        }

                        btn.addEventListener('click', async () => {
                            btn.disabled = true;
                            msg.textContent = 'Menyiapkan pembayaran...';

                            const res = await post(btn.dataset.payUrl);
                            if (!res.ok || !res.data.snap_token) {
                                msg.textContent = res.data.message || 'Gagal menyiapkan pembayaran.';
                                btn.disabled = false;
                                return;
                            }

                            msg.textContent = '';
                            window.payWithMidtransSnap(res.data.snap_token, {
                                onSuccess: finish,
                                onPending: finish,
                                onError: () => {
                                    msg.textContent = 'Pembayaran gagal diproses. Coba lagi.';
                                    btn.disabled = false;
                                },
                                onClose: () => {
                                    btn.disabled = false;
                                },
                            });
                        });
                    })();
                </script>
            @endif
        </div>
    </div>
@endsection
