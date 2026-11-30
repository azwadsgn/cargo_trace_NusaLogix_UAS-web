@extends('layouts.app')

@section('title', ($shipment ? 'Pelacakan Kargo ' . $shipment->shipment_number : 'Lacak Kargo - Belum Ada Pengiriman') . ' - NusaLogix')
@section('page_title', 'Lacak Kargo & Linimasa')

@push('styles')
<style>
    #customerTrackingMap {
        height: 480px;
        min-height: 400px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        z-index: 1;
    }
    .timeline-container {
        max-height: 480px;
        overflow-y: auto;
    }
    .timeline-item-card {
        cursor: pointer;
        transition: all 0.2s ease;
        border-left: 3px solid #e2e8f0;
    }
    .timeline-item-card:hover {
        background-color: #f0fdf4 !important;
        border-left-color: #16a34a !important;
        transform: translateX(3px);
    }
    .timeline-item-card.active {
        background-color: #f0fdf4 !important;
        border-left-color: #16a34a !important;
    }
    /* Stepper Styling */
    .stepper-item {
        position: relative;
        flex: 1;
        text-align: center;
    }
    .stepper-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }
    .stepper-circle.completed {
        background-color: #16a34a;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(22, 163, 74, 0.3);
    }
    .stepper-circle.active {
        background-color: #ffffff;
        color: #16a34a;
        border: 3px solid #16a34a;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.2);
    }
    .stepper-circle.pending {
        background-color: #f1f5f9;
        color: #94a3b8;
        border: 2px solid #e2e8f0;
    }
    .stepper-line {
        position: absolute;
        top: 21px;
        left: 50%;
        width: 100%;
        height: 3px;
        background-color: #e2e8f0;
        z-index: 1;
    }
    .stepper-line.completed {
        background-color: #16a34a;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
@if(!$shipment)
    <!-- Tampilan Khusus Jika Belum Ada Pengiriman Sama Sekali -->
    <div class="metric-card text-center py-5 px-4 mb-4" style="border-radius: 20px;">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 90px; height: 90px; background: #f0fdf4; color: #16a34a; font-size: 2.75rem;">
                <i class="fa-solid fa-boxes-packing"></i>
            </div>
        </div>
        <h4 class="fw-bold text-dark mb-2">Belum Ada Pengiriman Kargo</h4>
        <p class="text-secondary mx-auto mb-4" style="max-width: 520px; font-size: 0.95rem; line-height: 1.6;">
            Saat ini akun Anda belum memiliki riwayat pengiriman kargo yang didaftarkan oleh Operator Logistik. Setelah operator menerbitkan resi pengiriman Anda, peta rute satelit interaktif, linimasa perjalanan, dan telemetri sensor akan langsung ditampilkan di sini.
        </p>

        <!-- Form Cari Resi Manual -->
        <div class="card border-0 shadow-sm mx-auto p-2 rounded-4 mb-4" style="max-width: 480px; background: #f8fafc; border: 1px solid #e2e8f0 !important;">
            <form action="{{ route('customer.dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="text" name="track_number" class="form-control border-0 shadow-none px-3" placeholder="Punya nomor resi? Ketik di sini..." required style="background: transparent;">
                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 text-nowrap fw-semibold shadow-xs">
                    <i class="fa-solid fa-location-arrow me-1"></i> Lacak
                </button>
            </form>
        </div>

        <div class="d-flex justify-content-center gap-2 flex-wrap">
            <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
            <a href="{{ route('tracking.map') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                <i class="fa-solid fa-map-location-dot me-1"></i> Buka Radar Peta Global
            </a>
        </div>
    </div>
@else
    <!-- Header Ringkasan & Tombol Kembali -->
    <div class="metric-card mb-4 p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Paket Saya
                </a>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h4 class="fw-bold text-dark mb-0">Resi: {{ $shipment->shipment_number }}</h4>
                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold px-3 py-1">
                        <i class="fa-solid fa-microchip me-1"></i> High-Value Electronics
                    </span>
                </div>
                <div class="text-secondary small mt-1">
                    Ekspedisi: <strong class="text-dark">{{ $shipment->carrier->name ?? '-' }}</strong> &bull;
                    Muatan: <strong class="text-dark">{{ $shipment->cargo_type }}</strong> &bull;
                    Berat: <strong class="text-dark">{{ $shipment->weight ? $shipment->weight . ' kg' : '-' }}</strong>
                </div>
            </div>
            
            <div class="text-md-end">
                @php
                    $statusClass = match($shipment->status) {
                        'IN_TRANSIT' => 'in-transit',
                        'DELIVERED' => 'delivered',
                        'PICKED_UP' => 'picked-up',
                        'BOOKED' => 'booked',
                        default => 'created',
                    };
                @endphp
                <div class="small text-muted mb-1">Status Kargo Saat Ini:</div>
                <span class="badge-status {{ $statusClass }}" style="font-size: 0.95rem; padding: 8px 18px;">
                    <i class="fa-solid fa-truck-fast me-1"></i> {{ $shipment->status }}
                </span>
            </div>
        </div>
    </div>

    <!-- Spesifikasi Penanganan & Segel Pengaman Elektronik -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-8">
            <div class="metric-card h-100 p-3 bg-white border">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon" style="background-color: #f0fdf4; color: #16a34a; width: 44px; height: 44px;">
                        <i class="fa-solid fa-shield-halved fa-lg"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">INSTRUKSI PENANGANAN KHUSUS (ELECTRONICS PROTOCOL)</small>
                        <span class="fw-bold text-dark small">{{ $shipment->handling_instructions ?? 'ESD Safe (Anti-Statis), Shock Sensored, Fragile Electronic Components' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="metric-card h-100 p-3 bg-white border">
                <div class="d-flex align-items-center gap-3">
                    <div class="metric-icon" style="background-color: #eff6ff; color: #3b82f6; width: 44px; height: 44px;">
                        <i class="fa-solid fa-lock fa-lg"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">NOMOR SEGEL ELEKTRONIK</small>
                        <code class="fw-bold text-dark fs-6">{{ $shipment->security_seal_number ?? 'SEAL-ELEC-ACTIVE' }}</code>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Visualisasi Sensor IoT Kargo Elektronik (Suhu, Kelembaban & Guncangan) -->
    @include('partials.iot_telemetry', ['shipment' => $shipment])

    <!-- Peringatan Kendala (Exceptions) Jika Ada -->
    @php
        $openExceptions = $shipment->exceptions->where('status', 'OPEN');
    @endphp
    @if($openExceptions->count() > 0)
    <div class="alert alert-danger rounded-3 border-0 shadow-sm p-3 mb-4">
        <div class="d-flex align-items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation fa-xl text-danger mt-1"></i>
            <div>
                <h6 class="fw-bold text-danger mb-1">Pemberitahuan Kendala Perjalanan (Operational Exception)</h6>
                @foreach($openExceptions as $exc)
                    <div class="small text-dark mb-1">
                        <strong>[{{ $exc->exception_type }}]</strong> {{ $exc->notes }} 
                        <span class="text-muted">({{ date('d M Y H:i', strtotime($exc->detected_at)) }})</span>
                    </div>
                @endforeach
                <small class="text-muted d-block mt-1">Operator logistik sedang memitigasi kendala ini agar kargo segera kembali bergerak normal.</small>
            </div>
        </div>
    </div>
    @endif

    <!-- LINIMASA SIKLUS PENGIRIMAN: 5 TAHAPAN LENGKAP -->
    @php
        $statusOrder = [
            'CREATED' => 1,
            'BOOKED' => 2,
            'PICKED_UP' => 3,
            'IN_TRANSIT' => 4,
            'DELIVERED' => 5,
        ];
        $currentStage = $statusOrder[$shipment->status] ?? 1;

        $stages = [
            1 => ['key' => 'CREATED', 'label' => 'Resi Dibuat', 'desc' => 'Order Terdaftar', 'icon' => 'fa-file-lines'],
            2 => ['key' => 'BOOKED', 'label' => 'Booking Kontainer', 'desc' => 'Armada Dialokasi', 'icon' => 'fa-clipboard-check'],
            3 => ['key' => 'PICKED_UP', 'label' => 'Kargo Dimuat', 'desc' => 'Segel Terpasang', 'icon' => 'fa-box-archive'],
            4 => ['key' => 'IN_TRANSIT', 'label' => 'Dalam Perjalanan', 'desc' => 'Pelayaran / Darat', 'icon' => 'fa-truck-fast'],
            5 => ['key' => 'DELIVERED', 'label' => 'Sampai Tujuan', 'desc' => 'Serah Terima', 'icon' => 'fa-circle-check'],
        ];
    @endphp

    <div class="metric-card mb-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h6 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-route text-success me-2"></i>Linimasa Siklus Perjalanan Kargo
                </h6>
                <small class="text-secondary">Progres pelacakan dari penerbitan resi awal sampai pengiriman tiba di tujuan</small>
            </div>
            <span class="badge bg-success text-white px-3 py-2 fw-semibold">
                Tahap {{ $currentStage }} / 5 &bull; {{ str_replace('_', ' ', $shipment->status) }}
            </span>
        </div>

        <div class="d-none d-md-flex align-items-start position-relative">
            @foreach($stages as $num => $stg)
                @php
                    $isCompleted = $currentStage > $num;
                    $isActive = $currentStage === $num;
                    $isPending = $currentStage < $num;
                @endphp
                <div class="stepper-item">
                    @if($num < 5)
                        <div class="stepper-line {{ $currentStage > $num ? 'completed' : '' }}"></div>
                    @endif
                    <div class="stepper-circle {{ $isCompleted ? 'completed' : ($isActive ? 'active' : 'pending') }}">
                        @if($isCompleted)
                            <i class="fa-solid fa-check"></i>
                        @else
                            <i class="fa-solid {{ $stg['icon'] }}"></i>
                        @endif
                    </div>
                    <div class="fw-bold small {{ $isActive ? 'text-success' : ($isCompleted ? 'text-dark' : 'text-secondary') }}">
                        {{ $stg['label'] }}
                    </div>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">{{ $stg['desc'] }}</small>
                </div>
            @endforeach
        </div>

        <!-- Tampilan Stepper Ringkas di Mobile -->
        <div class="d-flex d-md-none flex-column gap-2">
            @foreach($stages as $num => $stg)
                @php
                    $isCompleted = $currentStage > $num;
                    $isActive = $currentStage === $num;
                @endphp
                <div class="d-flex align-items-center gap-3 p-2 rounded-2 {{ $isActive ? 'bg-success-subtle border border-success' : '' }}">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.85rem; {{ $isCompleted ? 'background:#16a34a; color:#fff;' : ($isActive ? 'background:#16a34a; color:#fff;' : 'background:#e2e8f0; color:#64748b;') }}">
                        @if($isCompleted)
                            <i class="fa-solid fa-check"></i>
                        @else
                            {{ $num }}
                        @endif
                    </div>
                    <div>
                        <div class="fw-bold small {{ $isActive ? 'text-success' : ($isCompleted ? 'text-dark' : 'text-muted') }}">{{ $stg['label'] }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ $stg['desc'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- PETA INTERAKTIF & RIWAYAT LINIMASA CHECKPOINT -->
    <div class="row g-4">
        <!-- Kolom Peta Leaflet.js -->
        <div class="col-12 col-xl-7">
            <div class="metric-card h-100 p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-map-location-dot text-success me-2"></i>Peta Lintasan Rute Kargo
                        </h6>
                        <small class="text-secondary">Rute: <strong>{{ $shipment->origin->city ?? 'Origin' }}</strong> &rarr; <strong>{{ $shipment->destination->city ?? 'Destination' }}</strong></small>
                    </div>
                    <span class="badge bg-light text-secondary border px-2 py-1 small">
                        <i class="fa-solid fa-circle text-success me-1 small"></i> GPS Live Feed
                    </span>
                </div>

                <!-- Wadah Peta Leaflet -->
                <div id="customerTrackingMap"></div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top small text-muted">
                    <span><i class="fa-solid fa-circle text-success me-1"></i> Asal (Origin)</span>
                    <span><i class="fa-solid fa-circle text-info me-1"></i> Checkpoints</span>
                    <span><i class="fa-solid fa-circle text-danger me-1"></i> Tujuan (Destination)</span>
                </div>
            </div>
        </div>

        <!-- Kolom Linimasa Checkpoint Riwayat (Timeline) -->
        <div class="col-12 col-xl-5">
            <div class="metric-card h-100 p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-list-check text-success me-2"></i>Linimasa Riwayat Checkpoint
                    </h6>
                    <span class="badge bg-light text-secondary border small">{{ $shipment->trackingEvents->count() }} Checkpoint</span>
                </div>
                <small class="text-secondary d-block mb-3">Klik salah satu catatan titik perjalanan di bawah untuk mengarahkan peta ke lokasi:</small>

                <div class="timeline-container flex-grow-1 pe-1">
                    <div class="d-flex flex-column gap-2">
                        @forelse($shipment->trackingEvents as $idx => $event)
                        <div class="p-3 rounded-3 border bg-white timeline-item-card {{ $loop->last ? 'active' : '' }}"
                             onclick="focusMapOn({{ $event->latitude ?? 'null' }}, {{ $event->longitude ?? 'null' }}, '{{ addslashes($event->location_name) }}', '{{ addslashes($event->description) }}')">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small">
                                    <i class="fa-solid fa-map-pin text-success me-1"></i>{{ $event->location_name }}
                                </span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">{{ $event->event_type }}</span>
                            </div>
                            <small class="text-muted d-block mb-2" style="font-size: 0.75rem;">
                                <i class="fa-regular fa-clock me-1"></i>{{ date('d M Y, H:i', strtotime($event->event_timestamp)) }} WIB
                            </small>
                            <p class="small text-secondary mb-2 p-2 rounded-2" style="background-color: #f8fafc; font-size: 0.8rem;">{{ $event->description }}</p>
                            <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                                <span>Petugas: <strong>{{ $event->creator->name ?? 'Logistics Operator' }}</strong></span>
                                <span class="text-success fw-semibold"><i class="fa-solid fa-crosshairs me-1"></i>Fokus di Peta &rarr;</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 text-muted small">
                            <i class="fa-solid fa-hourglass-start fa-2x mb-2 text-secondary opacity-50 d-block"></i>
                            Belum ada catatan checkpoint perjalanan yang ditambahkan oleh operator.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
</div>
@endsection

@push('scripts')
@if($shipment)
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi Peta Leaflet dengan Mode Satelit Realistis (Google Hybrid)
    const map = L.map('customerTrackingMap', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([10, 106], 4);

    // Layer 1: Google Hybrid (Satelit Nyata + Nama Jalan & Kota Nyata)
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

    // Layer 3: Esri World Street Map (Rinci Maritim & Pelabuhan)
    const esriStreets = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Sources: GEBCO, NOAA, CHS',
        maxZoom: 18
    });

    // Layer 4: OpenStreetMap Standard
    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap</a> contributors',
        subdomains: ['a', 'b', 'c'],
        maxZoom: 19
    });

    // Pasang Google Hybrid sebagai default
    googleHybrid.addTo(map);

    L.control.layers({
        '🛰️ Satelit Nyata (Google Hybrid)': googleHybrid,
        '🗺️ Google Maps Roadmap': googleRoadmap,
        '🚢 Esri World Street': esriStreets,
        '📍 OpenStreetMap Standar': osmStandard
    }, null, { position: 'topright' }).addTo(map);

    // Paksa kalkulasi ukuran kontainer Leaflet secara berkala agar tidak ada area putih
    const triggerMapResize = () => {
        if (map) map.invalidateSize();
    };
    setTimeout(triggerMapResize, 100);
    setTimeout(triggerMapResize, 350);
    setTimeout(triggerMapResize, 750);
    window.addEventListener('resize', triggerMapResize);

    const latlngs = [];
    const markers = [];

    // 2. Marker Asal (Origin - Green)
    @if($shipment->origin && $shipment->origin->latitude && $shipment->origin->longitude)
        const originMarker = L.circleMarker([{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}], {
            radius: 9,
            fillColor: '#10b981',
            color: '#ffffff',
            weight: 3,
            opacity: 1,
            fillOpacity: 1
        }).addTo(map).bindPopup(`
            <div style="font-size: 0.85rem;">
                <span class="badge bg-success mb-1">TITIK ASAL (ORIGIN)</span>
                <h6 class="fw-bold mb-0">{{ addslashes($shipment->origin->name) }}</h6>
                <small class="text-muted">{{ addslashes($shipment->origin->city) }}, {{ addslashes($shipment->origin->country) }}</small>
            </div>
        `);
        latlngs.push([{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}]);
        markers.push(originMarker);
    @endif

    // 3. Checkpoint Event Waypoints (Sky Blue)
    @foreach($shipment->trackingEvents as $ev)
        @if($ev->latitude && $ev->longitude)
        {
            const evMarker = L.circleMarker([{{ $ev->latitude }}, {{ $ev->longitude }}], {
                radius: 7,
                fillColor: '#0ea5e9',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 1
            }).addTo(map).bindPopup(`
                <div style="font-size: 0.85rem;">
                    <span class="badge bg-info text-dark mb-1">{{ addslashes($ev->event_type) }}</span>
                    <h6 class="fw-bold mb-0">{{ addslashes($ev->location_name) }}</h6>
                    <small class="text-muted">{{ date('d M Y H:i', strtotime($ev->event_timestamp)) }}</small>
                    <p class="small text-secondary mt-1 mb-0">{{ addslashes($ev->description) }}</p>
                </div>
            `);
            latlngs.push([{{ $ev->latitude }}, {{ $ev->longitude }}]);
            markers.push(evMarker);
        }
        @endif
    @endforeach

    // 4. Destination Marker (Red)
    @if($shipment->destination && $shipment->destination->latitude && $shipment->destination->longitude)
        const destMarker = L.circleMarker([{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}], {
            radius: 9,
            fillColor: '#ef4444',
            color: '#ffffff',
            weight: 3,
            opacity: 1,
            fillOpacity: 1
        }).addTo(map).bindPopup(`
            <div style="font-size: 0.85rem;">
                <span class="badge bg-danger mb-1">TITIK TUJUAN (DESTINATION)</span>
                <h6 class="fw-bold mb-0">{{ addslashes($shipment->destination->name) }}</h6>
                <small class="text-muted">{{ addslashes($shipment->destination->city) }}, {{ addslashes($shipment->destination->country) }}</small>
                <div class="small text-primary mt-1">ETA: {{ $shipment->expected_arrival ? date('d M Y H:i', strtotime($shipment->expected_arrival)) : '-' }}</div>
            </div>
        `);
        latlngs.push([{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}]);
        markers.push(destMarker);
    @endif

    // 5. Garis Rute (Polyline)
    if (latlngs.length > 1) {
        const polyline = L.polyline(latlngs, {
            color: '#16a34a',
            weight: 4,
            opacity: 0.85,
            dashArray: '8, 8'
        }).addTo(map);

        try {
            map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        } catch(e) {
            map.setView(latlngs[0], 7);
        }
    } else if (latlngs.length === 1) {
        map.setView(latlngs[0], 8);
    }

    // 6. Marker Armada Transportasi Aktif (Kapal / Truk / Pesawat)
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

        if (str_contains($combinedText, 'air') || str_contains($combinedText, 'sfo') || str_contains($combinedText, 'wafer') || str_contains($combinedText, 'flight') || str_contains($combinedText, 'gateway (sfo)')) {
            $vehicleType = 'plane';
            $vehicleIcon = 'fa-plane-departure';
            $vehicleTitle = 'Pesawat Kargo Udara (Air Freight)';
            $vehicleSpeed = '820 km/jam';
        } elseif (str_contains($combinedText, 'port') || str_contains($combinedText, 'pelabuhan') || str_contains($combinedText, 'selat') || str_contains($combinedText, 'harbor') || str_contains($combinedText, 'marine') || str_contains($combinedText, 'sea') || str_contains($combinedText, 'rotterdam') || str_contains($combinedText, 'psa')) {
            $vehicleType = 'ship';
            $vehicleIcon = 'fa-ship';
            $vehicleTitle = 'Kapal Kontainer Kargo (Container Vessel)';
            $vehicleSpeed = '22 knots (~40 km/jam)';
        } else {
            $vehicleType = 'truck';
            $vehicleIcon = 'fa-truck-moving';
            $vehicleTitle = 'Truk Kontainer Kargo (Road Haulier)';
            $vehicleSpeed = '65 km/jam';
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

        const activeVehicleMarker = L.marker([{{ $activeLat }}, {{ $activeLng }}], {
            icon: vehicleIcon,
            zIndexOffset: 1500
        }).addTo(map);

        activeVehicleMarker.bindPopup(`
            <div style="font-size: 0.85rem; min-width: 200px;">
                <span class="badge bg-success mb-1">ARMADA BEROPERASI</span>
                <h6 class="fw-bold mb-1 text-dark">
                    <i class="fa-solid {{ $vehicleIcon }} text-success me-1"></i> {{ $vehicleTitle }}
                </h6>
                <div class="small text-secondary mb-1">Posisi: <strong>{{ addslashes($activeLocationName ?? 'En Route') }}</strong></div>
                <div class="small text-secondary">Carrier: <strong>{{ addslashes($shipment->carrier->name ?? '-') }}</strong></div>
                <div class="small text-muted mt-1 border-top pt-1 d-flex justify-content-between">
                    <span>Kecepatan Est:</span>
                    <strong class="text-success">{{ $vehicleSpeed }}</strong>
                </div>
            </div>
        `).openPopup();
    @endif

    // 7. Fungsi Interaktif Klik Checkpoint untuk Fokuskan Peta
    window.focusMapOn = function(lat, lng, title, desc) {
        if (lat && lng && map) {
            map.flyTo([lat, lng], 8, { duration: 1.2 });
            L.popup()
                .setLatLng([lat, lng])
                .setContent(`
                    <div style="font-size: 0.85rem;">
                        <span class="badge bg-success mb-1">CHECKPOINT TERPILIH</span>
                        <h6 class="fw-bold mb-1 text-dark">${title}</h6>
                        <p class="small text-secondary mb-0">${desc}</p>
                    </div>
                `)
                .openOn(map);
        }
    };
});
</script>
@endif
@endpush
