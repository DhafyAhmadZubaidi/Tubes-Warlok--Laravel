<?php

namespace App\Http\Controllers;

use App\Services\AddressGeocoderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeocodeController extends Controller
{
    public function search(Request $request, AddressGeocoderService $geocoder): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:200'],
        ]);

        $results = $geocoder->search($validated['q'], 5);

        return response()->json([
            'ok' => true,
            'results' => $results,
        ]);
    }

    public function reverse(Request $request, AddressGeocoderService $geocoder): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $address = $geocoder->reverse((float) $validated['lat'], (float) $validated['lng']);

        return response()->json([
            'ok' => $address !== null,
            'display_name' => $address,
        ]);
    }
}
