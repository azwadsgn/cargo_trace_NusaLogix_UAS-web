<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Location;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalHubController extends Controller
{
    protected ExternalApiService $apiService;

    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * 1. Halaman Peta Pelacakan Interaktif Layar Penuh (Live Tracking Map)
     */
    public function trackingMap(Request $request)
    {
        $user = Auth::user();

        // Filter shipments sesuai role (Customer hanya melihat miliknya, Admin/Operator melihat semua)
        $shipmentsQuery = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents', 'exceptions']);
        
        if ($user->role === 'customer') {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        $allShipments = $shipmentsQuery->latest()->get();

        // Shipment yang sedang aktif dipilih di peta (default: shipment pertama atau dari query ?shipment_id=...)
        $selectedShipment = null;
        if ($request->filled('shipment_id')) {
            $selectedShipment = $allShipments->firstWhere('id', $request->shipment_id);
        }
        if (!$selectedShipment && $allShipments->isNotEmpty()) {
            $selectedShipment = $allShipments->first();
        }

        // Ambil cuaca realtime untuk posisi lokasi terkini shipment yang dipilih
        $currentWeather = null;
        if ($selectedShipment) {
            $latestEvent = $selectedShipment->trackingEvents->last();
            $lat = $latestEvent?->latitude ?? $selectedShipment->origin?->latitude ?? -6.2;
            $lng = $latestEvent?->longitude ?? $selectedShipment->origin?->longitude ?? 106.8;
            $city = $latestEvent?->location_name ?? $selectedShipment->origin?->city ?? 'Current Location';

            $currentWeather = $this->apiService->getWeather($lat, $lng, $city);
        }

        return view('tracking.map', compact('allShipments', 'selectedShipment', 'currentWeather'));
    }

    /**
     * 2. Halaman Global Hub: Cuaca Internasional, Kurs Valas Realtime, dan Berita Logistik Global
     */
    public function globalIntelligence(Request $request)
    {
        // 1. Kurs Valuta Asing Realtime
        $baseCurrency = $request->get('base', 'USD');
        $currencyData = $this->apiService->getExchangeRates($baseCurrency);

        // 2. Cuaca di Pelabuhan & Terminal Utama Dunia
        $portLocations = [
            ['name' => 'Tanjung Priok Gateway', 'city' => 'Jakarta', 'country' => 'Indonesia', 'lat' => -6.1042, 'lng' => 106.8833],
            ['name' => 'PSA Singapore Hub', 'city' => 'Singapore', 'country' => 'Singapore', 'lat' => 1.3521, 'lng' => 103.8198],
            ['name' => 'Port of Rotterdam', 'city' => 'Rotterdam', 'country' => 'Netherlands', 'lat' => 51.9244, 'lng' => 4.4777],
            ['name' => 'Port of Los Angeles', 'city' => 'Los Angeles', 'country' => 'United States', 'lat' => 33.7432, 'lng' => -118.2673],
            ['name' => 'Chicago Logistics Center', 'city' => 'Chicago', 'country' => 'United States', 'lat' => 41.8781, 'lng' => -87.6298],
            ['name' => 'Port of Miami', 'city' => 'Miami', 'country' => 'United States', 'lat' => 25.7617, 'lng' => -80.1918],
        ];

        $portsWeather = [];
        foreach ($portLocations as $port) {
            $portsWeather[] = array_merge(
                $port,
                $this->apiService->getWeather($port['lat'], $port['lng'], $port['city'])
            );
        }

        // 3. Berita Logistik & Perdagangan Internasional
        $newsList = $this->apiService->getGlobalLogisticsNews();

        return view('global_hub.index', compact('currencyData', 'portsWeather', 'newsList', 'baseCurrency'));
    }

    /**
     * 3. Endpoint JSON Kurs Real-time untuk Kalkulator Dinamis
     */
    public function getLiveRatesJson(Request $request)
    {
        $base = $request->get('base', 'USD');
        $force = $request->boolean('refresh', false);
        $currencyData = $this->apiService->getExchangeRates($base, $force);

        return response()->json($currencyData);
    }
}
