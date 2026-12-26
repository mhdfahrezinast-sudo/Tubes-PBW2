<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class VehicleController extends Controller
{
    private function apiUrl(): string
    {
        return rtrim(config('services.backend.url'), '/');
    }

    private function apiHeaders(): array
    {
        $user = Auth::user();

        return [
            'X-API-KEY'   => config('services.backend.api_key'),
            'X-USER-ID'   => $user ? (string) $user->id : '',
            'X-USER-ROLE' => $user ? (string) $user->role : '',
        ];
    }

    public function index()
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/vehicles');

        $vehicles = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        // hanya mengambil destinasi milik pemilik wisata atau semua untuk admin
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/destinations');

        $destinations = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('admin.vehicles.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $data = [
            'destination_id' => $request->destination_id,
            'name'           => $request->name,
            'type'           => $request->type,
            'plate_number'   => strtoupper(trim((string) $request->plate_number)),
            'daily_price'    => $request->daily_price,
            'stock'          => $request->stock,
            'is_available'   => $request->has('is_available') ? 1 : 0,
            'description'    => $request->description,
        ];

        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->post($this->apiUrl() . '/vehicles', $data);

        if ($response->failed()) {
            return back()
                ->withErrors($response->json('errors', [
                    'error' => $response->json('message', 'Gagal menyimpan data kendaraan.'),
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Kendaraan rental berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $vehicleResponse = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . "/vehicles/{$id}");

        if ($vehicleResponse->status() === 403) {
            abort(403, $vehicleResponse->json('message', 'Anda tidak memiliki hak akses terhadap kendaraan ini.'));
        }

        if ($vehicleResponse->failed()) {
            abort(404);
        }

        $destinationsResponse = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/destinations');

        $vehicle      = $vehicleResponse->json('data');
        $destinations = $destinationsResponse->successful()
            ? $destinationsResponse->json('data', [])
            : [];

        return view('admin.vehicles.edit', compact('vehicle', 'destinations'));
    }

    public function update(Request $request, string $id)
    {
        $data = [
            'destination_id' => $request->destination_id,
            'name'           => $request->name,
            'type'           => $request->type,
            'plate_number'   => strtoupper(trim((string) $request->plate_number)),
            'daily_price'    => $request->daily_price,
            'stock'          => $request->stock,
            'is_available'   => $request->has('is_available') ? 1 : 0,
            'description'    => $request->description,
        ];

        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->put($this->apiUrl() . "/vehicles/{$id}", $data);

        if ($response->status() === 403) {
            abort(403, $response->json('message', 'Anda tidak memiliki hak akses terhadap kendaraan ini.'));
        }

        if ($response->failed()) {
            return back()
                ->withErrors($response->json('errors', [
                    'error' => $response->json('message', 'Gagal memperbarui data kendaraan.'),
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Kendaraan rental berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->delete($this->apiUrl() . "/vehicles/{$id}");

        if ($response->failed()) {
            return back()->with(
                'error',
                $response->json('message', 'Gagal menghapus kendaraan. Pastikan kamu memiliki hak akses.')
            );
        }

        return redirect()
            ->route('admin.vehicles.index')
            ->with('success', 'Kendaraan rental berhasil dihapus.');
    }
}
