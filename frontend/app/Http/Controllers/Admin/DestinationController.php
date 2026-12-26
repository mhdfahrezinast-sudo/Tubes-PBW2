<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DestinationController extends Controller
{
    private function apiUrl(): string
    {
        return config('services.backend.url');
    }

    private function apiHeaders(): array
    {
        $user = Auth::user();

        return [
            'X-API-KEY' => config('services.backend.api_key'),
            'X-USER-ID' => (string) $user->id,
            'X-USER-ROLE' => (string) $user->role,
        ];
    }

    public function index()
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/destinations');

        $destinations = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/categories');

        $categories = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $http = Http::acceptJson()
            ->withHeaders($this->apiHeaders());

        $data = [
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'description'   => $request->description,
            'address'       => $request->address,
            'city'          => $request->city,
            'province'      => $request->province,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'ticket_price'  => $request->ticket_price,
            'quota_per_day' => $request->quota_per_day,
            'status'        => $request->has('status') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $http = $http->attach(
                'image',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        }

        $response = $http->post(
            $this->apiUrl() . '/destinations',
            $data
        );

        if ($response->failed()) {
            return back()
                ->withErrors($response->json('errors', [
                    'error' => 'Gagal menyimpan destinasi',
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $destinationResponse = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . "/destinations/{$id}");

        $categoriesResponse = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->get($this->apiUrl() . '/categories');

        if ($destinationResponse->failed()) {
            abort(404);
        }

        $destination = $destinationResponse->json('data');

        $categories = $categoriesResponse->successful()
            ? $categoriesResponse->json('data', [])
            : [];

        return view('admin.destinations.edit', compact(
            'destination',
            'categories'
        ));
    }

    public function update(Request $request, string $id)
    {
        $http = Http::acceptJson()
            ->withHeaders($this->apiHeaders());

        $data = [
            '_method'       => 'PUT',
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'description'   => $request->description,
            'address'       => $request->address,
            'city'          => $request->city,
            'province'      => $request->province,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'ticket_price'  => $request->ticket_price,
            'quota_per_day' => $request->quota_per_day,
            'facilities'    => $request->facilities,
            'status'        => $request->has('status') ? 1 : 0,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $http = $http->attach(
                'image',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            );
        }

        $response = $http->post(
            $this->apiUrl() . "/destinations/{$id}",
            $data
        );

        if ($response->failed()) {
            return back()
                ->withErrors($response->json('errors', [
                    'error' => 'Gagal memperbarui destinasi',
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $response = Http::acceptJson()
            ->withHeaders($this->apiHeaders())
            ->delete($this->apiUrl() . "/destinations/{$id}");

        if ($response->failed()) {
            return back()->with(
                'error',
                'Gagal menghapus destinasi. Pastikan kamu memiliki hak akses.'
            );
        }

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi berhasil dihapus.');
    }
}
