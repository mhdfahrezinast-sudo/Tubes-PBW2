<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleRental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class VehicleRentalController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleRental::with('vehicle')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'ticket_booking_id' => ['nullable', 'integer'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        if (!$vehicle->is_available || $vehicle->stock < $validated['quantity']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok kendaraan di destinasi ini tidak mencukupi.',
            ], 422);
        }

        $days = max(1, Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1);
        $totalPrice = $days * (int) $validated['quantity'] * (float) $vehicle->daily_price;
        $orderCode = 'RNT-' . strtoupper(Str::random(8)) . '-' . time();

        $rental = VehicleRental::create([
            'order_code' => $orderCode,
            'user_id' => $validated['user_id'],
            'vehicle_id' => $vehicle->id,
            'ticket_booking_id' => $validated['ticket_booking_id'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'payment_status' => 'pending',
        ]);

        $serverKey = (string) env('MIDTRANS_SERVER_KEY', '');
        if ($serverKey !== '') {
            $response = Http::withBasicAuth($serverKey, '')
                ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', [
                    'transaction_details' => [
                        'order_id' => $rental->order_code,
                        'gross_amount' => (int) round($rental->total_price),
                    ],
                    'customer_details' => [
                        'first_name' => $validated['customer_name'] ?? 'Wisatawan Sobat Jalan',
                        'email' => $validated['customer_email'] ?? 'wisatawan@sobatjalan.local',
                    ],
                    'item_details' => [[
                        'id' => 'VEH-' . $vehicle->id,
                        'price' => (int) round($totalPrice / max(1, (int) $validated['quantity'])),
                        'quantity' => (int) $validated['quantity'],
                        'name' => substr("Rental {$vehicle->name} ({$days} hr)", 0, 50),
                    ]],
                ]);

            if ($response->successful() && $response->json('token')) {
                $rental->update(['snap_token' => $response->json('token')]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan rental berhasil dibuat.',
            'data' => $rental->fresh(),
        ], 201);
    }

    public function midtransCallback(Request $request)
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        $serverKey = (string) env('MIDTRANS_SERVER_KEY', '');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($serverKey !== '' && $signatureKey && !hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $rental = VehicleRental::where('order_code', $orderId)->first();
        if (!$rental) {
            return response()->json(['message' => 'Rental order not found'], 404);
        }

        DB::transaction(function () use ($rental, $transactionStatus, $fraudStatus) {
            $previousStatus = $rental->payment_status;

            if ($transactionStatus === 'capture') {
                $newStatus = ($fraudStatus === 'accept') ? 'paid' : 'pending';
            } elseif ($transactionStatus === 'settlement') {
                $newStatus = 'paid';
            } elseif (in_array($transactionStatus, ['deny', 'cancel'], true)) {
                $newStatus = 'cancelled';
            } elseif ($transactionStatus === 'expire') {
                $newStatus = 'expired';
            } else {
                $newStatus = 'pending';
            }

            if ($previousStatus !== 'paid' && $newStatus === 'paid') {
                $vehicle = Vehicle::lockForUpdate()->find($rental->vehicle_id);
                if ($vehicle) {
                    $newStock = max(0, $vehicle->stock - $rental->quantity);
                    $vehicle->update([
                        'stock' => $newStock,
                        'is_available' => $newStock > 0,
                    ]);
                }
            }

            $rental->update(['payment_status' => $newStatus]);
        });

        return response()->json(['message' => 'Callback processed']);
    }
}
  