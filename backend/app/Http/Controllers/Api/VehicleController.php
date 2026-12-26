<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private function userIdentity(Request $request): array
    {
        return [
            'id'   => $request->header('X-USER-ID'),
            'role' => $request->header('X-USER-ROLE'),
        ];
    }

    private function authorizeVehicle(Request $request, Vehicle $vehicle)
    {
        $user = $this->userIdentity($request);

        if ($user['role'] === 'admin') {
            return null;
        }

        $vehicle->loadMissing('destination');

        if (
            $user['role'] === 'pemilik_wisata' &&
            $user['id'] &&
            $vehicle->destination &&
            (string) $vehicle->destination->owner_id === (string) $user['id']
        ) {
            return null;
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'Anda tidak memiliki hak akses terhadap kendaraan ini.',
        ], 403);
    }

    public function index(Request $request)
    {
        $user = $this->userIdentity($request);
        $query = Vehicle::with('destination');

        // Pemilik wisata hanya melihat kendaraan di destinasi miliknya
        if ($user['role'] === 'pemilik_wisata') {
            if (!$user['id']) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Identitas pengguna tidak ditemukan.',
                ], 401);
            }

            $query->whereHas('destination', function ($q) use ($user) {
                $q->where('owner_id', $user['id']);
            });
        } elseif ($user['role'] === 'admin') {
            // Admin dapat melihat semua kendaraan
        } elseif (in_array($user['role'], [null, '', 'user'], true)) {
            // Pengunjung publik / user biasa
            if ($request->boolean('available_only', false)) {
                $query->where('is_available', true)->where('stock', '>', 0);
            }
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        if ($request->filled('type') && in_array($request->type, ['motor', 'mobil'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->integer('destination_id'));
        }

        return response()->json([
            'status' => 'success',
            'data'   => $query->latest()->get(),
        ]);
    }

    public function byDestination(int $destinationId, Request $request)
    {
        $query = Vehicle::query()
            ->where('destination_id', $destinationId)
            ->where('is_available', true)
            ->where('stock', '>', 0);

        if ($request->filled('type') && in_array($request->type, ['motor', 'mobil'], true)) {
            $query->where('type', $request->type);
        }

        $vehicles = $query->orderBy('type')->orderBy('daily_price')->get();

        return response()->json([
            'status'         => 'success',
            'destination_id' => $destinationId,
            'has_rental'     => $vehicles->isNotEmpty(),
            'data'           => $vehicles,
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->userIdentity($request);

        if (!in_array($user['role'], ['admin', 'pemilik_wisata'], true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        if ($user['role'] === 'pemilik_wisata' && !$user['id']) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Identitas pengguna tidak ditemukan.',
            ], 401);
        }

        $destinationRule = $user['role'] === 'pemilik_wisata'
            ? ['required', 'integer', 'exists:destinations,id']
            : ['nullable', 'integer', 'exists:destinations,id'];

        $validated = $request->validate([
            'destination_id' => $destinationRule,
            'name'           => ['required', 'string', 'max:120'],
            'type'           => ['required', 'in:motor,mobil'],
            'plate_number'   => ['required', 'string', 'max:25', 'unique:vehicles,plate_number'],
            'daily_price'    => ['required', 'numeric', 'min:10000'],
            'stock'          => ['required', 'integer', 'min:0'],
            'is_available'   => ['sometimes', 'boolean'],
            'description'    => ['nullable', 'string', 'max:1000'],
        ]);

        // Memastikan pemilik wisata hanya menambahkan kendaraan ke destinasi miliknya
        if ($user['role'] === 'pemilik_wisata') {
            $destination = Destination::findOrFail($validated['destination_id']);
            if ((string) $destination->owner_id !== (string) $user['id']) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Anda hanya dapat menambahkan kendaraan pada destinasi wisata milik Anda.',
                ], 403);
            }
        }

        $validated['is_available'] = $request->boolean('is_available', true) && ((int) $validated['stock'] > 0);

        $vehicle = Vehicle::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan berhasil ditambahkan.',
            'data'    => $vehicle->load('destination'),
        ], 201);
    }

    public function show(Request $request, Vehicle $vehicle)
    {
        $user = $this->userIdentity($request);

        if (in_array($user['role'], ['admin', 'pemilik_wisata'], true)) {
            $authorization = $this->authorizeVehicle($request, $vehicle);
            if ($authorization) {
                return $authorization;
            }
        }

        return response()->json([
            'status' => 'success',
            'data'   => $vehicle->load('destination'),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $authorization = $this->authorizeVehicle($request, $vehicle);
        if ($authorization) {
            return $authorization;
        }

        $user = $this->userIdentity($request);

        $destinationRule = $user['role'] === 'pemilik_wisata'
            ? ['required', 'integer', 'exists:destinations,id']
            : ['nullable', 'integer', 'exists:destinations,id'];

        $validated = $request->validate([
            'destination_id' => $destinationRule,
            'name'           => ['required', 'string', 'max:120'],
            'type'           => ['required', 'in:motor,mobil'],
            'plate_number'   => ['required', 'string', 'max:25', 'unique:vehicles,plate_number,' . $vehicle->id],
            'daily_price'    => ['required', 'numeric', 'min:10000'],
            'stock'          => ['required', 'integer', 'min:0'],
            'is_available'   => ['sometimes', 'boolean'],
            'description'    => ['nullable', 'string', 'max:1000'],
        ]);

        if ($user['role'] === 'pemilik_wisata') {
            $destination = Destination::findOrFail($validated['destination_id']);
            if ((string) $destination->owner_id !== (string) $user['id']) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Anda hanya dapat memilih destinasi wisata milik Anda.',
                ], 403);
            }
        }

        $validated['is_available'] = $request->boolean('is_available', true) && ((int) $validated['stock'] > 0);

        $vehicle->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan berhasil diperbarui.',
            'data'    => $vehicle->load('destination'),
        ]);
    }

    public function destroy(Request $request, Vehicle $vehicle)
    {
        $authorization = $this->authorizeVehicle($request, $vehicle);
        if ($authorization) {
            return $authorization;
        }

        $vehicle->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kendaraan berhasil dihapus.',
        ]);
    }
}
