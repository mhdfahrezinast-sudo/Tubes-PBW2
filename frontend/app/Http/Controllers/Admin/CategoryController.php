<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    private function apiUrl()
    {
        return rtrim(config('services.backend.url'), '/');
    }

    private function apiRequest()
    {
        return Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => config('services.backend.api_key'),
            ]);
    }

    public function index()
    {
        $response = $this->apiRequest()
            ->get($this->apiUrl() . '/categories');

        $categories = $response->successful()
            ? $response->json('data', [])
            : [];

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $response = $this->apiRequest()
            ->post($this->apiUrl() . '/categories', [
                'name' => $request->name,
            ]);

        if ($response->failed()) {
            Log::error('Gagal menambah kategori ke Backend', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()
                ->withErrors($response->json('errors', [
                    'name' => 'Gagal menambah kategori',
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $response = $this->apiRequest()
            ->get($this->apiUrl() . "/categories/{$id}");

        if ($response->failed()) {
            abort(404);
        }

        $category = $response->json('data');

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $response = $this->apiRequest()
            ->put($this->apiUrl() . "/categories/{$id}", [
                'name' => $request->name,
            ]);

        if ($response->failed()) {
            return back()
                ->withErrors($response->json('errors', [
                    'name' => 'Gagal memperbarui kategori',
                ]))
                ->withInput();
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $response = $this->apiRequest()
            ->delete($this->apiUrl() . "/categories/{$id}");

        if ($response->failed()) {
            return back()->with('error', 'Gagal menghapus kategori.');
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
