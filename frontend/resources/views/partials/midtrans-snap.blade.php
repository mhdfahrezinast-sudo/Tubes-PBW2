@php
    $clientKey = config('services.midtrans.client_key', env('MIDTRANS_CLIENT_KEY', ''));
    $isProd = filter_var(config('services.midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false)), FILTER_VALIDATE_BOOLEAN);
    $snapScriptUrl = $isProd
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp

@if (!empty($clientKey))
    <script src="{{ $snapScriptUrl }}" data-client-key="{{ $clientKey }}"></script>
@endif

<script>
    window.payWithMidtransSnap = function (snapToken, callbacks = {}) {
        if (!snapToken) {
            alert('Snap token belum tersedia. Pastikan MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY sudah terisi.');
            return;
        }

        if (typeof window.snap === 'undefined') {
            alert('Script Midtrans Snap belum termuat. Cek MIDTRANS_CLIENT_KEY dan koneksi internet.');
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                if (typeof callbacks.onSuccess === 'function') {
                    callbacks.onSuccess(result);
                } else {
                    alert('Pembayaran berhasil!');
                    window.location.reload();
                }
            },
            onPending: function (result) {
                if (typeof callbacks.onPending === 'function') {
                    callbacks.onPending(result);
                } else {
                    alert('Pembayaran menunggu penyelesaian.');
                    window.location.reload();
                }
            },
            onError: function (result) {
                if (typeof callbacks.onError === 'function') {
                    callbacks.onError(result);
                } else {
                    alert('Pembayaran gagal diproses.');
                }
            },
            onClose: function () {
                if (typeof callbacks.onClose === 'function') {
                    callbacks.onClose();
                }
            }
        });
    };
</script>