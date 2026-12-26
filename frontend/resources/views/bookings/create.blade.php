@extends('layouts.app')

@section('title', 'Pesan Tiket ' . $destination['name'] . ' - SobatJalan')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/bookings.css') }}">

    <div class="bk-page bk-wide">
        <a href="{{ route('destinations.detail', $destination['slug']) }}" class="detail-back">
            ← Kembali ke {{ $destination['name'] }}
        </a>

        <h1>Pesan Tiket</h1>

        <div class="bk-create">

            <!-- RINGKASAN DESTINASI -->
            <section class="bk-summary">
                @if (!empty($destination['image_url']))
                    <img src="{{ $destination['image_url'] }}" alt="{{ $destination['name'] }}">
                @endif

                <h2>{{ $destination['name'] }}</h2>
                <p>📍 {{ $destination['address'] }}, {{ $destination['city'] }}, {{ $destination['province'] }}</p>

                <dl class="bk-rows">
                    <div>
                        <dt>Harga tiket</dt>
                        <dd>Rp{{ number_format($destination['ticket_price'], 0, ',', '.') }} / orang</dd>
                    </div>
                    <div>
                        <dt>Kuota harian</dt>
                        <dd>{{ $destination['quota_per_day'] }} pengunjung</dd>
                    </div>
                </dl>
            </section>

            <!-- FORM -->
            <section class="bk-form-card">
                @if ($errors->any())
                    <div class="bk-alert bk-alert-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm"
                    data-ticket-price="{{ $destination['ticket_price'] }}">
                    @csrf
                    <input type="hidden" name="destination_id" value="{{ $destination['id'] }}">

                    <div class="bk-field">
                        <label for="visit_date">Tanggal kunjungan</label>
                        <input type="date" id="visit_date" name="visit_date" min="{{ date('Y-m-d') }}"
                            value="{{ old('visit_date') }}" required>
                    </div>

                    <div class="bk-field">
                        <label for="quantity">Jumlah tiket</label>
                        <input type="number" id="quantity" name="quantity" min="1"
                            max="{{ min((int) $destination['quota_per_day'], 50) }}"
                            value="{{ old('quantity', 1) }}" required>
                    </div>

                    @if (!empty($vehicles))
                        <label class="bk-check">
                            <input type="checkbox" id="rentalToggle" {{ old('rental.vehicle_id') ? 'checked' : '' }}>
                            Sewa kendaraan (opsional)
                        </label>

                        <div id="rentalBox" class="bk-rental" hidden>
                            <div class="bk-field">
                                <label for="rental_vehicle">Kendaraan</label>
                                <select id="rental_vehicle" name="rental[vehicle_id]" disabled>
                                    <option value="">Pilih kendaraan</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle['id'] }}" data-price="{{ $vehicle['daily_price'] }}"
                                            {{ old('rental.vehicle_id') == $vehicle['id'] ? 'selected' : '' }}>
                                            {{ $vehicle['name'] }} · Rp{{ number_format($vehicle['daily_price'], 0, ',', '.') }}/hari
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="bk-field">
                                <label for="rental_quantity">Jumlah unit</label>
                                <input type="number" id="rental_quantity" name="rental[quantity]" min="1"
                                    max="10" value="{{ old('rental.quantity', 1) }}" disabled>
                            </div>

                            <div class="bk-field">
                                <label for="rental_end">Sewa sampai tanggal</label>
                                <input type="date" id="rental_end" name="rental[end_date]"
                                    value="{{ old('rental.end_date') }}" disabled>
                                <small>Sewa dimulai di tanggal kunjungan. Kosongkan untuk 1 hari.</small>
                            </div>
                        </div>
                    @endif

                    <div class="bk-total">
                        <span>Total</span>
                        <strong id="bookingTotal">Rp0</strong>
                    </div>

                    <button type="submit" class="booking-button bk-submit">Buat Booking</button>

                    <small class="booking-note">
                        Pembayaran online akan segera tersedia. Booking dibuat dengan status menunggu pembayaran.
                    </small>
                </form>
            </section>

        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('bookingForm');
            if (!form) return;

            const ticketPrice = parseFloat(form.dataset.ticketPrice) || 0;
            const visit = form.querySelector('[name="visit_date"]');
            const qty = form.querySelector('[name="quantity"]');
            const toggle = document.getElementById('rentalToggle');
            const box = document.getElementById('rentalBox');
            const vehicle = form.querySelector('[name="rental[vehicle_id]"]');
            const rentalQty = form.querySelector('[name="rental[quantity]"]');
            const rentalEnd = form.querySelector('[name="rental[end_date]"]');
            const totalEl = document.getElementById('bookingTotal');

            const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

            function rentalDays() {
                if (!visit.value || !rentalEnd || !rentalEnd.value) return 1;
                const diff = (new Date(rentalEnd.value) - new Date(visit.value)) / 86400000 + 1;
                return diff >= 1 ? Math.round(diff) : 1;
            }

            function update() {
                let total = ticketPrice * (parseInt(qty.value) || 0);
                const rentalOn = toggle && toggle.checked;

                if (box) {
                    box.hidden = !rentalOn;
                    [vehicle, rentalQty, rentalEnd].forEach((el) => { if (el) el.disabled = !rentalOn; });
                }

                if (rentalOn && vehicle && vehicle.value) {
                    const price = parseFloat(vehicle.selectedOptions[0].dataset.price) || 0;
                    total += price * (parseInt(rentalQty.value) || 0) * rentalDays();
                }

                totalEl.textContent = rupiah(total);
            }

            visit.addEventListener('change', () => {
                if (rentalEnd) rentalEnd.min = visit.value;
                update();
            });

            [qty, toggle, vehicle, rentalQty, rentalEnd].forEach((el) => {
                if (!el) return;
                el.addEventListener('input', update);
                el.addEventListener('change', update);
            });

            if (rentalEnd && visit.value) rentalEnd.min = visit.value;
            update();
        })();
    </script>
@endsection
