<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\AuditLog;
use App\Services\ShipmentNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    /**
     * GET /api/shipments
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Shipment::with(['carrier', 'origin', 'destination', 'customer:id,name,email']);

        // Customer hanya dapat melihat shipment miliknya
        if ($user->role === 'customer') {
            $query->where('customer_id', $user->id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter carrier
        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        // Filter pencarian teks
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        $perPage = min(max((int)$request->get('per_page', 15), 1), 100);
        $shipments = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ], 200);
    }

    /**
     * POST /api/shipments
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Hanya Operator dan Admin yang dapat membuat shipment
        if ($user->role === 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Customer tidak memiliki wewenang membuat shipment baru.',
            ], 403);
        }

        $validated = $request->validate([
            'shipment_number' => 'required|string|unique:shipments,shipment_number',
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date|after_or_equal:expected_departure',
            'handling_instructions' => 'nullable|string',
            'security_seal_number' => 'nullable|string',
        ]);

        $validated['status'] = 'CREATED';
        $shipment = Shipment::create($validated);

        // Buat tracking event awal
        TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'event_type' => 'CREATED',
            'location_name' => $shipment->origin->name ?? 'Origin Hub',
            'event_timestamp' => now(),
            'latitude' => $shipment->origin->latitude ?? null,
            'longitude' => $shipment->origin->longitude ?? null,
            'description' => 'Shipment order didaftarkan ke sistem NusaLogix.',
            'created_by' => $user->id,
        ]);

        // Catat Audit Log
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'CREATE_SHIPMENT_API',
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
            'description' => "Shipment {$shipment->shipment_number} dibuat via API.",
        ]);

        // Notifikasi Otomatis
        ShipmentNotificationService::notifyShipmentCreated($shipment);

        return response()->json([
            'success' => true,
            'message' => 'Shipment berhasil dibuat.',
            'data' => $shipment->load(['carrier', 'origin', 'destination', 'customer:id,name,email']),
        ], 201);
    }

    /**
     * GET /api/shipments/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $shipment = Shipment::with([
            'carrier',
            'origin',
            'destination',
            'customer:id,name,email',
            'trackingEvents' => fn($q) => $q->orderBy('event_timestamp', 'asc'),
            'exceptions'
        ])->find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data shipment tidak ditemukan.',
            ], 404);
        }

        // Customer hanya dapat melihat kargo miliknya sendiri
        if ($user->role === 'customer' && $shipment->customer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Anda tidak memiliki akses ke shipment ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ], 200);
    }

    /**
     * PUT/PATCH /api/shipments/{id}
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Customer tidak dapat memperbarui shipment.',
            ], 403);
        }

        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data shipment tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'cargo_type' => 'sometimes|string|max:255',
            'weight' => 'sometimes|nullable|numeric|min:0',
            'volume' => 'sometimes|nullable|numeric|min:0',
            'expected_departure' => 'sometimes|nullable|date',
            'expected_arrival' => 'sometimes|nullable|date',
            'handling_instructions' => 'sometimes|nullable|string',
            'security_seal_number' => 'sometimes|nullable|string',
            'status' => 'sometimes|string|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
        ]);

        // Validasi Aturan Bisnis Transisi Status
        if (isset($validated['status']) && $validated['status'] !== $shipment->status) {
            $newStatus = $validated['status'];
            $currentStatus = $shipment->status;

            // Aturan terminal: DELIVERED tidak boleh diubah lagi
            if ($currentStatus === 'DELIVERED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Status terminal DELIVERED tidak dapat diubah kembali.',
                ], 422);
            }

            $validTransitions = [
                'CREATED' => ['BOOKED'],
                'BOOKED' => ['PICKED_UP'],
                'PICKED_UP' => ['IN_TRANSIT'],
                'IN_TRANSIT' => ['DELIVERED'],
            ];

            if (!isset($validTransitions[$currentStatus]) || !in_array($newStatus, $validTransitions[$currentStatus])) {
                return response()->json([
                    'success' => false,
                    'message' => "Transisi status tidak valid dari '{$currentStatus}' ke '{$newStatus}'. Urutan status harus: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED.",
                ], 422);
            }

            // Otomatis buat tracking event untuk perubahan status
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $newStatus,
                'location_name' => $request->get('location_name', 'Checkpoint Transit'),
                'event_timestamp' => now(),
                'description' => "Status kargo diperbarui menjadi {$newStatus} via API.",
                'created_by' => $user->id,
            ]);

            // Notifikasi Otomatis
            ShipmentNotificationService::notifyStatusUpdated($shipment, $currentStatus, $newStatus, $request->get('location_name', 'Checkpoint Transit'));
        }

        $shipment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data shipment berhasil diperbarui.',
            'data' => $shipment->fresh(['carrier', 'origin', 'destination', 'customer:id,name,email']),
        ], 200);
    }

    /**
     * DELETE /api/shipments/{id}
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        // Hanya Administrator yang boleh menghapus shipment
        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Hanya Administrator yang berhak menghapus data shipment.',
            ], 403);
        }

        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data shipment tidak ditemukan.',
            ], 404);
        }

        $num = $shipment->shipment_number;
        $shipment->delete();

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'DELETE_SHIPMENT_API',
            'entity_type' => 'Shipment',
            'entity_id' => $id,
            'description' => "Shipment '{$num}' dihapus via API.",
        ]);

        return response()->json([
            'success' => true,
            'message' => "Shipment '{$num}' berhasil dihapus.",
        ], 200);
    }

    /**
     * GET /api/shipments/{id}/tracking
     */
    public function tracking(Request $request, $id)
    {
        $user = $request->user();
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data shipment tidak ditemukan.',
            ], 404);
        }

        if ($user->role === 'customer' && $shipment->customer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Anda tidak memiliki akses ke shipment ini.',
            ], 403);
        }

        $events = $shipment->trackingEvents()
            ->orderBy('event_timestamp', 'asc')
            ->with('creator:id,name,role')
            ->get();

        return response()->json([
            'success' => true,
            'shipment_number' => $shipment->shipment_number,
            'current_status' => $shipment->status,
            'data' => $events,
        ], 200);
    }

    /**
     * POST /api/shipments/{id}/tracking
     */
    public function storeTracking(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Customer tidak dapat menambah titik tracking event.',
            ], 403);
        }

        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Data shipment tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'event_type' => 'nullable|string|in:CHECKPOINT,CUSTOMS_CLEARANCE,DEPARTURE,ARRIVAL,OUT_FOR_DELIVERY,CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            'location_name' => 'required|string|max:255',
            'event_timestamp' => 'nullable|date',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'required|string|max:500',
        ]);

        $event = TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'event_type' => $validated['event_type'] ?? 'CHECKPOINT',
            'location_name' => $validated['location_name'],
            'event_timestamp' => $validated['event_timestamp'] ?? now(),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'description' => $validated['description'],
            'created_by' => $user->id,
        ]);

        // Notifikasi Otomatis
        ShipmentNotificationService::notifyTrackingEventAdded($shipment, $event);

        return response()->json([
            'success' => true,
            'message' => 'Titik tracking event berhasil ditambahkan.',
            'data' => $event,
        ], 201);
    }
}
