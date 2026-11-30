<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;

class SearchController extends Controller
{
    /**
     * Live Autocomplete Search untuk Navbar Atas
     */
    public function autocomplete(Request $request)
    {
        $query = trim($request->input('q', ''));
        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'query' => $query,
                'total_count' => 0,
                'results' => [
                    'shipments' => [],
                    'carriers' => [],
                    'locations' => [],
                ]
            ]);
        }

        $user = Auth::user();
        $role = $user ? $user->role : 'guest';

        // 1. Pencarian Pengiriman Kargo (Role-aware)
        $shipmentsQuery = Shipment::with(['origin', 'destination', 'carrier']);
        if ($role === 'customer' && $user) {
            $shipmentsQuery->where('customer_id', $user->id);
        }

        $shipments = $shipmentsQuery->where(function($q) use ($query) {
            $q->where('shipment_number', 'LIKE', "%{$query}%")
              ->orWhere('cargo_type', 'LIKE', "%{$query}%")
              ->orWhereHas('carrier', fn($cq) => $cq->where('name', 'LIKE', "%{$query}%"))
              ->orWhereHas('origin', fn($oq) => $oq->where('city', 'LIKE', "%{$query}%")->orWhere('name', 'LIKE', "%{$query}%"))
              ->orWhereHas('destination', fn($dq) => $dq->where('city', 'LIKE', "%{$query}%")->orWhere('name', 'LIKE', "%{$query}%"));
        })->take(5)->get();

        $formattedShipments = $shipments->map(function($s) use ($role) {
            $url = match($role) {
                'customer' => route('customer.shipments.track', $s->id, false),
                'logistics_operator' => route('operator.shipments.show', $s->id, false),
                default => route('admin.shipments.show', $s->id, false),
            };

            return [
                'id' => $s->id,
                'number' => $s->shipment_number,
                'status' => $s->status,
                'cargo' => $s->cargo_type,
                'route' => ($s->origin->city ?? 'Origin') . ' → ' . ($s->destination->city ?? 'Tujuan'),
                'carrier' => $s->carrier->name ?? '-',
                'url' => $url,
            ];
        });

        // 2. Pencarian Ekspedisi (Carrier - Hanya untuk Admin & Operator)
        $formattedCarriers = [];
        if ($role !== 'customer') {
            $carriers = Carrier::where('name', 'LIKE', "%{$query}%")
                ->orWhere('transport_mode', 'LIKE', "%{$query}%")
                ->take(3)
                ->get();

            $formattedCarriers = $carriers->map(function($c) use ($role) {
                $carrierUrl = ($role === 'admin') ? route('admin.carriers', [], false) : route('operator.dashboard', [], false);
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'mode' => $c->transport_mode,
                    'url' => $carrierUrl,
                ];
            });
        }

        // 3. Pencarian Lokasi & Pelabuhan (Hanya untuk Admin & Operator)
        $formattedLocations = [];
        if ($role !== 'customer') {
            $locations = Location::where('name', 'LIKE', "%{$query}%")
                ->orWhere('city', 'LIKE', "%{$query}%")
                ->orWhere('country', 'LIKE', "%{$query}%")
                ->take(3)
                ->get();

            $formattedLocations = $locations->map(function($l) use ($role) {
                $locUrl = ($role === 'admin') ? route('admin.locations', [], false) : route('operator.dashboard', [], false);
                return [
                    'id' => $l->id,
                    'name' => $l->name,
                    'city' => $l->city,
                    'country' => $l->country,
                    'url' => $locUrl,
                ];
            });
        }

        $totalCount = count($formattedShipments) + count($formattedCarriers) + count($formattedLocations);

        return response()->json([
            'success' => true,
            'query' => $query,
            'total_count' => $totalCount,
            'results' => [
                'shipments' => $formattedShipments,
                'carriers' => $formattedCarriers,
                'locations' => $formattedLocations,
            ]
        ]);
    }
}
