<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class MidtransPaymentController extends Controller
{
    // Samakan dengan PENDING_HOLD_MINUTES di BookingController.
    private const PENDING_HOLD_MINUTES = 60;

    public function __construct(private readonly MidtransService $midtrans)
    {
    }

    /**
     * Buat (atau ambil kembali) Snap token untuk satu booking milik user.
     * Nominal selalu dihitung dari data booking di database, bukan dari request.
     */
    public function pay(Request $request, int $id): JsonResponse
    {
        $booking = $this->findOwned($request, $id);
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan.'], 404);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking ini tidak bisa dibayar (status: ' . $booking->status . ').',
            ], 422);
        }

        $expiresAt = Carbon::parse($booking->created_at)->addMinutes(self::PENDING_HOLD_MINUTES);
        $minutesLeft = (int) floor(now()->diffInMinutes($expiresAt, false));

        if ($minutesLeft < 2) {
            return response()->json([
                'message' => 'Batas waktu pembayaran sudah lewat. Silakan buat booking baru.',
            ], 422);
        }

        // Token yang sama dipakai ulang, karena order_id yang sama tidak boleh dibuat dua kali.
        if (!empty($booking->snap_token)) {
            return response()->json(['snap_token' => $booking->snap_token]);
        }

        $request->validate([
            'customer_name'  => ['nullable', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email'],
        ]);

        $destinationName = (string) DB::table('destinations')
            ->where('id', $booking->destination_id)
            ->value('name');

        $items = [[
            'id'       => 'TIKET-' . $booking->destination_id,
            'price'    => (int) round((float) $booking->ticket_price),
            'quantity' => (int) $booking->quantity,
            'name'     => mb_substr('Tiket ' . $destinationName, 0, 50),
        ]];

        $rental = DB::table('vehicle_rentals as vr')
            ->join('vehicles as v', 'v.id', '=', 'vr.vehicle_id')
            ->where('vr.ticket_booking_id', $booking->id)
            ->select('vr.*', 'v.name as vehicle_name')
            ->first();

        if ($rental) {
            $items[] = [
                'id'       => 'SEWA-' . $rental->vehicle_id,
                'price'    => (int) round((float) $rental->total_price),
                'quantity' => 1,
                'name'     => mb_substr('Sewa ' . $rental->vehicle_name . ' x' . $rental->quantity, 0, 50),
            ];
        }

        // Midtrans mewajibkan jumlah item_details sama dengan gross_amount.
        $grossAmount = (int) array_sum(array_map(
            fn ($item) => $item['price'] * $item['quantity'],
            $items
        ));

        try {
            $snap = $this->midtrans->createSnapToken([
                'transaction_details' => [
                    'order_id'     => $booking->booking_code,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $request->input('customer_name', 'Wisatawan SobatJalan'),
                    'email'      => $request->input('customer_email', 'wisatawan@sobatjalan.local'),
                ],
                'item_details'  => $items,
                // Transaksi Snap kedaluwarsa bersamaan dengan masa tahan kuota.
                'custom_expiry' => [
                    'expiry_duration' => $minutesLeft,
                    'unit'            => 'minute',
                ],
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Gagal membuat transaksi pembayaran.'], 502);
        }

        DB::table('bookings')->where('id', $booking->id)->update([
            'snap_token' => $snap['token'],
            'updated_at' => now(),
        ]);

        return response()->json(['snap_token' => $snap['token']]);
    }

    /**
     * Webhook dari Midtrans (publik, diamankan oleh signature_key).
     */
    public function handleNotification(Request $request): JsonResponse
    {
        $orderId     = (string) $request->input('order_id', '');
        $statusCode  = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signature   = (string) $request->input('signature_key', '');

        if (!$this->midtrans->isValidSignature($orderId, $statusCode, $grossAmount, $signature)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $booking = DB::table('bookings')->where('booking_code', $orderId)->first();
        if (!$booking) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        if ((int) round((float) $grossAmount) !== (int) round((float) $booking->total_price)) {
            return response()->json(['message' => 'Nominal tidak sesuai.'], 422);
        }

        $status = $this->applyStatus(
            $booking,
            (string) $request->input('transaction_status', ''),
            (string) $request->input('fraud_status', '')
        );

        return response()->json(['message' => 'OK', 'status' => $status]);
    }

    /**
     * Tanya status langsung ke Midtrans. Dipakai saat pengembangan lokal,
     * karena Midtrans tidak bisa mengirim webhook ke 127.0.0.1.
     */
    public function sync(Request $request, int $id): JsonResponse
    {
        $booking = $this->findOwned($request, $id);
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan.'], 404);
        }

        try {
            $remote = $this->midtrans->getStatus($booking->booking_code);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Gagal menghubungi Midtrans.',
                'status'  => $booking->status,
            ], 502);
        }

        // Belum ada transaksi di Midtrans (jendela pembayaran belum pernah dibuka).
        if ($remote === null) {
            return response()->json([
                'message' => 'Belum ada transaksi pembayaran.',
                'status'  => $booking->status,
            ]);
        }

        $status = $this->applyStatus(
            $booking,
            (string) ($remote['transaction_status'] ?? ''),
            (string) ($remote['fraud_status'] ?? '')
        );

        return response()->json(['status' => $status]);
    }

    private function findOwned(Request $request, int $id): ?object
    {
        $userId = (int) $request->header('X-USER-ID');
        if ($userId <= 0) {
            return null;
        }

        return DB::table('bookings')->where('id', $id)->where('user_id', $userId)->first();
    }

    /**
     * Terjemahkan status Midtrans ke status booking, lalu simpan.
     * Booking yang sudah lunas tidak diturunkan lagi.
     */
    private function applyStatus(object $booking, string $transactionStatus, string $fraudStatus): string
    {
        $new = match ($transactionStatus) {
            'capture'                   => $fraudStatus === 'accept' ? 'paid' : ($fraudStatus === 'challenge' ? 'pending' : 'cancelled'),
            'settlement'                => 'paid',
            'pending'                   => 'pending',
            'deny', 'cancel', 'failure' => 'cancelled',
            'expire'                    => 'expired',
            default                     => null,
        };

        if ($new === null || $booking->status === 'paid' || $new === $booking->status) {
            return $booking->status;
        }

        if ($new !== 'paid' && $booking->status !== 'pending') {
            return $booking->status;
        }

        DB::table('bookings')->where('id', $booking->id)->update([
            'status'     => $new,
            'updated_at' => now(),
        ]);

        return $new;
    }
}