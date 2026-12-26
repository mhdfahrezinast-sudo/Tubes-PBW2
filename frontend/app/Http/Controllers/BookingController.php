<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{


    private function apiUrl(): string
    {
        return config('services.backend.url');
    }

    private function apiHeaders(): array
    {
        $user = Auth::user();

        return [
            'X-API-KEY'   => config('services.backend.api_key'),
            'X-USER-ID'   => (string) $user->id,
            'X-USER-ROLE' => (string) $user->role,
        ];
    }

    public function index()
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/bookings');

        $bookings = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('bookings.index', compact('bookings'));
    }

    public function create(string $slug)
    {
        $apiUrl = $this->apiUrl();

        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get("{$apiUrl}/destinations/{$slug}");

        if ($response->failed()) {
            abort(404, 'Destinasi wisata tidak ditemukan.');
        }

        $destination = $response->json('data');

        if (empty($destination['status'])) {
            return redirect()
                ->route('destinations.detail', $slug)
                ->with('error', 'Destinasi sedang tutup dan belum bisa dipesan.');
        }

        $vehiclesResponse = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get("{$apiUrl}/destinations/{$destination['id']}/vehicles");

        $vehicles = $vehiclesResponse->successful()
            ? array_values(array_filter(
                $vehiclesResponse->json('data', []),
                fn ($vehicle) => !empty($vehicle['is_available'])
            ))
            : [];

        return view('bookings.create', compact('destination', 'vehicles'));
    }

    public function store(Request $request)
    {
        $payload = [
            'destination_id' => $request->input('destination_id'),
            'visit_date'     => $request->input('visit_date'),
            'quantity'       => $request->input('quantity'),
        ];

        if ($request->filled('rental.vehicle_id')) {
            $start = $request->input('rental.start_date') ?: $request->input('visit_date');
            $end   = $request->input('rental.end_date') ?: $start;

            $payload['rental'] = [
                'vehicle_id' => $request->input('rental.vehicle_id'),
                'quantity'   => $request->input('rental.quantity', 1),
                'start_date' => $start,
                'end_date'   => $end,
            ];
        }

        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->post($this->apiUrl() . '/bookings', $payload);

        if ($response->failed()) {
            $errors = $response->json('errors');

            if (empty($errors)) {
                $errors = [
                    'error' => $response->json('message', 'Gagal membuat booking.'),
                ];
            }

            return back()->withErrors($errors)->withInput();
        }

        return redirect()
            ->route('bookings.show', $response->json('data.booking.id'))
            ->with('success', 'Booking berhasil dibuat.');
    }

    public function ownerIndex(Request $request)
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/owner/bookings');

        $all = collect($response->successful() ? $response->json('data', []) : []);

        // Data pelanggan diambil dari tabel users di Frontend.
        $customers = \App\Models\User::whereIn('id', $all->pluck('user_id')->unique())
            ->get()
            ->keyBy('id');

        $summary = [
            'paid'    => $all->where('status', 'paid')->count(),
            'pending' => $all->where('status', 'pending')->count(),
            'revenue' => $all->where('status', 'paid')->sum('total_price'),
        ];

        $filter = $request->query('status');
        $orders = match ($filter) {
            'pending' => $all->where('status', 'pending'),
            'paid'    => $all->where('status', 'paid'),
            'batal'   => $all->whereIn('status', ['cancelled', 'expired']),
            default   => $all,
        };

        return view('admin.orders.index', [
            'orders'    => $orders->values()->all(),
            'customers' => $customers,
            'summary'   => $summary,
        ]);
    }

    public function show(string $id)
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . "/bookings/{$id}");

        if ($response->failed()) {
            abort(404);
        }

        $booking = $response->json('data.booking');
        $rental  = $response->json('data.rental');

        return view('bookings.show', compact('booking', 'rental'));
    }

    public function pay(string $id)
    {
        $user = Auth::user();

        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->post($this->apiUrl() . "/bookings/{$id}/pay", [
                'customer_name'  => $user->name,
                'customer_email' => $user->email,
            ]);

        return response()->json($response->json() ?? [], $response->status());
    }

    public function sync(string $id)
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->post($this->apiUrl() . "/bookings/{$id}/sync-payment");

        return response()->json($response->json() ?? [], $response->status());
    }
}