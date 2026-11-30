@extends('layouts.app')

@section('title', 'Detail Pengiriman ' . $shipment->shipment_number)
@section('page_title', 'Shipment Audit Detail')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Ringkasan -->
    <div class="metric-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <a href="{{ route('admin.shipments') }}" class="btn btn-sm btn-light border rounded-pill px-3 mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
                <h4 class="fw-bold text-dark mb-1">
                    Shipment #{{ $shipment->shipment_number }}
                </h4>
                <div class="text-secondary small">
                    Customer: <span class="fw-semibold text-dark">{{ $shipment->customer->name ?? '-' }}</span> | 
                    Carrier: <span class="fw-semibold text-dark">{{ $shipment->carrier->name ?? '-' }}</span>
                </div>
            </div>
            <div>
                <span class="badge-status {{ strtolower(str_replace('_', '-', $shipment->status)) }}" style="font-size: 0.95rem; padding: 8px 16px;">
                    STATUS: {{ $shipment->status }}
                </span>
            </div>
        </div>
    </div>

    <!-- Visualisasi Sensor IoT Kargo Elektronik (Suhu, Kelembaban & Guncangan - Lebar Penuh) -->
    @include('partials.iot_telemetry', ['shipment' => $shipment])

    <div class="row g-4">
        <!-- Rute & Informasi Utama -->
        <div class="col-12 col-lg-7">
            <div class="metric-card mb-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-route text-primary me-2"></i>Rute & Data Muatan</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Origin (Asal)</small>
                            <span class="fw-bold text-dark">{{ $shipment->origin->name ?? '-' }}</span>
                            <div class="small text-secondary">{{ $shipment->origin->city ?? '' }}, {{ $shipment->origin->country ?? '' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Destination (Tujuan)</small>
                            <span class="fw-bold text-dark">{{ $shipment->destination->name ?? '-' }}</span>
                            <div class="small text-secondary">{{ $shipment->destination->city ?? '' }}, {{ $shipment->destination->country ?? '' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Jenis Kargo Elektronik</small>
                            <span class="fw-semibold text-dark">{{ $shipment->cargo_type }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Berat Total</small>
                            <span class="fw-semibold text-dark">{{ $shipment->weight ? $shipment->weight . ' kg' : '-' }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block">Estimasi Tiba (ETA)</small>
                            <span class="fw-semibold text-dark">{{ $shipment->expected_arrival ? date('d M Y H:i', strtotime($shipment->expected_arrival)) : '-' }}</span>
                        </div>
                    </div>
                    @if($shipment->handling_instructions || $shipment->security_seal_number)
                    <div class="col-12">
                        <div class="p-3 rounded-3 border" style="background-color: #f0fdf4;">
                            <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                                <div>
                                    <small class="text-success fw-bold d-block"><i class="fa-solid fa-shield-halved me-1"></i>PENANGANAN KHUSUS ELEKTRONIK</small>
                                    <span class="text-dark small">{{ $shipment->handling_instructions ?? 'ESD Safe, Climate-Controlled' }}</span>
                                </div>
                                @if($shipment->security_seal_number)
                                <div class="text-sm-end">
                                    <small class="text-muted d-block">SEGEL PENGAMAN</small>
                                    <code class="fw-bold text-dark">{{ $shipment->security_seal_number }}</code>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Peta Visual Rute Satelit -->
            <div class="metric-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-satellite-dish text-success me-2"></i>Peta Perjalanan Satelit (Visual Realtime)</h6>
                        <small class="text-secondary">Pelacakan posisi fisik armada dan checkpoint rute jalur laut, udara & darat</small>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-satellite me-1"></i>Google Hybrid Mode
                    </span>
                </div>
                <div id="shipmentDetailMap" style="height: 360px; border-radius: 14px; overflow: hidden; border: 1px solid #e2e8f0; z-index: 1;"></div>
            </div>
        </div>

        <!-- Linimasa Riwayat Tracking & Exceptions -->
        <div class="col-12 col-lg-5">
            <!-- Catatan Kendala / Exception jika ada -->
            @if($shipment->exceptions->count() > 0)
            <div class="metric-card mb-4 border-danger-subtle bg-danger-subtle bg-opacity-25">
                <h6 class="fw-bold text-danger mb-2"><i class="fa-solid fa-triangle-exclamation me-2"></i>Laporan Kendala (Exceptions)</h6>
                @foreach($shipment->exceptions as $ex)
                    <div class="border-bottom border-danger-subtle pb-2 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-danger">{{ $ex->exception_type }}</span>
                            <span class="badge bg-{{ $ex->status == 'RESOLVED' ? 'success' : 'warning text-dark' }}">{{ $ex->status }}</span>
                        </div>
                        <p class="small text-dark mt-2 mb-1">{{ $ex->notes }}</p>
                        <small class="text-muted">{{ date('d M Y H:i', strtotime($ex->detected_at)) }}</small>
                    </div>
                @endforeach
            </div>
            @endif

            <!-- Riwayat Tracking Events (Audit View) -->
            <div class="metric-card">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-timeline text-primary me-2"></i>Riwayat Checkpoint Perjalanan</h6>
                <div class="timeline position-relative ps-3" style="border-left: 2px solid #e2e8f0; margin-left: 8px;">
                    @forelse($shipment->trackingEvents as $event)
                    <div class="mb-4 position-relative">
                        <div style="position: absolute; left: -22px; top: 0; width: 12px; height: 12px; border-radius: 50%; background-color: #16a34a; border: 2px solid white;"></div>
                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $event->event_type }} - {{ $event->location_name }}</div>
                        <small class="text-secondary d-block mb-1">{{ date('d M Y, H:i', strtotime($event->event_timestamp)) }}</small>
                        <p class="small text-muted mb-1">{{ $event->description }}</p>
                        <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">Oleh: {{ $event->creator->name ?? 'System' }}</span>
                    </div>
                    @empty
                    <p class="text-muted small">Belum ada titik riwayat perjalanan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('shipmentDetailMap', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([0, 0], 2);

    // Layer 1: Google Hybrid (Satelit Nyata + Nama Tempat & Perairan Nyata)
    const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps Satellite Imagery',
        maxZoom: 20
    });

    // Layer 2: Google Roadmap (Peta Jalan Google Maps)
    const googleRoadmap = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps',
        maxZoom: 20
    });

    // Layer 3: Esri World Street Map (Navigasi Maritim)
    const esriStreets = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri',
        maxZoom: 18
    });

    // Layer 4: OpenStreetMap Standard
    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        subdomains: ['a', 'b', 'c'],
        maxZoom: 19
    });

    // Jadikan Google Hybrid sebagai default satelit nyata
    googleHybrid.addTo(map);

    L.control.layers({
        '🛰️ Satelit Nyata (Google Hybrid)': googleHybrid,
        '🗺️ Google Maps Roadmap': googleRoadmap,
        '🚢 Esri World Street (Maritim)': esriStreets,
        '📍 OpenStreetMap Standar': osmStandard
    }, null, { position: 'topright' }).addTo(map);

    setTimeout(function() {
        map.invalidateSize();
    }, 250);

    const latlngs = [];

    // Origin Marker
    @if($shipment->origin && $shipment->origin->latitude && $shipment->origin->longitude)
        const originMarker = L.marker([{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}])
            .addTo(map)
            .bindPopup("<b>Asal: {{ addslashes($shipment->origin->name) }}</b><br>{{ addslashes($shipment->origin->city) }}");
        latlngs.push([{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}]);
    @endif

    // Tracking Event Waypoints
    @foreach($shipment->trackingEvents as $ev)
        @if($ev->latitude && $ev->longitude)
            L.circleMarker([{{ $ev->latitude }}, {{ $ev->longitude }}], {
                radius: 6,
                fillColor: '#f59e0b',
                color: '#fff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(map).bindPopup("<b>Checkpoint: {{ addslashes($ev->location_name) }}</b><br>{{ addslashes($ev->description) }}");
            latlngs.push([{{ $ev->latitude }}, {{ $ev->longitude }}]);
        @endif
    @endforeach

    // Destination Marker
    @if($shipment->destination && $shipment->destination->latitude && $shipment->destination->longitude)
        const destMarker = L.marker([{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}])
            .addTo(map)
            .bindPopup("<b>Tujuan: {{ addslashes($shipment->destination->name) }}</b><br>{{ addslashes($shipment->destination->city) }}");
        latlngs.push([{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}]);
    @endif

    if (latlngs.length > 1) {
        const polyline = L.polyline(latlngs, { color: '#16a34a', weight: 4, dashArray: '6, 8' }).addTo(map);
        try {
            map.fitBounds(polyline.getBounds(), { padding: [35, 35] });
        } catch(e) {
            map.setView(latlngs[0], 7);
        }
    } else if (latlngs.length === 1) {
        map.setView(latlngs[0], 10);
    }

    // Marker Armada Transportasi Aktif
    @php
        $latestEvent = $shipment->trackingEvents->last();
        $activeLat = $latestEvent?->latitude ?? ($shipment->status === 'DELIVERED' ? $shipment->destination?->latitude : $shipment->origin?->latitude);
        $activeLng = $latestEvent?->longitude ?? ($shipment->status === 'DELIVERED' ? $shipment->destination?->longitude : $shipment->origin?->longitude);
        $activeLocationName = $latestEvent?->location_name ?? ($shipment->status === 'DELIVERED' ? $shipment->destination?->name : $shipment->origin?->name);

        $combinedText = strtolower(
            ($shipment->carrier->name ?? '') . ' ' .
            ($shipment->cargo_type ?? '') . ' ' .
            ($shipment->origin->name ?? '') . ' ' .
            ($shipment->destination->name ?? '') . ' ' .
            ($activeLocationName ?? '')
        );

        if (str_contains($combinedText, 'air') || str_contains($combinedText, 'sfo') || str_contains($combinedText, 'wafer') || str_contains($combinedText, 'flight')) {
            $vehicleType = 'plane';
            $vehicleIcon = 'fa-plane-departure';
            $vehicleTitle = 'Pesawat Kargo Udara (Air Freight)';
        } elseif (str_contains($combinedText, 'port') || str_contains($combinedText, 'pelabuhan') || str_contains($combinedText, 'selat') || str_contains($combinedText, 'harbor') || str_contains($combinedText, 'marine') || str_contains($combinedText, 'sea') || str_contains($combinedText, 'rotterdam') || str_contains($combinedText, 'psa')) {
            $vehicleType = 'ship';
            $vehicleIcon = 'fa-ship';
            $vehicleTitle = 'Kapal Kontainer Kargo (Container Vessel)';
        } else {
            $vehicleType = 'truck';
            $vehicleIcon = 'fa-truck-moving';
            $vehicleTitle = 'Truk Kontainer Kargo (Road Haulier)';
        }
    @endphp

    @if($activeLat && $activeLng)
        const vehicleDivHtml = `
            <div class="vehicle-marker-icon vehicle-marker-{{ $vehicleType }}" title="{{ $vehicleTitle }}">
                <i class="fa-solid {{ $vehicleIcon }}"></i>
            </div>
        `;

        const vehicleIcon = L.divIcon({
            className: 'custom-vehicle-icon',
            html: vehicleDivHtml,
            iconSize: [44, 44],
            iconAnchor: [22, 22],
            popupAnchor: [0, -24]
        });

        L.marker([{{ $activeLat }}, {{ $activeLng }}], {
            icon: vehicleIcon,
            zIndexOffset: 1500
        }).addTo(map).bindPopup(`
            <div style="font-size: 0.85rem; min-width: 190px;">
                <span class="badge bg-success mb-1">ARMADA BEROPERASI</span>
                <h6 class="fw-bold mb-1 text-dark"><i class="fa-solid {{ $vehicleIcon }} text-success me-1"></i>{{ $vehicleTitle }}</h6>
                <div class="small text-secondary mb-1">Posisi: <strong>{{ addslashes($activeLocationName ?? 'En Route') }}</strong></div>
                <div class="small text-muted">Status: {{ $shipment->status }}</div>
            </div>
        `);
    @endif
});
</script>
@endpush
