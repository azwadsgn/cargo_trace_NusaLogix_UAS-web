<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use App\Services\ShipmentNotificationService;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    /**
     * GET /api/shipments/{id}/exceptions
     */
    public function index(Request $request, $id)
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

        $exceptions = $shipment->exceptions()->latest('detected_at')->get();

        return response()->json([
            'success' => true,
            'shipment_number' => $shipment->shipment_number,
            'data' => $exceptions,
        ], 200);
    }

    /**
     * POST /api/shipments/{id}/exceptions
     */
    public function store(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Customer tidak dapat melaporkan kendala operasional.',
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
            'exception_type' => 'required|string|in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE',
            'severity' => 'required|string|in:LOW,MEDIUM,HIGH',
            'notes' => 'required|string|max:1000',
            'detected_at' => 'nullable|date',
        ]);

        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'exception_type' => $validated['exception_type'],
            'severity' => $validated['severity'],
            'notes' => $validated['notes'],
            'status' => 'OPEN',
            'detected_at' => $validated['detected_at'] ?? now(),
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'CREATE_EXCEPTION_API',
            'entity_type' => 'ShipmentException',
            'entity_id' => $exception->id,
            'description' => "Kendala '{$exception->exception_type}' dilaporkan via API untuk shipment ID {$shipment->id}.",
        ]);

        // Notifikasi Otomatis
        ShipmentNotificationService::notifyExceptionReported($shipment, $exception);

        return response()->json([
            'success' => true,
            'message' => 'Kendala kargo berhasil dicatat.',
            'data' => $exception,
        ], 201);
    }

    /**
     * PATCH /api/exceptions/{id}
     */
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Customer tidak dapat memperbarui status kendala.',
            ], 403);
        }

        $exception = ShipmentException::find($id);
        if (!$exception) {
            return response()->json([
                'success' => false,
                'message' => 'Data exception tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:OPEN,INVESTIGATING,RESOLVED',
            'resolution_notes' => 'nullable|string|max:1000',
        ]);

        $updateData = ['status' => $validated['status']];
        if ($validated['status'] === 'RESOLVED') {
            $updateData['resolved_at'] = now();
            ShipmentNotificationService::notifyExceptionResolved($exception->shipment, $exception);
        }
        if (isset($validated['resolution_notes'])) {
            $updateData['notes'] = $exception->notes . ' | Resolusi: ' . $validated['resolution_notes'];
        }

        $exception->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Status exception berhasil diperbarui.',
            'data' => $exception,
        ], 200);
    }
}
