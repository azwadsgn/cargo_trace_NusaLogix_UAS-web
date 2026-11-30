@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    #overviewMap .leaflet-control-attribution {
        font-size: 0.62rem !important;
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(3px);
        padding: 1px 6px !important;
        max-width: 88%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #overviewMap .leaflet-control-layers {
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1) !important;
    }
    #overviewMap .leaflet-bar a {
        width: 28px !important;
        height: 28px !important;
        line-height: 28px !important;
        font-size: 13px !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- Stat Cards Row (Tema Hijau Elegan Berlatar Putih) -->
    <div class="row g-3 mb-4">
        <!-- Total Shipments -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Total Shipments</span>
                    <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $totalShipments }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
            </div>
        </div>

        <!-- In Transit -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">In Transit</span>
                    <h3 class="fw-bold mt-2 mb-0" style="color: #059669;">{{ $inTransitCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #ecfdf5; color: #059669;">
                    <i class="fa-solid fa-truck-moving"></i>
                </div>
            </div>
        </div>

        <!-- Delivered -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Delivered</span>
                    <h3 class="fw-bold mt-2 mb-0 text-success">{{ $deliveredCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-truck"></i>
                </div>
            </div>
        </div>

        <!-- Delayed -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Delayed</span>
                    <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $delayedCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #ffedd5; color: #ea580c;">
                    <i class="fa-regular fa-clock"></i>
                </div>
            </div>
        </div>

        <!-- Open Exceptions -->
        <div class="col-12 col-sm-6 col-xl">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Open Exceptions</span>
                    <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $exceptionsCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #fee2e2; color: #dc2626;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row (2 Kolom Lebar: 6 - 6) -->
    <div class="row g-4 mb-4">
        <!-- Shipments by Status (Bar Chart) -->
        <div class="col-12 col-lg-6">
            <div class="metric-card h-100 d-flex flex-column justify-content-between p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Shipments by Status</h6>
                        <small class="text-secondary">Overview of shipments by lifecycle status</small>
                    </div>
                </div>
                <div style="height: 260px; position: relative;" class="w-100 mt-auto">
                    <canvas id="shipmentsStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Delay Rate by Carrier (Doughnut Chart) -->
        <div class="col-12 col-lg-6">
            <div class="metric-card h-100 d-flex flex-column justify-content-between p-4">
                <div class="mb-3">
                    <h6 class="fw-bold text-dark mb-1">Delay Rate by Carrier</h6>
                    <small class="text-secondary">Distribution of delay rates across carriers</small>
                </div>
                <div style="height: 260px; position: relative;" class="w-100 mt-auto">
                    <canvas id="carrierDelayChart"></canvas>
                    <div style="position: absolute; top: 43%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                        <span class="fw-bold text-dark" style="font-size: 1.45rem; letter-spacing: -0.5px;">{{ $avgDelayRate }}%</span>
                        <div class="text-muted fw-semibold" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.4px;">Avg Delay</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peta Global Seluruh Armada Pengiriman (Full Width & Luas: Col-12) -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="metric-card p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="fa-solid fa-satellite-dish text-success me-2"></i>Peta Pemantauan Armada Seluruh Pengiriman Global
                            </h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-circle text-success me-1 fa-fade"></i>Live Radar
                            </span>
                        </div>
                        <p class="text-secondary small mb-0">
                            Visualisasi posisi fisik armada, jalur rute lintas samudera & benua, serta titik hub logistik dunia secara realtime.
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-light text-secondary border px-3 py-2 fw-semibold" style="font-size: 0.8rem;">
                            <i class="fa-solid fa-location-crosshairs text-primary me-1"></i>{{ count($activeShipmentsForMap) }} Armada Bergerak
                        </span>
                        <a href="{{ route('tracking.map') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 shadow-xs fw-semibold text-nowrap">
                            <i class="fa-solid fa-expand me-1"></i> Buka Radar Peta Penuh
                        </a>
                    </div>
                </div>
                <div id="overviewMap" style="height: 480px; border-radius: 16px; z-index: 1; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.06);" class="w-100"></div>
            </div>
        </div>
    </div>

    <!-- Recent Shipments Table -->
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Recent Shipments</h5>
                <p class="text-secondary small mb-0">Live overview of all customer shipments (Admin Global View)</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-filter me-1"></i> Filter Status
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-1" style="border-color: #e2e8f0;">
                        <li><a class="dropdown-item rounded" href="{{ route('admin.dashboard') }}">All Statuses</a></li>
                        <li><a class="dropdown-item rounded" href="{{ route('admin.dashboard', ['status' => 'IN_TRANSIT']) }}">In Transit</a></li>
                        <li><a class="dropdown-item rounded" href="{{ route('admin.dashboard', ['status' => 'DELIVERED']) }}">Delivered</a></li>
                        <li><a class="dropdown-item rounded" href="{{ route('admin.dashboard', ['status' => 'CREATED']) }}">Created</a></li>
                    </ul>
                </div>
                <a href="{{ route('admin.shipments') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View All
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Shipment No.</th>
                        <th>Customer</th>
                        <th>Carrier</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>ETA</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($shipments as $shipment)
                    @php
                        $isDelayed = $shipment->status !== 'DELIVERED' && $shipment->expected_arrival && \Carbon\Carbon::parse($shipment->expected_arrival)->isPast();
                        $statusClass = match($shipment->status) {
                            'IN_TRANSIT' => 'in-transit',
                            'DELIVERED' => 'delivered',
                            'PICKED_UP' => 'picked-up',
                            'BOOKED' => 'booked',
                            default => 'created',
                        };
                    @endphp
                    <tr>
                        <td class="ps-3 fw-bold" style="color: #16a34a;">
                            {{ $shipment->shipment_number }}
                        </td>
                        <td class="fw-semibold text-dark">{{ $shipment->customer->name ?? 'N/A' }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center gap-1 text-secondary">
                                <i class="fa-solid fa-truck-fast text-muted small"></i>
                                {{ $shipment->carrier->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td>{{ $shipment->origin->city ?? 'N/A' }}, {{ $shipment->origin->country ?? '' }}</td>
                        <td>{{ $shipment->destination->city ?? 'N/A' }}, {{ $shipment->destination->country ?? '' }}</td>
                        <td class="text-secondary">
                            {{ $shipment->expected_arrival ? date('Y-m-d', strtotime($shipment->expected_arrival)) : '-' }}
                        </td>
                        <td>
                            <div class="d-inline-flex flex-column gap-1 align-items-start">
                                <span class="badge-status {{ $statusClass }}">{{ $shipment->status }}</span>
                                @if($isDelayed)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0.5 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.2px;">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Delayed
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.shipments.show', $shipment->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 py-1 text-secondary" style="font-size: 0.78rem;">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-box-open fa-2x mb-2 d-block text-secondary opacity-50"></i>
                            Belum ada data pengiriman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Chart Shipments by Status (Tema Hijau)
    const statusCtx = document.getElementById('shipmentsStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: ['Created', 'Booked', 'Picked Up', 'In Transit', 'Delivered'],
            datasets: [{
                data: [
                    {{ $statusCounts['CREATED'] ?? 0 }},
                    {{ $statusCounts['BOOKED'] ?? 0 }},
                    {{ $statusCounts['PICKED_UP'] ?? 0 }},
                    {{ $statusCounts['IN_TRANSIT'] ?? 0 }},
                    {{ $statusCounts['DELIVERED'] ?? 0 }}
                ],
                backgroundColor: [
                    '#cbd5e1',
                    '#94a3b8',
                    '#f59e0b',
                    '#10b981',
                    '#16a34a'
                ],
                borderRadius: 8,
                maxBarThickness: 34
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        precision: 0,
                        stepSize: 1,
                        callback: function(value) {
                            if (Math.floor(value) === value) {
                                return value;
                            }
                        }
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Chart Delay Rate by Carrier
    const carrierCtx = document.getElementById('carrierDelayChart').getContext('2d');
    new Chart(carrierCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($carrierStats->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($carrierStats->pluck('rate')) !!},
                backgroundColor: ['#16a34a', '#f97316', '#3b82f6', '#06b6d4', '#8b5cf6'],
                cutout: '72%',
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom', 
                    labels: { 
                        boxWidth: 8, 
                        boxHeight: 8,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 8,
                        font: { size: 10 } 
                    } 
                }
            }
        }
    });

    // 3. Leaflet Overview Map (Mode Satelit Nyata Google Hybrid Lega & Luas)
    const map = L.map('overviewMap', { 
        zoomControl: true, 
        scrollWheelZoom: true 
    }).setView([15, 105], 3);

    const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps Satellite Imagery',
        maxZoom: 20
    });

    const googleRoadmap = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps',
        maxZoom: 20
    });

    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        subdomains: ['a', 'b', 'c'],
        maxZoom: 19
    });

    googleHybrid.addTo(map);

    L.control.layers({
        '🛰️ Satelit Nyata (Google Hybrid)': googleHybrid,
        '🗺️ Google Maps Roadmap': googleRoadmap,
        '📍 OpenStreetMap Standar': osmStandard
    }, null, { position: 'topright' }).addTo(map);

    setTimeout(() => {
        if (map) map.invalidateSize();
    }, 250);

    const locations = {!! json_encode($locations) !!};
    const markers = [];
    locations.forEach(loc => {
        if (loc.latitude && loc.longitude) {
            const marker = L.circleMarker([loc.latitude, loc.longitude], {
                radius: 6,
                fillColor: '#10b981',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.95
            }).addTo(map);
            marker.bindPopup(`
                <div style="font-size: 0.84rem;">
                    <span class="badge bg-success mb-1">HUB LOGISTIK</span>
                    <h6 class="fw-bold mb-1 text-dark">${loc.name}</h6>
                    <div class="small text-secondary">${loc.city}, ${loc.country}</div>
                </div>
            `);
            markers.push(marker);
        }
    });

    // Tampilkan Seluruh Rute & Armada Pengiriman yang Sedang Berjalan
    @foreach($activeShipmentsForMap as $actShp)
        @php
            $originLat = $actShp->origin->latitude ?? null;
            $originLng = $actShp->origin->longitude ?? null;
            $destLat = $actShp->destination->latitude ?? null;
            $destLng = $actShp->destination->longitude ?? null;

            $latestEv = $actShp->trackingEvents->last();
            $vehLat = $latestEv?->latitude ?? $originLat;
            $vehLng = $latestEv?->longitude ?? $originLng;
            $comb = strtolower(($actShp->carrier->name ?? '') . ' ' . ($actShp->cargo_type ?? '') . ' ' . ($actShp->origin->name ?? '') . ' ' . ($actShp->destination->name ?? ''));
            
            if (str_contains($comb, 'air') || str_contains($comb, 'sfo') || str_contains($comb, 'flight') || str_contains($comb, 'wafer')) {
                $vType = 'plane';
                $vIcon = 'fa-plane-departure';
                $vColor = '#818cf8';
                $vName = 'Pesawat Kargo Udara';
            } elseif (str_contains($comb, 'port') || str_contains($comb, 'pelabuhan') || str_contains($comb, 'selat') || str_contains($comb, 'harbor') || str_contains($comb, 'marine') || str_contains($comb, 'sea') || str_contains($comb, 'rotterdam') || str_contains($comb, 'psa')) {
                $vType = 'ship';
                $vIcon = 'fa-ship';
                $vColor = '#38bdf8';
                $vName = 'Kapal Kontainer Samudera';
            } else {
                $vType = 'truck';
                $vIcon = 'fa-truck-moving';
                $vColor = '#4ade80';
                $vName = 'Truk Kontainer Intermodal';
            }
        @endphp

        @if($originLat && $originLng && $destLat && $destLng)
            // Gambar Garis Rute yang Menghubungkan Asal -> Posisi Terkini -> Tujuan
            const routePoints{{ $loop->index }} = [
                [{{ $originLat }}, {{ $originLng }}],
                @if($vehLat && $vehLng) [{{ $vehLat }}, {{ $vehLng }}], @endif
                [{{ $destLat }}, {{ $destLng }}]
            ];
            L.polyline(routePoints{{ $loop->index }}, {
                color: '{{ $vColor }}',
                weight: 3,
                dashArray: '6, 8',
                opacity: 0.85
            }).addTo(map);
        @endif

        @if($vehLat && $vehLng)
            const vIconHtml{{ $loop->index }} = `
                <div class="vehicle-marker-icon vehicle-marker-{{ $vType }}" style="width: 38px; height: 38px; font-size: 1rem;" title="{{ $vName }} - {{ $actShp->shipment_number }}">
                    <i class="fa-solid {{ $vIcon }}"></i>
                </div>
            `;
            const divIcon{{ $loop->index }} = L.divIcon({
                className: 'custom-vehicle-icon',
                html: vIconHtml{{ $loop->index }},
                iconSize: [38, 38],
                iconAnchor: [19, 19],
                popupAnchor: [0, -22]
            });
            const vMarker{{ $loop->index }} = L.marker([{{ $vehLat }}, {{ $vehLng }}], { icon: divIcon{{ $loop->index }}, zIndexOffset: 1200 }).addTo(map);
            vMarker{{ $loop->index }}.bindPopup(`
                <div style="font-size: 0.85rem; min-width: 210px;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-success">ARMADA BERGERAK</span>
                        <span class="badge bg-light text-secondary border">{{ $actShp->carrier->name ?? 'Carrier' }}</span>
                    </div>
                    <h6 class="fw-bold mb-1 text-dark"><i class="fa-solid {{ $vIcon }} text-success me-1"></i>{{ $vName }}</h6>
                    <div class="small fw-semibold text-primary mb-1">Resi: {{ $actShp->shipment_number }}</div>
                    <div class="small text-secondary mb-1">Muatan: {{ $actShp->cargo_type }}</div>
                    <div class="small text-muted"><i class="fa-solid fa-route me-1"></i>{{ $actShp->origin->city }} &rarr; {{ $actShp->destination->city }}</div>
                    <div class="mt-2 pt-1 border-top text-end">
                        <a href="{{ route('admin.shipments.show', $actShp->id) }}" class="btn btn-sm btn-primary rounded-pill px-2 py-0.5 text-white fw-semibold" style="font-size: 0.72rem;">Buka Detail &rarr;</a>
                    </div>
                </div>
            `);
            markers.push(vMarker{{ $loop->index }});
        @endif
    @endforeach

    if (markers.length > 0) {
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.12));
    }
</script>
@endpush
