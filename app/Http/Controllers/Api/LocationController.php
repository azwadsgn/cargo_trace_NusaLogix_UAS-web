<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * GET /api/locations
     */
    public function index()
    {
        $locations = Location::all();

        return response()->json([
            'success' => true,
            'data' => $locations,
        ], 200);
    }

    /**
     * POST /api/locations
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Hanya Administrator yang berhak menambah titik lokasi.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $location = Location::create($validated);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'CREATE_LOCATION_API',
            'entity_type' => 'Location',
            'entity_id' => $location->id,
            'description' => "Titik lokasi '{$location->name}' ({$location->city}) dibuat via API.",
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Titik lokasi berhasil ditambahkan.',
            'data' => $location,
        ], 201);
    }
}
