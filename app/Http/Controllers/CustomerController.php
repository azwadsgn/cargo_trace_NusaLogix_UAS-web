<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Dashboard Khusus Customer: Hanya menampilkan pengiriman milik customer yang sedang login
     */
    public function dashboard(Request $request)
    {
        $userId = Auth::id();

        // 1. Fitur Cepat: Jika customer mencari / melacak nomor resi tertentu secara langsung
        if ($request->filled('track_number')) {
            $trackNum = trim($request->track_number);
            $foundShipment = Shipment::where('customer_id', $userId)
                ->where('shipment_number', $trackNum)
                ->first();

            if ($foundShipment) {
                return redirect()->route('customer.shipments.track', $foundShipment->id);
            }

            return redirect()->route('customer.dashboard')
                ->with('error', "Nomor resi '{$trackNum}' tidak ditemukan atau bukan milik akun Anda.");
        }

        // Query HANYA kiriman milik customer yang sedang login
        $query = Shipment::with(['carrier', 'origin', 'destination', 'exceptions', 'trackingEvents'])
            ->where('customer_id', $userId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(10);
        $myShipmentsList = Shipment::where('customer_id', $userId)->latest()->get();

        // Statistik khusus pelanggan ini
        $myTotal = Shipment::where('customer_id', $userId)->count();
        $myInTransit = Shipment::where('customer_id', $userId)->where('status', 'IN_TRANSIT')->count();
        $myDelivered = Shipment::where('customer_id', $userId)->where('status', 'DELIVERED')->count();
        $myExceptions = Shipment::where('customer_id', $userId)
            ->whereHas('exceptions', fn($q) => $q->where('status', 'OPEN'))
            ->count();

        return view('customer.dashboard', compact(
            'shipments',
            'myShipmentsList',
            'myTotal',
            'myInTransit',
            'myDelivered',
            'myExceptions'
        ));
    }

    /**
     * Ekspor Riwayat Pengiriman Pelanggan (Excel / CSV)
     */
    public function exportShipments(Request $request, \App\Services\ShipmentExportService $exportService)
    {
        $userId = Auth::id();
        $query = Shipment::with(['carrier', 'origin', 'destination', 'exceptions'])
            ->where('customer_id', $userId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->get();
        $format = $request->query('format', 'excel');

        return $exportService->export($shipments, $format, 'Riwayat Pengiriman Kargo Saya');
    }

    /**
     * Langsung membuka pelacakan & linimasa kargo terbaru/aktif milik pelanggan
     */
    public function trackLatest()
    {
        $userId = Auth::id();

        // Cari kargo yang sedang IN_TRANSIT (dalam perjalanan) lebih dulu, jika tidak ada cari yang paling baru
        $latestShipment = Shipment::where('customer_id', $userId)
            ->orderByRaw("CASE WHEN status = 'IN_TRANSIT' THEN 1 ELSE 2 END")
            ->latest()
            ->first();

        if ($latestShipment) {
            return redirect()->route('customer.shipments.track', $latestShipment->id);
        }

        // Jika belum ada pengiriman, tetap buka halaman Lacak & Linimasa dengan tampilan 'Belum Ada Pengiriman'
        return view('customer.track', ['shipment' => null]);
    }

    /**
     * Halaman Detail Pelacakan Interaktif (Peta Leaflet.js, Linimasa Timeline, dan Peringatan Exception)
     */
    public function track($id)
    {
        $userId = Auth::id();

        // Otorisasi: Pastikan shipment ini milik user yang sedang login!
        $shipment = Shipment::with([
            'carrier',
            'origin',
            'destination',
            'trackingEvents' => fn($q) => $q->orderBy('event_timestamp', 'asc'),
            'exceptions' => fn($q) => $q->latest()
        ])->where('customer_id', $userId)->findOrFail($id);

        return view('customer.track', compact('shipment'));
    }
}
