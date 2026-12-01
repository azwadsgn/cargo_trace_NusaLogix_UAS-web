<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use App\Models\AuditLog;
use App\Services\ShipmentNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorController extends Controller
{
    /**
     * Dashboard Operasional Logistik
     */
    public function dashboard()
    {
        $activeShipmentsCount = Shipment::whereIn('status', ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT'])->count();
        $inTransitCount = Shipment::where('status', 'IN_TRANSIT')->count();
        $openExceptionsCount = ShipmentException::where('status', 'OPEN')->count();
        $deliveredTodayCount = Shipment::where('status', 'DELIVERED')
            ->whereDate('updated_at', today())
            ->count();

        // Shipments aktif yang perlu update atau monitoring
        $operationalShipments = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions' => fn($q) => $q->where('status', 'OPEN')])
            ->whereIn('status', ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT'])
            ->latest()
            ->take(8)
            ->get();

        // Exceptions yang masih berstatus OPEN atau INVESTIGATING
        $recentExceptions = ShipmentException::with('shipment')
            ->whereIn('status', ['OPEN', 'INVESTIGATING'])
            ->latest()
            ->take(5)
            ->get();

        return view('operator.dashboard', compact(
            'activeShipmentsCount',
            'inTransitCount',
            'openExceptionsCount',
            'deliveredTodayCount',
            'operationalShipments',
            'recentExceptions'
        ));
    }

    /**
     * Daftar Semua Pengiriman untuk Operasional Lapangan
     */
    public function shipments(Request $request)
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'trackingEvents', 'exceptions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }

        $shipments = $query->latest()->paginate(10);
        return view('operator.shipments.index', compact('shipments'));
    }

    /**
     * Ekspor Laporan Data Pengiriman Operasional (Excel / CSV)
     */
    public function exportShipments(Request $request, \App\Services\ShipmentExportService $exportService)
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'trackingEvents', 'exceptions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }

        $shipments = $query->latest()->get();
        $format = $request->query('format', 'excel');

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'EXPORT_OPERATIONAL_SHIPMENTS',
            'entity_type' => 'Shipment',
            'entity_id' => 0,
            'description' => "Operator mengekspor laporan kargo operasional ({$shipments->count()} baris) dalam format " . strtoupper($format),
        ]);

        return $exportService->export($shipments, $format, 'Laporan Pengiriman Kargo Operasional');
    }

    /**
     * Form Membuat Resi Pengiriman Baru
     */
    public function createShipment()
    {
        $customers = User::where('role', 'customer')->get();
        $carriers = Carrier::all();
        $locations = Location::all();
        
        // Generate nomor resi otomatis contoh SHP-2024-XXXXXX
        $suggestedNumber = 'SHP-' . date('Y') . '-' . str_pad(Shipment::count() + 1, 5, '0', STR_PAD_LEFT);

        return view('operator.shipments.create', compact('customers', 'carriers', 'locations', 'suggestedNumber'));
    }

    /**
     * Simpan Resi Pengiriman Baru (Status Awal: CREATED)
     */
    public function storeShipment(Request $request)
    {
        $validated = $request->validate([
            'shipment_number' => 'required|string|unique:shipments,shipment_number',
            'customer_id' => 'required|exists:users,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:150',
            'handling_instructions' => 'nullable|string|max:255',
            'security_seal_number' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'volume' => 'nullable|numeric|min:0',
            'expected_departure' => 'nullable|date',
            'expected_arrival' => 'nullable|date|after_or_equal:expected_departure',
        ]);

        $validated['status'] = 'CREATED';

        $shipment = Shipment::create($validated);

        // Otomatis buat tracking event pertama
        $origin = Location::find($validated['origin_id']);
        TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'event_type' => 'CREATED',
            'status' => 'CREATED',
            'event_timestamp' => now(),
            'location_name' => $origin ? $origin->name : 'Origin Warehouse',
            'latitude' => $origin ? $origin->latitude : null,
            'longitude' => $origin ? $origin->longitude : null,
            'description' => 'Resi kargo berhasil dibuat dalam sistem oleh operator.',
            'created_by' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_SHIPMENT',
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
            'description' => "Operator membuat resi pengiriman baru: {$shipment->shipment_number}",
        ]);

        // Notifikasi Otomatis Realtime
        ShipmentNotificationService::notifyShipmentCreated($shipment);

        return redirect()->route('operator.shipments.show', $shipment->id)->with('success', 'Shipment berhasil dibuat dengan status awal CREATED.');
    }

    /**
     * Detail Shipment dan Tempat Mengatur Lifecycle, Tracking Events, dan Exceptions
     */
    public function showShipment($id)
    {
        $shipment = Shipment::with([
            'customer', 
            'carrier', 
            'origin', 
            'destination', 
            'trackingEvents' => fn($q) => $q->latest('event_timestamp'), 
            'exceptions' => fn($q) => $q->latest()
        ])->findOrFail($id);

        $locations = Location::all();

        // Validasi Alur Status Berikutnya
        $validNextStatuses = match ($shipment->status) {
            'CREATED' => ['BOOKED'],
            'BOOKED' => ['PICKED_UP'],
            'PICKED_UP' => ['IN_TRANSIT'],
            'IN_TRANSIT' => ['DELIVERED'],
            'DELIVERED' => [], // Status terminal tidak boleh kembali
            default => [],
        };

        return view('operator.shipments.show', compact('shipment', 'locations', 'validNextStatuses'));
    }

    /**
     * Memperbarui Status Siklus Pengiriman (Status Transition)
     */
    public function updateStatus(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        // Aturan alur status valid
        $validTransitions = [
            'CREATED' => ['BOOKED'],
            'BOOKED' => ['PICKED_UP'],
            'PICKED_UP' => ['IN_TRANSIT'],
            'IN_TRANSIT' => ['DELIVERED'],
            'DELIVERED' => [],
        ];

        $targetStatus = $request->status;

        if (!in_array($targetStatus, $validTransitions[$shipment->status] ?? [])) {
            return back()->with('error', "Transisi status tidak valid! Status {$shipment->status} tidak dapat diubah ke {$targetStatus}. Harus mengikuti urutan: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED.");
        }

        $oldStatus = $shipment->status;
        $shipment->status = $targetStatus;
        $shipment->save();

        // Ambil lokasi terkini atau lokasi origin/destination
        $locationName = $request->location_name ?? ($targetStatus === 'DELIVERED' ? $shipment->destination->name : $shipment->origin->name);
        $lat = $request->latitude ?? ($targetStatus === 'DELIVERED' ? $shipment->destination->latitude : null);
        $lng = $request->longitude ?? ($targetStatus === 'DELIVERED' ? $shipment->destination->longitude : null);

        // Buat tracking event otomatis untuk perubahan status
        TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'event_type' => $targetStatus,
            'status' => $targetStatus,
            'event_timestamp' => now(),
            'location_name' => $locationName,
            'latitude' => $lat,
            'longitude' => $lng,
            'description' => $request->description ?? "Status diperbarui dari {$oldStatus} menjadi {$targetStatus} oleh operator.",
            'created_by' => Auth::id(),
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_SHIPMENT_STATUS',
            'entity_type' => 'Shipment',
            'entity_id' => $shipment->id,
            'description' => "Operator memperbarui status {$shipment->shipment_number} dari {$oldStatus} ke {$targetStatus}",
        ]);

        // Notifikasi Otomatis Realtime
        ShipmentNotificationService::notifyStatusUpdated($shipment, $oldStatus, $targetStatus, $locationName);

        return back()->with('success', "Status pengiriman berhasil diperbarui ke {$targetStatus}.");
    }

    /**
     * Menambahkan Titik Catatan Perjalanan Baru (Tracking Event)
     */
    public function storeTrackingEvent(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'event_type' => 'required|string',
            'event_timestamp' => 'required|date',
            'location_name' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'required|string',
        ]);

        $validated['shipment_id'] = $shipment->id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = $validated['event_type'];

        $event = TrackingEvent::create($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ADD_TRACKING_EVENT',
            'entity_type' => 'TrackingEvent',
            'entity_id' => $shipment->id,
            'description' => "Operator menambahkan checkpoint perjalanan di {$validated['location_name']}",
        ]);

        // Notifikasi Otomatis Realtime
        ShipmentNotificationService::notifyTrackingEventAdded($shipment, $event);

        return back()->with('success', 'Titik checkpoint tracking berhasil ditambahkan ke riwayat perjalanan kargo.');
    }

    /**
     * Mencatat Kendala atau Keterlambatan (Exceptions)
     */
    public function storeException(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'exception_type' => 'required|in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE',
            'severity' => 'required|in:LOW,MEDIUM,HIGH',
            'notes' => 'required|string',
        ]);

        $validated['shipment_id'] = $shipment->id;
        $validated['status'] = 'OPEN';
        $validated['detected_at'] = now();

        $exception = ShipmentException::create($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'REPORT_EXCEPTION',
            'entity_type' => 'ShipmentException',
            'entity_id' => $shipment->id,
            'description' => "Operator mencatat kendala [{$validated['exception_type']}] pada resi {$shipment->shipment_number}",
        ]);

        // Notifikasi Otomatis Realtime
        ShipmentNotificationService::notifyExceptionReported($shipment, $exception);

        return back()->with('success', 'Kendala / Exception kargo berhasil dicatat dan dipublikasikan.');
    }

    /**
     * Mengupdate status kendala (Investigating / Resolved)
     */
    public function updateExceptionStatus(Request $request, $exceptionId)
    {
        $exception = ShipmentException::findOrFail($exceptionId);

        $validated = $request->validate([
            'status' => 'required|in:OPEN,INVESTIGATING,RESOLVED',
            'resolution_notes' => 'nullable|string',
        ]);

        $exception->status = $validated['status'];
        if ($validated['status'] === 'RESOLVED') {
            $exception->resolved_at = now();
        }
        if (!empty($validated['resolution_notes'])) {
            $exception->notes .= "\n[Resolusi " . now()->format('Y-m-d H:i') . "]: " . $validated['resolution_notes'];
        }
        $exception->save();

        if ($validated['status'] === 'RESOLVED') {
            ShipmentNotificationService::notifyExceptionResolved($exception->shipment, $exception);
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_EXCEPTION',
            'entity_type' => 'ShipmentException',
            'entity_id' => $exception->id,
            'description' => "Status exception diubah menjadi {$validated['status']}",
        ]);

        return back()->with('success', "Status kendala berhasil diperbarui menjadi {$validated['status']}.");
    }

    /**
     * Halaman Monitoring Seluruh Kendala / Exceptions
     */
    public function exceptions()
    {
        $exceptions = ShipmentException::with(['shipment.customer', 'shipment.carrier'])
            ->latest()
            ->paginate(15);

        return view('operator.exceptions.index', compact('exceptions'));
    }
}
