<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    // Mengambil identitas pengguna dari header.
    private function userIdentity(Request $request): array
    {
        return [
            'id' => $request->header('X-USER-ID'),
            'role' => $request->header('X-USER-ROLE'),
        ];
    }

    // Memeriksa apakah pengguna boleh mengakses destinasi.
    private function authorizeDestination(Request $request, Destination $destination)
    {
        $user = $this->userIdentity($request);

        if ($user['role'] === 'admin') {
            return null;
        }

        if (
            $user['role'] === 'pemilik_wisata' &&
            $user['id'] &&
            (string) $destination->owner_id === (string) $user['id']
        ) {
            return null;
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Anda tidak memiliki hak akses terhadap destinasi ini.',
        ], 403);
    }

    public function index(Request $request)
    {
        $user = $this->userIdentity($request);

        $query = Destination::with('category');

        // Pemilik wisata hanya melihat destinasi miliknya.
        if ($user['role'] === 'pemilik_wisata') {
            if (!$user['id']) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Identitas pengguna tidak ditemukan.',
                ], 401);
            }

            $query->where('owner_id', $user['id']);
        }

        // Admin dapat melihat semua destinasi.
        elseif ($user['role'] === 'admin') {
            // Tidak perlu filter tambahan.
        }

        // User biasa atau pengunjung yang belum login
        // hanya dapat melihat destinasi aktif.
        elseif (in_array($user['role'], [null, '', 'user'])) {
            $query->where('status', true);
        }

        // Role lainnya tidak diizinkan.
        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        // Searching.
        $keyword = $request->input('search') ?? $request->input('q');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'ILIKE', "%{$keyword}%")
                    ->orWhere('city', 'ILIKE', "%{$keyword}%")
                    ->orWhere('province', 'ILIKE', "%{$keyword}%")
                    ->orWhere('address', 'ILIKE', "%{$keyword}%")
                    ->orWhere('description', 'ILIKE', "%{$keyword}%");
            });
        }

        // Filter kategori.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter wilayah pulau.
        if ($request->filled('region')) {
            $regionMap = [
                'sumatra' => ['aceh', 'sumatera', 'sumatra', 'riau', 'jambi', 'bengkulu', 'lampung', 'bangka', 'belitung'],
                'jawa' => ['jawa', 'jakarta', 'banten', 'yogyakarta'],
                'bali-nusa-tenggara' => ['bali', 'nusa tenggara'],
                'bali' => ['bali', 'nusa tenggara'],
                'kalimantan' => ['kalimantan'],
                'sulawesi' => ['sulawesi', 'gorontalo'],
                'maluku' => ['maluku'],
                'papua' => ['papua'],
            ];

            $keywords = $regionMap[strtolower($request->region)]
                ?? [strtolower($request->region)];

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $provinceKeyword) {
                    $q->orWhereRaw(
                        'LOWER(province) LIKE ?',
                        ['%' . mb_strtolower($provinceKeyword) . '%']
                    );
                }
            });
        }

        // Filter kota.
        if ($request->filled('city')) {
            $query->where('city', 'ILIKE', "%{$request->city}%");
        }

        // Filter provinsi.
        if ($request->filled('province')) {
            $query->where('province', 'ILIKE', "%{$request->province}%");
        }

        // Filter status tambahan hanya untuk admin dan pemilik.
        if (
            $request->filled('status') &&
            in_array($user['role'], ['admin', 'pemilik_wisata'])
        ) {
            $query->where(
                'status',
                filter_var($request->status, FILTER_VALIDATE_BOOLEAN)
            );
        }

        $destinations = $query->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $destinations,
        ]);
    }

    public function store(Request $request)
    {
        $user = $this->userIdentity($request);

        if (!in_array($user['role'], ['admin', 'pemilik_wisata'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        if ($user['role'] === 'pemilik_wisata' && !$user['id']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Identitas pengguna tidak ditemukan.',
            ], 401);
        }

        $request->merge([
            'latitude' => str_replace(
                [',', '–', '—'],
                ['.', '-', '-'],
                trim((string) $request->latitude)
            ),
            'longitude' => str_replace(
                [',', '–', '—'],
                ['.', '-', '-'],
                trim((string) $request->longitude)
            ),
        ]);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'ticket_price' => 'required|numeric|min:0',
            'quota_per_day' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        // Membuat slug unik.
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Destination::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        // Upload gambar.
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store(
                'destinations',
                'public'
            );
        }

        $destination = Destination::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'ticket_price' => $validated['ticket_price'],
            'quota_per_day' => $validated['quota_per_day'],
            'facilities' => $request->filled('facilities')
                ? array_values(array_filter(array_map('trim', explode(',', $request->facilities))))
                : null,
            'image' => $imagePath,
            'status' => $request->has('status')
                ? (bool) $request->status
                : true,
            'owner_id' => $user['role'] === 'pemilik_wisata'
                ? $user['id']
                : null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Destinasi wisata berhasil ditambahkan',
            'data' => $destination->load('category'),
        ], 201);
    }

    public function show($identifier)
    {
        $query = Destination::with('category');

        if (is_numeric($identifier)) {
            $destination = $query
                ->where('id', $identifier)
                ->orWhere('slug', $identifier)
                ->firstOrFail();
        } else {
            $destination = $query
                ->where('slug', $identifier)
                ->firstOrFail();
        }

        return response()->json([
            'status' => 'success',
            'data' => $destination,
        ]);
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        // Periksa identitas dan kepemilikan.
        $authorization = $this->authorizeDestination(
            $request,
            $destination
        );

        if ($authorization) {
            return $authorization;
        }

        $request->merge([
            'latitude' => str_replace(
                [',', '–', '—'],
                ['.', '-', '-'],
                trim((string) $request->latitude)
            ),
            'longitude' => str_replace(
                [',', '–', '—'],
                ['.', '-', '-'],
                trim((string) $request->longitude)
            ),
        ]);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'ticket_price' => 'required|numeric|min:0',
            'quota_per_day' => 'required|integer|min:1',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        // Perbarui slug jika nama berubah.
        if ($destination->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                Destination::where('slug', $slug)
                    ->where('id', '!=', $destination->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $destination->slug = $slug;
        }

        // Ganti gambar jika ada gambar baru.
        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }

            $destination->image = $request->file('image')->store(
                'destinations',
                'public'
            );
        }

        $destination->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $destination->slug,
            'description' => $validated['description'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'ticket_price' => $validated['ticket_price'],
            'quota_per_day' => $validated['quota_per_day'],
            'facilities' => $request->filled('facilities')
                ? array_values(array_filter(array_map('trim', explode(',', $request->facilities))))
                : null,
            'image' => $destination->image,
            'status' => $request->has('status')
                ? (bool) $request->status
                : $destination->status,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Destinasi wisata berhasil diperbarui',
            'data' => $destination->load('category'),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        // Periksa identitas dan kepemilikan.
        $authorization = $this->authorizeDestination(
            $request,
            $destination
        );

        if ($authorization) {
            return $authorization;
        }

        // Hapus gambar.
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Destinasi wisata berhasil dihapus',
        ]);
    }
}
