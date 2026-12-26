<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DestinationController extends Controller
{
    public function home()
    {
        $apiUrl = config('services.backend.url');

        $response = Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => config('services.backend.api_key'),
            ])
            ->get("{$apiUrl}/destinations", [
                'status' => 1,
            ]);

        $destinations = $response->successful() ? $response->json('data', []) : [];
        $featuredDestinations = array_slice($destinations, 0, 3);

        return view('home', compact('featuredDestinations'));
    }

    public function index(Request $request)
    {
        $apiUrl = config('services.backend.url');
        $keyword = $request->input('search') ?? $request->input('q');

        $destinationsResponse = Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => config('services.backend.api_key'),
            ])
            ->get("{$apiUrl}/destinations", [
                'search'      => $keyword,
                'category_id' => $request->category_id,
                'region'      => $request->region,
                'city'        => $request->city,
                'province'    => $request->province,
                'status'      => 1,
            ]);

        $categoriesResponse = Http::acceptJson()
            ->withHeaders([
                'X-API-KEY' => config('services.backend.api_key'),
            ])
            ->get("{$apiUrl}/categories");

        $destinations = $destinationsResponse->successful() ? $destinationsResponse->json('data', []) : [];
        $categories   = $categoriesResponse->successful() ? $categoriesResponse->json('data', []) : [];

        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function detail(string $slug)
    {
        $apiUrl = config('services.backend.url');
        $headers = ['X-API-KEY' => config('services.backend.api_key')];

        $response = Http::acceptJson()
            ->withHeaders($headers)
            ->get("{$apiUrl}/destinations/{$slug}");

        if ($response->failed()) {
            abort(404, 'Destinasi wisata tidak ditemukan.');
        }

        $destination = $response->json('data');

        $vehiclesResponse = Http::acceptJson()
            ->withHeaders($headers)
            ->get("{$apiUrl}/destinations/{$destination['id']}/vehicles");

        $vehicles = $vehiclesResponse->successful()
            ? array_values(array_filter(
                $vehiclesResponse->json('data', []),
                fn ($vehicle) => !empty($vehicle['is_available'])
            ))
            : [];

        return view('destinations.detail', compact('destination', 'vehicles'));
    }
}
