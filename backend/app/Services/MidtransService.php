<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function createSnapToken(array $payload): array
    {
        $serverKey = $this->serverKey();

        $snapUrl = $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->post($snapUrl, $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal membuat transaksi Midtrans Snap: ' . ($response->json('error_messages.0') ?? $response->body())
            );
        }

        $token = (string) $response->json('token', '');
        if ($token === '') {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap token.');
        }

        return [
            'token' => $token,
            'redirect_url' => (string) $response->json('redirect_url', ''),
        ];
    }

    /**
     * Ambil status transaksi langsung dari Midtrans (Get Status API).
     * Mengembalikan null kalau order belum pernah dibuat di Midtrans.
     */
    public function getStatus(string $orderId): ?array
    {
        $baseUrl = $this->isProduction()
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->get($baseUrl . '/v2/' . rawurlencode($orderId) . '/status');

        $data = $response->json();

        // Midtrans membalas HTTP 200 dengan status_code 404 di dalam body untuk order yang tidak ada.
        if (!is_array($data) || (string) ($data['status_code'] ?? '') === '404' || empty($data['transaction_status'])) {
            return null;
        }

        return $data;
    }

    /**
     * Verifikasi signature_key notifikasi: SHA512(order_id + status_code + gross_amount + kunci).
     * Kunci utamanya Signature Secret Key. Server Key tetap diterima sebagai cadangan
     * selama masa peralihan. Hapus cadangan itu kalau sudah tidak perlu.
     */
    public function isValidSignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        if ($signatureKey === '') {
            return false;
        }

        $keys = array_filter([
            $this->signatureKey(),
            $this->serverKey(false),
        ], fn ($key) => $key !== '');

        foreach ($keys as $key) {
            $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $key);

            if (hash_equals($expected, strtolower($signatureKey))) {
                return true;
            }
        }

        return false;
    }

    public function mapTransactionStatus(?string $transactionStatus, ?string $fraudStatus = null): string
    {
        if ($transactionStatus === 'capture') {
            return ($fraudStatus === 'accept') ? 'paid' : 'pending';
        }

        if ($transactionStatus === 'settlement') {
            return 'paid';
        }

        if (in_array($transactionStatus, ['deny', 'cancel'], true)) {
            return 'cancelled';
        }

        if ($transactionStatus === 'expire') {
            return 'expired';
        }

        return 'pending';
    }

    private function serverKey(bool $required = true): string
    {
        $key = trim((string) config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY', '')));

        if ($required && $key === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diatur di file .env.');
        }

        return $key;
    }

    private function signatureKey(): string
    {
        return trim((string) config('services.midtrans.signature_key', env('MIDTRANS_SIGNATURE_KEY', '')));
    }

    private function isProduction(): bool
    {
        return filter_var(
            config('services.midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false)),
            FILTER_VALIDATE_BOOLEAN
        );
    }
}