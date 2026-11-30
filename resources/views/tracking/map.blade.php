@extends('layouts.app')

@section('title', 'Live Tracking Map - NusaLogix')
@section('page_title', 'Live Tracking Map')

@push('styles')
<style>
    #liveMapContainer {
        height: 560px;
        min-height: 500px;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(0, 0, 0, 0.12);
        background-color: #0f172a;
        position: relative;
        z-index: 1;
        overflow: hidden;
        transition: height 0.3s ease;
    }
    #liveMapContainer.map-fullscreen-mode {
        height: calc(100vh - 120px) !important;
        min-height: 600px;
    }
    .shipment-bottom-card {
        cursor: pointer;
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
    }
    .shipment-bottom-card:hover {
        background-color: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }
    .shipment-bottom-card.active {
        background-color: #f0fdf4;
        border-color: #16a34a !important;
        border-width: 2px !important;
        box-shadow: 0 6px 18px rgba(22, 163, 74, 0.15) !important;
    }
    .map-style-pill {
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.78rem;
    }
    .map-style-pill:hover {
        transform: translateY(-1px);
    }
    .map-style-pill.active {
        background-color: #16a34a !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(22, 163, 74, 0.4);
    }
    .custom-vehicle-icon {
        background: transparent;
        border: none;
    }
    .vehicle-marker-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.25rem;
        box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.35), 0 4px 15px rgba(0, 0, 0, 0.4);
        border: 2px solid #ffffff;
        animation: pulseMarker 2s infinite cubic-bezier(0.66, 0, 0, 1);
    }
    .vehicle-marker-ship {
        background: linear-gradient(135deg, #0284c7, #0369a1);
    }
    .vehicle-marker-plane {
        background: linear-gradient(135deg, #8b5cf6, #6d28d9);
    }
    .vehicle-marker-truck {
        background: linear-gradient(135deg, #16a34a, #15803d);
    }
    @keyframes pulseMarker {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7), 0 4px 12px rgba(0, 0, 0, 0.3); }
        70% { box-shadow: 0 0 0 14px rgba(34, 197, 94, 0), 0 4px 12px rgba(0, 0, 0, 0.3); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0), 0 4px 12px rgba(0, 0, 0, 0.3); }
    }
    .cargo-desc-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <!-- SEKSI 1 (ATAS): PETA PELACAKAN LEBAR PENUH (100% FULL-WIDTH) -->
    <div class="metric-card p-3 mb-4 shadow-sm" style="border-radius: 16px;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">
                    @if($selectedShipment)
                        <i class="fa-solid fa-location-arrow text-success me-2"></i>Pelacakan Real-time: {{ $selectedShipment->shipment_number }}
                    @else
                        Peta Pelacakan Pengiriman
                    @endif
                </h5>
                @if($selectedShipment)
                    <small class="text-secondary">
                        Rute Perjalanan: <strong>{{ $selectedShipment->origin->name ?? '' }} ({{ $selectedShipment->origin->city ?? '' }})</strong> ke <strong>{{ $selectedShipment->destination->name ?? '' }} ({{ $selectedShipment->destination->city ?? '' }})</strong>
                    </small>
                @endif
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 small fw-semibold">
                    <i class="fa-solid fa-satellite text-success me-1"></i> Satelit GPS Live Feed
                </span>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary shadow-xs" id="btnToggleExpandMap" onclick="toggleMapFullscreenMode()" title="Maksimalkan tinggi peta untuk pandangan ekstra luas">
                    <i class="fa-solid fa-expand me-1 text-success" id="iconExpandMap"></i> <span id="lblExpandMap">Layar Ekstra Lebar</span>
                </button>
                <a href="{{ route('global.hub') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                    <i class="fa-solid fa-cloud-bolt me-1"></i> Cuaca & Kurs Valas
                </a>
            </div>
        </div>

        <!-- Wadah Peta Leaflet dengan Floating Satellite Switcher -->
        <div class="position-relative">
            <div id="liveMapContainer"></div>

            <!-- Floating Pill Switcher di Bagian Bawah Peta -->
            <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 z-3 d-flex align-items-center gap-1 p-1 bg-white bg-opacity-95 shadow rounded-pill border" style="backdrop-filter: blur(8px); max-width: 95%;">
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-bold map-style-pill active" id="btnStyleHybrid" onclick="switchMapStyle('hybrid')" title="Satelit Nyata beresolusi tinggi dengan label jalan dan kota">
                    <i class="fa-solid fa-satellite me-1"></i> Satelit Nyata (Google)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold map-style-pill bg-light text-dark border-0" id="btnStyleRoadmap" onclick="switchMapStyle('roadmap')" title="Tampilan Peta Jalan Google Maps resmi">
                    <i class="fa-solid fa-map-location-dot me-1 text-primary"></i> Google Maps
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold map-style-pill bg-light text-dark border-0 d-none d-md-inline-block" id="btnStyleEsri" onclick="switchMapStyle('esri')" title="Foto Satelit Orbit Bumi dari Esri ArcGIS">
                    <i class="fa-solid fa-earth-americas me-1 text-info"></i> Esri Orbit
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold map-style-pill bg-light text-dark border-0 d-none d-md-inline-block" id="btnStyleOSM" onclick="switchMapStyle('osm')" title="Peta Kartografi OpenStreetMap">
                    <i class="fa-solid fa-layer-group me-1 text-secondary"></i> Standar
                </button>
            </div>
        </div>
    </div>

    <!-- SEKSI 2: VISUALISASI SENSOR IOT LINGKUNGAN & GUNCANGAN (LIVE TELEMETRY) -->
    @if($selectedShipment)
        @include('partials.iot_telemetry', ['shipment' => $selectedShipment])
    @endif

    <!-- SEKSI 3 (BAWAH): DAFTAR KARGO UNTUK DILACAK & WIDGET CUACA (LEBAR PENUH, RAPI, PROPORSIONAL) -->
    <div class="metric-card p-4 shadow-sm" style="border-radius: 16px;">
        <!-- Header: Judul & Keterangan Panduan -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h6 class="fw-bold text-dark mb-0 fs-6">
                    <i class="fa-solid fa-boxes-stacked text-success me-1"></i> Pilih Kargo untuk Dilacak
                </h6>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 small fw-semibold">
                    {{ $allShipments->count() }} Kargo Tersedia
                </span>
            </div>
            <span class="text-secondary small d-none d-md-inline">
                <i class="fa-solid fa-hand-pointer text-success me-1"></i> Klik kartu kargo untuk memusatkan rute & radar armada pada peta
            </span>
        </div>

        <!-- Strip Horizontal Radar Cuaca Operasional Kargo Terpilih (Sleek, Ramping, Penuh) -->
        @if($selectedShipment && $currentWeather)
        <div class="p-3 mb-4 rounded-3 text-white" style="background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #059669 100%); border: 1px solid #10b981; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.15);">
            <div class="row align-items-center g-3">
                <!-- Radar Badge & Suhu Realtime -->
                <div class="col-12 col-md-auto d-flex align-items-center gap-3 pe-md-4 border-md-end border-white border-opacity-25">
                    <span class="badge fw-bold py-1.5 px-2.5 text-nowrap" style="background: rgba(255, 255, 255, 0.2); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.35); font-size: 0.72rem; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-satellite-dish me-1" style="color: #6ee7b7;"></i> LIVE WEATHER RADAR
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 fw-bold text-white mb-0" style="letter-spacing: -0.5px; line-height: 1;">{{ $currentWeather['temperature'] }}&deg;C</span>
                        <div class="d-flex align-items-center gap-1 small text-white opacity-90 text-nowrap">
                            <i class="fa-solid {{ $currentWeather['icon'] }}" style="color: #fef08a !important;"></i>
                            <span>{{ $currentWeather['condition'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info Lokasi, Angin & Kondisi Navigasi -->
                <div class="col-12 col-md d-flex flex-wrap align-items-center gap-4 text-white">
                    <div>
                        <span class="small opacity-75 d-block" style="font-size: 0.73rem;">Lokasi Armada:</span>
                        <strong class="small text-white text-nowrap"><i class="fa-solid fa-location-dot me-1 text-warning"></i>{{ $currentWeather['city'] }}</strong>
                    </div>
                    <div>
                        <span class="small opacity-75 d-block" style="font-size: 0.73rem;">Kecepatan Angin:</span>
                        <strong class="small text-white text-nowrap"><i class="fa-solid fa-wind me-1" style="color: #6ee7b7;"></i>{{ $currentWeather['windspeed'] }} km/h</strong>
                    </div>
                    <div>
                        <span class="small opacity-75 d-block" style="font-size: 0.73rem;">Status Navigasi:</span>
                        @if($currentWeather['is_extreme'])
                            <span class="badge bg-danger text-white text-nowrap py-1 px-2 fw-semibold">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i> Cuaca Ekstrem
                            </span>
                        @else
                            <span class="badge py-1 px-2 text-nowrap fw-semibold" style="background: rgba(255, 255, 255, 0.2); color: #ecfdf5;">
                                <i class="fa-solid fa-circle-check me-1" style="color: #6ee7b7;"></i> Visibilitas Normal
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Timestamp Radar -->
                <div class="col-12 col-md-auto text-md-end">
                    <small class="text-white opacity-80 text-nowrap" style="font-size: 0.75rem;">
                        <i class="fa-regular fa-clock me-1"></i> Update: {{ $currentWeather['updated_at'] }}
                    </small>
                </div>
            </div>
        </div>
        @endif

        <!-- Grid Kartu Kargo Lebar Penuh (Equal-Height, Rapi, Tanpa Teks Terpotong) -->
        <div class="row g-3">
            @forelse($allShipments as $shp)
            @php
                $isSelected = $selectedShipment && $selectedShipment->id === $shp->id;
                $statusClass = match($shp->status) {
                    'IN_TRANSIT' => 'in-transit',
                    'DELIVERED' => 'delivered',
                    'PICKED_UP' => 'picked-up',
                    'BOOKED' => 'booked',
                    default => 'created',
                };
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('tracking.map', ['shipment_id' => $shp->id]) }}" class="text-decoration-none">
                    <div class="p-3 rounded-3 shipment-bottom-card h-100 d-flex flex-column justify-content-between {{ $isSelected ? 'active' : '' }}">
                        <div>
                            <!-- Header Kartu: No Resi, Label Aktif, Status Badge -->
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="fw-bold text-nowrap font-monospace text-success" style="font-size: 0.95rem; letter-spacing: -0.2px;">
                                        {{ $shp->shipment_number }}
                                    </span>
                                    @if($isSelected)
                                        <span class="badge bg-success text-white text-nowrap py-1 px-2" style="font-size: 0.65rem; border-radius: 6px;">
                                            <i class="fa-solid fa-crosshairs me-1"></i>AKTIF
                                        </span>
                                    @endif
                                </div>
                                <span class="badge-status {{ $statusClass }} text-nowrap flex-shrink-0" style="font-size: 0.72rem; padding: 3px 8px;">
                                    {{ $shp->status }}
                                </span>
                            </div>

                            <!-- Rute Asal -> Tujuan -->
                            <div class="small text-dark fw-bold mb-1 text-truncate" title="{{ $shp->origin->city ?? 'Origin' }} ke {{ $shp->destination->city ?? 'Destination' }}">
                                <i class="fa-solid fa-circle-dot text-success me-1" style="font-size: 0.65rem;"></i>{{ $shp->origin->city ?? 'Origin' }}
                                <i class="fa-solid fa-arrow-right-long text-secondary mx-1.5" style="font-size: 0.75rem;"></i>
                                <i class="fa-solid fa-location-dot text-danger me-1" style="font-size: 0.65rem;"></i>{{ $shp->destination->city ?? 'Destination' }}
                            </div>

                            <!-- Deskripsi Komoditas (Klem 2 Baris Konsisten) -->
                            <div class="small text-secondary mb-2 cargo-desc-clamp" style="font-size: 0.8rem; line-height: 1.4; min-height: 2.25rem;" title="{{ $shp->cargo_type }}">
                                {{ $shp->cargo_type }}
                            </div>
                        </div>

                        <!-- Footer Kartu: Carrier & Tanggal Estimasi -->
                        <div class="d-flex justify-content-between align-items-center small text-muted pt-2 border-top mt-2" style="font-size: 0.78rem;">
                            <span class="text-truncate me-2"><i class="fa-solid fa-truck-moving text-success me-1"></i>{{ $shp->carrier->name ?? '-' }}</span>
                            <span class="fw-semibold text-dark text-nowrap"><i class="fa-regular fa-clock me-1 text-muted"></i>{{ $shp->expected_arrival ? date('d M Y', strtotime($shp->expected_arrival)) : '-' }}</span>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-4 text-muted small">
                Tidak ada kargo aktif untuk dilacak saat ini.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi Peta Leaflet dengan Mode Satelit Realistis (Google Hybrid)
    const map = L.map('liveMapContainer', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([10, 106], 4);

    // Layer 1: Google Hybrid (Satelit Nyata + Nama Jalan & Kota Nyata - 100% Realistic)
    const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps Satellite Imagery',
        maxZoom: 20
    });

    // Layer 2: Google Roadmap (Peta Jalan Standar Google Maps Nyata)
    const googleRoadmap = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps',
        maxZoom: 20
    });

    // Layer 3: Esri World Imagery (Foto Orbit Satelit Beresolusi Tinggi)
    const esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Sources: Esri, Maxar, Earthstar Geographics',
        maxZoom: 19
    });

    // Layer 4: Esri World Street Map (Rinci Maritim & Topografi)
    const esriStreets = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Sources: GEBCO, NOAA, CHS',
        maxZoom: 18
    });

    // Layer 5: OpenStreetMap Standard
    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        subdomains: ['a', 'b', 'c'],
        maxZoom: 19
    });

    // Pasang Google Hybrid (Satelit Realistis & Nyata) sebagai Default Layer!
    googleHybrid.addTo(map);

    let currentTileLayer = googleHybrid;

    // Fungsi Pengalih Style via Tombol Floating Pill
    window.switchMapStyle = function(type) {
        document.querySelectorAll('.map-style-pill').forEach(btn => {
            btn.classList.remove('active');
            btn.classList.add('bg-light', 'text-dark', 'border-0');
        });

        if (currentTileLayer) {
            map.removeLayer(currentTileLayer);
        }

        if (type === 'hybrid') {
            googleHybrid.addTo(map);
            currentTileLayer = googleHybrid;
            const b = document.getElementById('btnStyleHybrid');
            if (b) { b.classList.add('active'); b.classList.remove('bg-light', 'text-dark', 'border-0'); }
        } else if (type === 'roadmap') {
            googleRoadmap.addTo(map);
            currentTileLayer = googleRoadmap;
            const b = document.getElementById('btnStyleRoadmap');
            if (b) { b.classList.add('active'); b.classList.remove('bg-light', 'text-dark', 'border-0'); }
        } else if (type === 'esri') {
            esriImagery.addTo(map);
            currentTileLayer = esriImagery;
            const b = document.getElementById('btnStyleEsri');
            if (b) { b.classList.add('active'); b.classList.remove('bg-light', 'text-dark', 'border-0'); }
        } else if (type === 'osm') {
            osmStandard.addTo(map);
            currentTileLayer = osmStandard;
            const b = document.getElementById('btnStyleOSM');
            if (b) { b.classList.add('active'); b.classList.remove('bg-light', 'text-dark', 'border-0'); }
        }
    };

    // Pengalih Layer di Kanan Atas (Leaflet Control)
    L.control.layers({
        '🛰️ Satelit Nyata (Google Hybrid)': googleHybrid,
        '🗺️ Google Maps Roadmap': googleRoadmap,
        '🌐 Esri World Imagery (Orbit)': esriImagery,
        '🚢 Esri World Street (Maritim)': esriStreets,
        '📍 OpenStreetMap Standar': osmStandard
    }, null, { position: 'topright' }).addTo(map);

    // Fungsi Layar Ekstra Lebar / Tinggi
    let isMapFullscreen = false;
    window.toggleMapFullscreenMode = function() {
        isMapFullscreen = !isMapFullscreen;
        const container = document.getElementById('liveMapContainer');
        const lbl = document.getElementById('lblExpandMap');
        const icon = document.getElementById('iconExpandMap');
        const btn = document.getElementById('btnToggleExpandMap');

        if (isMapFullscreen) {
            container.classList.add('map-fullscreen-mode');
            if (lbl) lbl.textContent = 'Perkecil Tinggi Peta';
            if (icon) icon.className = 'fa-solid fa-compress me-1 text-success';
            if (btn) {
                btn.classList.add('btn-success', 'text-white');
                btn.classList.remove('btn-light', 'text-secondary');
            }
        } else {
            container.classList.remove('map-fullscreen-mode');
            if (lbl) lbl.textContent = 'Layar Ekstra Lebar';
            if (icon) icon.className = 'fa-solid fa-expand me-1 text-success';
            if (btn) {
                btn.classList.remove('btn-success', 'text-white');
                btn.classList.add('btn-light', 'text-secondary');
            }
        }

        setTimeout(() => { if (map) map.invalidateSize(); }, 50);
        setTimeout(() => { if (map) map.invalidateSize(); }, 300);
    };

    // Paksa kalkulasi ukuran kontainer Leaflet secara berkala agar tidak ada area putih
    const triggerMapResize = () => {
        if (map) map.invalidateSize();
    };
    setTimeout(triggerMapResize, 100);
    setTimeout(triggerMapResize, 350);
    setTimeout(triggerMapResize, 750);
    window.addEventListener('resize', triggerMapResize);

    @if($selectedShipment)
        const latlngs = [];
        const markers = [];

        // 1. Marker Asal (Origin - Green Glow)
        @if($selectedShipment->origin && $selectedShipment->origin->latitude && $selectedShipment->origin->longitude)
            const originLat = {{ $selectedShipment->origin->latitude }};
            const originLng = {{ $selectedShipment->origin->longitude }};
            latlngs.push([originLat, originLng]);

            const originMarker = L.circleMarker([originLat, originLng], {
                radius: 11,
                fillColor: '#10b981',
                color: '#ffffff',
                weight: 3,
                opacity: 1,
                fillOpacity: 1
            }).addTo(map);

            originMarker.bindPopup(`
                <div style="font-size: 0.85rem;">
                    <span class="badge bg-success mb-1">TITIK ASAL (ORIGIN)</span>
                    <h6 class="fw-bold mb-0">{{ addslashes($selectedShipment->origin->name) }}</h6>
                    <small class="text-muted">{{ addslashes($selectedShipment->origin->city) }}, {{ addslashes($selectedShipment->origin->country) }}</small>
                </div>
            `);
            markers.push(originMarker);
        @endif

        // 2. Marker Checkpoint Perjalanan (Daftar Titik Singgah)
        @foreach($selectedShipment->trackingEvents as $ev)
            @if($ev->latitude && $ev->longitude)
            {
                const evLat = {{ $ev->latitude }};
                const evLng = {{ $ev->longitude }};
                latlngs.push([evLat, evLng]);

                const checkMarker = L.circleMarker([evLat, evLng], {
                    radius: 7,
                    fillColor: '#0ea5e9',
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 1
                }).addTo(map);

                checkMarker.bindPopup(`
                    <div style="font-size: 0.85rem;">
                        <span class="badge bg-info text-dark mb-1">{{ addslashes($ev->event_type) }}</span>
                        <div class="fw-bold">{{ addslashes($ev->location_name) }}</div>
                        <small class="text-muted">{{ date('d M Y H:i', strtotime($ev->event_timestamp)) }}</small>
                        <p class="small text-secondary mt-1 mb-0">{{ addslashes($ev->description) }}</p>
                    </div>
                `);
                markers.push(checkMarker);
            }
            @endif
        @endforeach

        // 3. Marker Tujuan (Destination - Red Glow)
        @if($selectedShipment->destination && $selectedShipment->destination->latitude && $selectedShipment->destination->longitude)
            const destLat = {{ $selectedShipment->destination->latitude }};
            const destLng = {{ $selectedShipment->destination->longitude }};
            latlngs.push([destLat, destLng]);

            const destMarker = L.circleMarker([destLat, destLng], {
                radius: 11,
                fillColor: '#ef4444',
                color: '#ffffff',
                weight: 3,
                opacity: 1,
                fillOpacity: 1
            }).addTo(map);

            destMarker.bindPopup(`
                <div style="font-size: 0.85rem;">
                    <span class="badge bg-danger mb-1">TITIK TUJUAN (DESTINATION)</span>
                    <h6 class="fw-bold mb-0">{{ addslashes($selectedShipment->destination->name) }}</h6>
                    <small class="text-muted">{{ addslashes($selectedShipment->destination->city) }}, {{ addslashes($selectedShipment->destination->country) }}</small>
                    <div class="small text-primary mt-1">ETA: {{ $selectedShipment->expected_arrival ? date('d M Y H:i', strtotime($selectedShipment->expected_arrival)) : '-' }}</div>
                </div>
            `);
            markers.push(destMarker);
        @endif

        // 4. Hubungkan dengan Garis Lintasan Rute Kargo (Polyline Berkilau Terang di Atas Satelit)
        if (latlngs.length > 1) {
            // Garis Luar Kontras Hitam
            L.polyline(latlngs, {
                color: '#000000',
                weight: 7,
                opacity: 0.55
            }).addTo(map);

            // Garis Utama Hijau Emerald Neon
            const polyline = L.polyline(latlngs, {
                color: '#22c55e',
                weight: 4,
                dashArray: '8, 8',
                opacity: 1
            }).addTo(map);

            try {
                map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
            } catch(e) {
                console.warn('fitBounds fallback', e);
                map.setView(latlngs[0], 6);
            }
        } else if (latlngs.length === 1) {
            map.setView(latlngs[0], 8);
        }

        // 5. Marker Armada Transportasi yang Sedang Beroperasi (Live Active Vehicle)
        @php
            $latestEvent = $selectedShipment->trackingEvents->last();
            $activeLat = $latestEvent?->latitude ?? ($selectedShipment->status === 'DELIVERED' ? $selectedShipment->destination?->latitude : $selectedShipment->origin?->latitude);
            $activeLng = $latestEvent?->longitude ?? ($selectedShipment->status === 'DELIVERED' ? $selectedShipment->destination?->longitude : $selectedShipment->origin?->longitude);
            $activeLocationName = $latestEvent?->location_name ?? ($selectedShipment->status === 'DELIVERED' ? $selectedShipment->destination?->name : $selectedShipment->origin?->name);

            $combinedText = strtolower(
                ($selectedShipment->carrier->name ?? '') . ' ' .
                ($selectedShipment->cargo_type ?? '') . ' ' .
                ($selectedShipment->origin->name ?? '') . ' ' .
                ($selectedShipment->destination->name ?? '') . ' ' .
                ($activeLocationName ?? '')
            );

            if (str_contains($combinedText, 'air') || str_contains($combinedText, 'sfo') || str_contains($combinedText, 'wafer') || str_contains($combinedText, 'flight') || str_contains($combinedText, 'gateway (sfo)')) {
                $vehicleType = 'plane';
                $vehicleIcon = 'fa-plane-departure';
                $vehicleTitle = 'Pesawat Kargo Udara (Active Air Freight)';
                $vehicleSpeed = '820 km/jam';
            } elseif (str_contains($combinedText, 'port') || str_contains($combinedText, 'pelabuhan') || str_contains($combinedText, 'selat') || str_contains($combinedText, 'harbor') || str_contains($combinedText, 'marine') || str_contains($combinedText, 'sea') || str_contains($combinedText, 'rotterdam') || str_contains($combinedText, 'psa')) {
                $vehicleType = 'ship';
                $vehicleIcon = 'fa-ship';
                $vehicleTitle = 'Kapal Kontainer Kargo (Active Container Vessel)';
                $vehicleSpeed = '22 knots (~40 km/jam)';
            } else {
                $vehicleType = 'truck';
                $vehicleIcon = 'fa-truck-moving';
                $vehicleTitle = 'Truk Kontainer Kargo (Active Road Haulier)';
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
                <div style="font-size: 0.85rem; min-width: 220px;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge bg-success">ARMADA BEROPERASI</span>
                        <span class="badge bg-light text-dark border">{{ $selectedShipment->status }}</span>
                    </div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="fa-solid {{ $vehicleIcon }} text-success me-1"></i> {{ $vehicleTitle }}
                    </h6>
                    <div class="small text-secondary mb-1">Ekspedisi: <strong>{{ addslashes($selectedShipment->carrier->name ?? '-') }}</strong></div>
                    <div class="small text-secondary mb-1">Posisi: <strong>{{ addslashes($activeLocationName ?? 'En Route') }}</strong></div>
                    <div class="small text-muted border-top pt-1 mt-1 d-flex justify-content-between">
                        <span>Kecepatan Est:</span>
                        <strong class="text-success">{{ $vehicleSpeed }}</strong>
                    </div>
                </div>
            `);

            setTimeout(() => {
                activeVehicleMarker.openPopup();
            }, 400);
        @endif
    @endif

    // 6. Tampilkan juga Armada Pengiriman Aktif Lainnya di Seluruh Peta Dunia
    @foreach($allShipments as $otherShp)
        @if(!$selectedShipment || $otherShp->id !== $selectedShipment->id)
            @php
                $otherLatest = $otherShp->trackingEvents->last();
                $oLat = $otherLatest?->latitude ?? ($otherShp->status === 'DELIVERED' ? $otherShp->destination?->latitude : $otherShp->origin?->latitude);
                $oLng = $otherLatest?->longitude ?? ($otherShp->status === 'DELIVERED' ? $otherShp->destination?->longitude : $otherShp->origin?->longitude);
                $oLoc = $otherLatest?->location_name ?? ($otherShp->status === 'DELIVERED' ? $otherShp->destination?->name : $otherShp->origin?->name);

                $oComb = strtolower(($otherShp->carrier->name ?? '') . ' ' . ($otherShp->cargo_type ?? '') . ' ' . ($otherShp->origin->name ?? '') . ' ' . ($otherShp->destination->name ?? ''));
                if (str_contains($oComb, 'air') || str_contains($oComb, 'sfo') || str_contains($oComb, 'wafer') || str_contains($oComb, 'flight')) {
                    $oType = 'plane';
                    $oIcon = 'fa-plane-departure';
                    $oTitle = 'Pesawat Kargo Udara';
                } elseif (str_contains($oComb, 'port') || str_contains($oComb, 'pelabuhan') || str_contains($oComb, 'selat') || str_contains($oComb, 'harbor') || str_contains($oComb, 'marine') || str_contains($oComb, 'sea') || str_contains($oComb, 'rotterdam') || str_contains($oComb, 'psa')) {
                    $oType = 'ship';
                    $oIcon = 'fa-ship';
                    $oTitle = 'Kapal Kontainer Samudera';
                } else {
                    $oType = 'truck';
                    $oIcon = 'fa-truck-moving';
                    $oTitle = 'Truk Kontainer Intermodal';
                }
            @endphp

            @if($oLat && $oLng)
                const oDivHtml{{ $loop->index }} = `
                    <div class="vehicle-marker-icon vehicle-marker-{{ $oType }}" style="width: 36px; height: 36px; font-size: 0.95rem; opacity: 0.9;" title="{{ $oTitle }} - {{ $otherShp->shipment_number }}">
                        <i class="fa-solid {{ $oIcon }}"></i>
                    </div>
                `;
                const oIcon{{ $loop->index }} = L.divIcon({
                    className: 'custom-vehicle-icon',
                    html: oDivHtml{{ $loop->index }},
                    iconSize: [36, 36],
                    iconAnchor: [18, 18],
                    popupAnchor: [0, -20]
                });
                const oMarker{{ $loop->index }} = L.marker([{{ $oLat }}, {{ $oLng }}], { icon: oIcon{{ $loop->index }}, zIndexOffset: 1100 }).addTo(map);
                oMarker{{ $loop->index }}.bindPopup(`
                    <div style="font-size: 0.84rem; min-width: 200px;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-secondary">{{ $otherShp->status }}</span>
                            <span class="badge bg-light text-dark border">{{ $otherShp->carrier->name ?? 'Carrier' }}</span>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark"><i class="fa-solid {{ $oIcon }} text-primary me-1"></i>{{ $oTitle }}</h6>
                        <div class="small fw-semibold text-primary mb-1">{{ $otherShp->shipment_number }}</div>
                        <div class="small text-secondary mb-1">{{ $otherShp->cargo_type }}</div>
                        <div class="small text-muted">{{ $otherShp->origin->city }} &rarr; {{ $otherShp->destination->city }}</div>
                        <div class="mt-2 pt-1 border-top text-end">
                            <a href="{{ route('tracking.map', ['shipment_id' => $otherShp->id]) }}" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 0.72rem;">Fokuskan Peta &rarr;</a>
                        </div>
                    </div>
                `);
            @endif
        @endif
    @endforeach
});
</script>
@endpush
