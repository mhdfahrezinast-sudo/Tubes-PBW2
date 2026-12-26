@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    <style>
        .od-sum { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .od-sum > div { padding: 18px 20px; background: #fff; border: 1px solid var(--sj-line); border-radius: 14px; }
        .od-sum span { display: block; font-size: 13px; color: var(--sj-muted); }
        .od-sum strong { display: block; margin-top: 4px; font-size: 26px; font-weight: 800; letter-spacing: -0.02em; }
        .od-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .od-chips a { padding: 8px 16px; border: 1px solid var(--sj-line); border-radius: 999px; background: #fff; font-size: 14px; font-weight: 600; color: var(--sj-ink); text-decoration: none; }
        .od-chips a:hover { background: var(--sj-mint); }
        .od-chips a.is-active { background: var(--sj-green); border-color: var(--sj-green); color: var(--sj-on-green); font-weight: 800; }
        .od-st { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .od-st-pending { background: #fef3c7; color: #92400e; }
        .od-st-paid { background: var(--sj-mint-deep); color: #14532d; }
        .od-st-cancelled, .od-st-expired { background: #fee2e2; color: #991b1b; }
        .od-code { font-family: monospace; font-size: 13px; font-weight: 700; }
        .od-sub { display: block; margin-top: 2px; font-size: 13px; color: var(--sj-muted); }
    </style>

    @php
        $rp = fn ($n) => 'Rp' . number_format((float) $n, 0, ',', '.');
        $labels = ['pending' => 'Menunggu pembayaran', 'paid' => 'Lunas', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];
        $current = request('status');
    @endphp

    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>Pesanan Tiket</h1>
                <p>
                    {{ auth()->user()->role === 'admin'
                        ? 'Seluruh pesanan tiket dan sewa kendaraan di semua destinasi.'
                        : 'Pesanan tiket dan sewa kendaraan di destinasi milikmu.' }}
                </p>
            </div>
        </div>

        <div class="od-sum">
            <div><span>Pesanan lunas</span><strong>{{ $summary['paid'] }}</strong></div>
            <div><span>Menunggu pembayaran</span><strong>{{ $summary['pending'] }}</strong></div>
            <div><span>Pendapatan (lunas)</span><strong>{{ $rp($summary['revenue']) }}</strong></div>
        </div>

        <nav class="od-chips" aria-label="Filter status">
            <a href="{{ route('admin.orders.index') }}" class="{{ $current ? '' : 'is-active' }}">Semua</a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="{{ $current === 'pending' ? 'is-active' : '' }}">Menunggu</a>
            <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="{{ $current === 'paid' ? 'is-active' : '' }}">Lunas</a>
            <a href="{{ route('admin.orders.index', ['status' => 'batal']) }}" class="{{ $current === 'batal' ? 'is-active' : '' }}">Batal</a>
        </nav>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pemesan</th>
                        <th>Destinasi</th>
                        <th>Kunjungan</th>
                        <th>Tiket</th>
                        <th>Kendaraan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php $customer = $customers[$order['user_id']] ?? null; @endphp
                        <tr>
                            <td><span class="od-code">{{ $order['booking_code'] }}</span></td>
                            <td>
                                <strong>{{ $customer->name ?? 'Pengguna #' . $order['user_id'] }}</strong>
                                @if (!empty($customer->phone))
                                    <a class="od-sub" target="_blank" rel="noopener"
                                        href="https://wa.me/62{{ ltrim(preg_replace('/^(\+62|62)/', '', $customer->phone), '0') }}">
                                        {{ $customer->phone }}
                                    </a>
                                @endif
                            </td>
                            <td>{{ $order['destination_name'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($order['visit_date'])->translatedFormat('d M Y') }}</td>
                            <td>{{ $order['quantity'] }} tiket</td>
                            <td>
                                @if (!empty($order['vehicle_name']))
                                    {{ $order['vehicle_name'] }}
                                    <span class="od-sub">{{ $order['rental_quantity'] }} unit</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td><strong>{{ $rp($order['total_price']) }}</strong></td>
                            <td>
                                <span class="od-st od-st-{{ $order['status'] }}">
                                    {{ $labels[$order['status']] ?? $order['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="vehicle-empty-cell">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection