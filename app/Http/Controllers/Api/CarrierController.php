<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    /**
     * GET /api/carriers
     */
    public function index()
    {
        $carriers = Carrier::withCount('shipments')->get();

        return response()->json([
            'success' => true,
            'data' => $carriers,
        ], 200);
    }

    /**
     * POST /api/carriers
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Hanya Administrator yang berhak menambah carrier baru.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:carriers,code',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $carrier = Carrier::create($validated);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'CREATE_CARRIER_API',
            'entity_type' => 'Carrier',
            'entity_id' => $carrier->id,
            'description' => "Carrier '{$carrier->name}' ({$carrier->code}) dibuat via API.",
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Carrier berhasil ditambahkan.',
            'data' => $carrier,
        ], 201);
    }
}
