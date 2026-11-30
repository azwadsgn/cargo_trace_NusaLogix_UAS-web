<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Dashboard Utama Administrator (Sesuai Referensi Tampilan UI)
     */
    public function dashboard(Request $request)
    {
        $totalShipments = Shipment::count();
        $inTransitCount = Shipment::where('status', 'IN_TRANSIT')->count();
        $deliveredCount = Shipment::where('status', 'DELIVERED')->count();
        
        // Perhitungan delay: expected_arrival < now() dan belum DELIVERED
        $delayedCount = Shipment::where('status', '!=', 'DELIVERED')
            ->whereNotNull('expected_arrival')
            ->where('expected_arrival', '<', now())
            ->count();

        $exceptionsCount = ShipmentException::where('status', 'OPEN')->count();

        // Data Chart: Shipments by status
        $statusCounts = [
            'CREATED' => Shipment::where('status', 'CREATED')->count(),
            'BOOKED' => Shipment::where('status', 'BOOKED')->count(),
            'PICKED_UP' => Shipment::where('status', 'PICKED_UP')->count(),
            'IN_TRANSIT' => $inTransitCount,
            'DELIVERED' => $deliveredCount,
        ];

        // Data Chart: Carriers delay rate
        $carriers = Carrier::withCount(['shipments' => function ($q) {
            $q->where('status', '!=', 'DELIVERED')
              ->whereNotNull('expected_arrival')
              ->where('expected_arrival', '<', now());
        }, 'shipments as total_shipments_count'])->get();

        $carrierStats = $carriers->map(function ($c) {
            $delayPercent = $c->total_shipments_count > 0 
                ? round(($c->shipments_count / $c->total_shipments_count) * 100, 1) 
                : 0;
            return [
                'name' => $c->name,
                'delayed' => $c->shipments_count,
                'total' => $c->total_shipments_count,
                'rate' => $delayPercent,
            ];
        });

        // Hitung rata-rata delay rate
        $avgDelayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0;

        // Query Recent Shipments dengan filter search jika ada
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions']);
        
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('carrier', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->take(10)->get();

        // Ambil lokasi gudang/pelabuhan untuk peta interaktif
        $locations = Location::all();
        $activeShipmentsForMap = Shipment::with(['origin', 'destination', 'trackingEvents', 'carrier'])
            ->whereIn('status', ['IN_TRANSIT', 'PICKED_UP', 'BOOKED', 'CREATED'])
            ->get();

        return view('admin.dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'exceptionsCount',
            'statusCounts',
            'carrierStats',
            'avgDelayRate',
            'shipments',
            'locations',
            'activeShipmentsForMap'
        ));
    }

    /**
     * Manajemen Pengguna (Users)
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $users = $query->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,logistics_operator,customer'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_USER',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'description' => "Admin membuat pengguna baru: {$user->name} ({$user->role})",
        ]);

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function destroyUser($id)
    {
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $user = User::findOrFail($id);
        $name = $user->name;
        $user->delete();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'DELETE_USER',
            'entity_type' => 'User',
            'entity_id' => $id,
            'description' => "Admin menghapus pengguna: {$name}",
        ]);

        return redirect()->route('admin.users')->with('success', "Pengguna {$name} berhasil dihapus.");
    }

    /**
     * Manajemen Perusahaan Logistik (Carriers)
     */
    public function carriers()
    {
        $carriers = Carrier::withCount('shipments')->latest()->get();
        return view('admin.carriers.index', compact('carriers'));
    }

    public function storeCarrier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:carriers,code',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $carrier = Carrier::create($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_CARRIER',
            'entity_type' => 'Carrier',
            'entity_id' => $carrier->id,
            'description' => "Admin menambahkan carrier baru: {$carrier->name} ({$carrier->code})",
        ]);

        return redirect()->route('admin.carriers')->with('success', 'Carrier berhasil ditambahkan.');
    }

    public function destroyCarrier($id)
    {
        $carrier = Carrier::findOrFail($id);
        $name = $carrier->name;
        $carrier->delete();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'DELETE_CARRIER',
            'entity_type' => 'Carrier',
            'entity_id' => $id,
            'description' => "Admin menghapus carrier: {$name}",
        ]);

        return redirect()->route('admin.carriers')->with('success', "Carrier {$name} berhasil dihapus.");
    }

    /**
     * Manajemen Lokasi Gudang & Koordinat (Locations)
     */
    public function locations()
    {
        $locations = Location::latest()->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $location = Location::create($validated);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_LOCATION',
            'entity_type' => 'Location',
            'entity_id' => $location->id,
            'description' => "Admin menambahkan lokasi koordinat: {$location->name}, {$location->city}",
        ]);

        return redirect()->route('admin.locations')->with('success', 'Lokasi titik berhasil ditambahkan.');
    }

    public function destroyLocation($id)
    {
        $location = Location::findOrFail($id);
        $name = $location->name;
        $location->delete();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'DELETE_LOCATION',
            'entity_type' => 'Location',
            'entity_id' => $id,
            'description' => "Admin menghapus lokasi titik: {$name}",
        ]);

        return redirect()->route('admin.locations')->with('success', "Lokasi {$name} berhasil dihapus.");
    }

    /**
     * Pemantauan Seluruh Data Pengiriman (All Shipments)
     */
    public function shipments(Request $request)
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhereHas('customer', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }

        $shipments = $query->latest()->paginate(10);
        $carriers = Carrier::all();

        return view('admin.shipments.index', compact('shipments', 'carriers'));
    }

    /**
     * Ekspor Laporan Data Seluruh Pengiriman Kargo (Excel / CSV)
     */
    public function exportShipments(Request $request, \App\Services\ShipmentExportService $exportService)
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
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
            'action' => 'EXPORT_SHIPMENTS',
            'entity_type' => 'Shipment',
            'entity_id' => 0,
            'description' => "Admin mengekspor laporan kargo ({$shipments->count()} baris) dalam format " . strtoupper($format),
        ]);

        return $exportService->export($shipments, $format, 'Laporan Seluruh Pengiriman Kargo (Global)');
    }

    public function showShipment($id)
    {
        $shipment = Shipment::with([
            'customer', 
            'carrier', 
            'origin', 
            'destination', 
            'trackingEvents.creator', 
            'exceptions'
        ])->findOrFail($id);

        return view('admin.shipments.show', compact('shipment'));
    }

    /**
     * Melihat Catatan Aktivitas Sistem (Audit Logs)
     */
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('action')) {
            $query->where('action', 'like', "%{$request->action}%");
        }

        $logs = $query->latest()->paginate(15);
        return view('admin.audit_logs.index', compact('logs'));
    }
}
