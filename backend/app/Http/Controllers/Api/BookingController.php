<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    private const PENDING_HOLD_MINUTES = 60;

    /**
     * Hanya booking yang menahan stok/kuota: bukan cancelled/expired,
     * dan kalau masih pending, belum lewat batas waktu tahan.
     */
    private function holdingInventory($query, string $prefix = '')
    {
        return $query
            ->whereNotIn($prefix . 'status', self::INACTIVE_BOOKING_STATUSES)
            ->where(function ($q) use ($prefix) {
                $q->where($prefix . 'status', '!=', 'pending')
                ->orWhere($prefix . 'created_at', '>=', now()->subMinutes(self::PENDING_HOLD_MINUTES));
            });
    }

    // Booking dengan status ini tidak menghabiskan kuota / stok.
    private const INACTIVE_BOOKING_STATUSES = ['cancelled', 'expired'];

    /**
     * Riwayat booking milik user (dari header X-USER-ID).
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $this->userId($request);
        if (!$userId) {
            return $this->unauthorized();
        }

        $this->expireStale($userId);

        $bookings = DB::table('bookings as b')
            ->join('destinations as d', 'd.id', '=', 'b.destination_id')
            ->where('b.user_id', $userId)
            ->orderByDesc('b.id')
            ->select('b.*', 'd.name as destination_name', 'd.city as destination_city')
            ->get();

        return response()->json(['data' => $bookings]);
    }

    /**
     * Detail satu booking (hanya milik user yang bersangkutan).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $userId = $this->userId($request);
        if (!$userId) {
            return $this->unauthorized();
        }

        $this->expireStale($userId);
        $booking = DB::table('bookings as b')
            ->join('destinations as d', 'd.id', '=', 'b.destination_id')
            ->where('b.id', $id)
            ->where('b.user_id', $userId)
            ->select('b.*', 'd.name as destination_name', 'd.city as destination_city', 'd.address as destination_address')
            ->first();

        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan.'], 404);
        }

        $rental = DB::table('vehicle_rentals as vr')
            ->join('vehicles as v', 'v.id', '=', 'vr.vehicle_id')
            ->where('vr.ticket_booking_id', $booking->id)
            ->select('vr.*', 'v.name as vehicle_name', 'v.type as vehicle_type')
            ->first();

        return response()->json(['data' => ['booking' => $booking, 'rental' => $rental]]);
    }

    /**
 * Daftar pesanan untuk admin (semua) dan pemilik wisata (hanya destinasinya).
 */
    public function ownerIndex(Request $request): JsonResponse
    {
        $userId = $this->userId($request);
        if (!$userId) {
            return $this->unauthorized();
        }

        $role = (string) $request->header('X-USER-ROLE');
        if (!in_array($role, ['admin', 'pemilik_wisata'], true)) {
            return response()->json(['message' => 'Tidak punya akses.'], 403);
        }

        $query = DB::table('bookings as b')
            ->join('destinations as d', 'd.id', '=', 'b.destination_id')
            ->leftJoin('vehicle_rentals as vr', 'vr.ticket_booking_id', '=', 'b.id')
            ->leftJoin('vehicles as v', 'v.id', '=', 'vr.vehicle_id')
            ->select(
                'b.*',
                'd.name as destination_name',
                'vr.quantity as rental_quantity',
                'v.name as vehicle_name'
            )
            ->orderByDesc('b.id')
            ->limit(200);

        if ($role === 'pemilik_wisata') {
            $query->where('d.owner_id', $userId);
        }

        return response()->json(['data' => $query->get()]);
    }

    /**
     * Buat booking tiket (+ rental kendaraan opsional).
     */
    public function store(Request $request): JsonResponse
    {
        $userId = $this->userId($request);
        if (!$userId) {
            return $this->unauthorized();
        }

        $data = $request->validate([
            'destination_id'     => ['required', 'integer', 'exists:destinations,id'],
            'visit_date'         => ['required', 'date', 'after_or_equal:today'],
            'quantity'           => ['required', 'integer', 'min:1', 'max:50'],

            'rental'             => ['nullable', 'array'],
            'rental.vehicle_id'  => ['required_with:rental', 'integer', 'exists:vehicles,id'],
            'rental.quantity'    => ['required_with:rental', 'integer', 'min:1', 'max:10'],
            'rental.start_date'  => ['nullable', 'date', 'after_or_equal:visit_date'],
            'rental.end_date'    => ['nullable', 'date', 'after_or_equal:rental.start_date'],
        ]);

        $result = DB::transaction(function () use ($data, $userId) {
            // Kunci baris destinasi agar dua booking bersamaan tidak melewati kuota.
            $destination = DB::table('destinations')
                ->where('id', $data['destination_id'])
                ->lockForUpdate()
                ->first();

            if (!$destination || !$destination->status) {
                throw ValidationException::withMessages([
                    'destination_id' => 'Destinasi tidak tersedia untuk dipesan.',
                ]);
            }

            // --- Kuota harian ---
           $booked = (int) $this->holdingInventory(
                DB::table('bookings')
                    ->where('destination_id', $destination->id)
                    ->whereDate('visit_date', $data['visit_date'])
            )->sum('quantity');

            $remainingQuota = (int) $destination->quota_per_day - $booked;

            if ($data['quantity'] > $remainingQuota) {
                throw ValidationException::withMessages([
                    'quantity' => 'Kuota tidak mencukupi. Sisa kuota pada tanggal tersebut: ' . max($remainingQuota, 0) . '.',
                ]);
            }

            // --- Harga tiket (snapshot harga saat booking) ---
            $ticketPrice = (float) $destination->ticket_price;
            $ticketTotal = $ticketPrice * $data['quantity'];

            // --- Rental kendaraan (opsional) ---
            $rentalTotal = 0;
            $rentalRow = null;

            if (!empty($data['rental'])) {
                $r = $data['rental'];

                $start = Carbon::parse($r['start_date'] ?? $data['visit_date'])->startOfDay();
                $end = Carbon::parse($r['end_date'] ?? $r['start_date'] ?? $data['visit_date'])->startOfDay();
                $days = (int) $start->diffInDays($end) + 1;

                $vehicle = DB::table('vehicles')
                    ->where('id', $r['vehicle_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$vehicle || (int) $vehicle->destination_id !== (int) $destination->id) {
                    throw ValidationException::withMessages([
                        'rental.vehicle_id' => 'Kendaraan tidak tersedia di destinasi ini.',
                    ]);
                }

                if (!$vehicle->is_available) {
                    throw ValidationException::withMessages([
                        'rental.vehicle_id' => 'Kendaraan sedang tidak tersedia.',
                    ]);
                }

                // Unit yang sudah terpakai pada rentang tanggal yang bertabrakan.
                $used = (int) $this->holdingInventory(
                    DB::table('vehicle_rentals as vr')
                        ->join('bookings as b', 'b.id', '=', 'vr.ticket_booking_id')
                        ->where('vr.vehicle_id', $vehicle->id)
                        ->whereDate('vr.start_date', '<=', $end->toDateString())
                        ->whereDate('vr.end_date', '>=', $start->toDateString()),
                    'b.'
                )->sum('vr.quantity');

                $remainingStock = (int) $vehicle->stock - $used;

                if ($r['quantity'] > $remainingStock) {
                    throw ValidationException::withMessages([
                        'rental.quantity' => 'Stok kendaraan tidak mencukupi. Sisa unit pada tanggal tersebut: ' . max($remainingStock, 0) . '.',
                    ]);
                }

                $rentalTotal = (float) $vehicle->daily_price * $r['quantity'] * $days;

                $rentalRow = [
                    'vehicle_id' => $vehicle->id,
                    'start_date' => $start->toDateString(),
                    'end_date'   => $end->toDateString(),
                    'quantity'   => $r['quantity'],
                    'total_price' => $rentalTotal,
                ];
            }

            // --- Simpan booking ---
            $now = now();

            $bookingId = DB::table('bookings')->insertGetId([
                'user_id'        => $userId,
                'destination_id' => $destination->id,
                'booking_code'   => 'SJ-' . $now->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'visit_date'     => $data['visit_date'],
                'quantity'       => $data['quantity'],
                'ticket_price'   => $ticketPrice,
                'total_price'    => $ticketTotal + $rentalTotal,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            if ($rentalRow) {
                DB::table('vehicle_rentals')->insert($rentalRow + [
                    'ticket_booking_id' => $bookingId,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }

            return [
                'booking' => DB::table('bookings')->where('id', $bookingId)->first(),
                'rental'  => DB::table('vehicle_rentals')->where('ticket_booking_id', $bookingId)->first(),
            ];
        });

        return response()->json([
            'message' => 'Booking berhasil dibuat.',
            'data'    => $result,
        ], 201);
    }

    private function userId(Request $request): int
    {
        return (int) $request->header('X-USER-ID');
    }

    private function unauthorized(): JsonResponse
    {
        return response()->json(['message' => 'Identitas user tidak ditemukan.'], 401);
    }

    private function expireStale(int $userId): void
    {
        DB::table('bookings')
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(self::PENDING_HOLD_MINUTES))
            ->update(['status' => 'expired', 'updated_at' => now()]);
    }
}