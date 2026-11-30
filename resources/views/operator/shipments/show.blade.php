@extends('layouts.app')

@section('title', 'Kelola Operasional ' . $shipment->shipment_number)
@section('page_title', 'Operator Shipment Workstation')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Informasi -->
    <div class="metric-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <a href="{{ route('operator.shipments.index') }}" class="btn btn-sm btn-light border rounded-pill px-3 mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
                <h4 class="fw-bold text-dark mb-1">
                    Shipment #{{ $shipment->shipment_number }}
                </h4>
                <div class="text-secondary small">
                    Customer: <span class="fw-semibold text-dark">{{ $shipment->customer->name ?? '-' }}</span> | 
                    Carrier: <span class="fw-semibold text-dark">{{ $shipment->carrier->name ?? '-' }}</span> |
                    Muatan: <span class="fw-semibold text-dark">{{ $shipment->cargo_type }} ({{ $shipment->weight }} kg)</span>
                </div>
            </div>
            <div>
                <span class="badge-status {{ strtolower(str_replace('_', '-', $shipment->status)) }}" style="font-size: 1rem; padding: 10px 18px;">
                    STATUS SAAT INI: {{ $shipment->status }}
                </span>
            </div>
        </div>
    </div>

    <!-- Visualisasi Sensor IoT Kargo Elektronik (Suhu, Kelembaban & Guncangan) -->
    @include('partials.iot_telemetry', ['shipment' => $shipment])

    <!-- 1. KONTROL SIKLUS STATUS (LIFECYCLE STATUS TRANSITION) -->
    <div class="metric-card mb-4" style="border-left: 5px solid #16a34a;">
        <h5 class="fw-bold text-dark mb-2">
            <i class="fa-solid fa-arrows-spin text-success me-2"></i>Perbarui Siklus Status Pengiriman
        </h5>
        <p class="text-secondary small mb-3">
            Sesuai aturan bisnis logistik: Status harus berjalan secara berurutan: 
            <code>CREATED &rarr; BOOKED &rarr; PICKED_UP &rarr; IN_TRANSIT &rarr; DELIVERED</code>.
        </p>

        @if(count($validNextStatuses) > 0)
            <div class="p-3 bg-light rounded-3">
                <form action="{{ route('operator.shipments.update_status', $shipment->id) }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Pilih Status Berikutnya</label>
                            <select name="status" id="statusSelect" class="form-select rounded-3 fw-bold text-success" required>
                                @foreach($validNextStatuses as $nextStatus)
                                    <option value="{{ $nextStatus }}">&rarr; Ubah Status ke: {{ $nextStatus }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold text-secondary">
                                <i class="fa-solid fa-map-location-dot text-primary me-1"></i>Pilih Lokasi Pembaruan
                            </label>
                            <input list="locationOptions" name="location_name" id="locationInput" class="form-control rounded-3" placeholder="Pilih dari daftar atau ketik lokasi..." required autocomplete="off">
                            <datalist id="locationOptions">
                                <optgroup label="Rute Kargo Ini">
                                    <option value="{{ $shipment->origin->name }} (Asal: {{ $shipment->origin->city }})">
                                    <option value="{{ $shipment->destination->name }} (Tujuan Akhir: {{ $shipment->destination->city }})">
                                    <option value="Gudang Penerima Customer - {{ $shipment->destination->city }}">
                                </optgroup>
                                <optgroup label="Simpul Logistik Tersedia">
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->name }} ({{ $loc->city }})">
                                    @endforeach
                                </optgroup>
                            </datalist>
                            <small class="text-muted" style="font-size: 0.72rem;">*Bisa pilih langsung rekomendasi di atas atau ketik manual</small>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary rounded-3 w-100 fw-semibold" onclick="return confirm('Apakah Anda yakin ingin memajukan status shipment ini?')">
                                <i class="fa-solid fa-check me-1"></i> Perbarui Status Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="alert alert-success d-flex align-items-center mb-0 rounded-3">
                <i class="fa-solid fa-circle-check fa-2x me-3"></i>
                <div>
                    <strong>Status Akhir Tercapai: DELIVERED</strong>
                    <div class="small">Kargo ini telah berhasil sampai di tujuan akhir. Berdasarkan aturan sistem, status terminal DELIVERED tidak dapat diubah kembali.</div>
                </div>
            </div>
        @endif
    </div>

    <!-- DUA KOLOM AKSI: CHECKPOINT TRACKING & LAPOR KENDALA -->
    <div class="row g-4 mb-4">
        <!-- Form 2: Tambah Titik Catatan Perjalanan (Tracking Event) -->
        <div class="col-12 col-lg-6">
            <div class="metric-card h-100">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="fa-solid fa-location-crosshairs text-success me-2"></i>Tambah Titik Checkpoint Perjalanan
                </h5>
                <p class="text-secondary small mb-3">Catat posisi GPS dan waktu lintasan kargo secara historis.</p>

                <form action="{{ route('operator.shipments.store_tracking', $shipment->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Tipe Event / Checkpoint</label>
                        <select name="event_type" class="form-select rounded-3" required>
                            <option value="CHECKPOINT">CHECKPOINT (Lintas Lokasi)</option>
                            <option value="CUSTOMS_CLEARANCE">CUSTOMS CLEARANCE (Pemeriksaan Bea Cukai)</option>
                            <option value="DEPARTURE">DEPARTURE (Kapal/Truk Berangkat)</option>
                            <option value="ARRIVAL">ARRIVAL (Tiba di Gudang Transit)</option>
                            <option value="OUT_FOR_DELIVERY">OUT FOR DELIVERY (Kurir Mengantar ke Alamat)</option>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">
                                <i class="fa-solid fa-map-pin text-success me-1"></i>Nama Lokasi / Checkpoint
                            </label>
                            <input list="checkpointLocationOptions" name="location_name" class="form-control rounded-3" placeholder="Pilih atau ketik lokasi checkpoint..." required autocomplete="off">
                            <datalist id="checkpointLocationOptions">
                                <option value="{{ $shipment->origin->name }} (Asal)">
                                <option value="{{ $shipment->destination->name }} (Tujuan Akhir)">
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->name }} ({{ $loc->city }})">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Waktu Kejadian</label>
                            <input type="datetime-local" name="event_timestamp" class="form-control rounded-3" value="{{ date('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Latitude (Opsional)</label>
                            <input type="number" step="any" name="latitude" class="form-control rounded-3" placeholder="-6.1234">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Longitude (Opsional)</label>
                            <input type="number" step="any" name="longitude" class="form-control rounded-3" placeholder="106.8765">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Keterangan / Catatan Perjalanan</label>
                        <textarea name="description" class="form-control rounded-3" rows="2" placeholder="Kargo telah diperiksa segel fisiknya dan melanjutkan perjalanan..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold w-100">
                        <i class="fa-solid fa-plus me-1"></i> Simpan Titik Checkpoint
                    </button>
                </form>
            </div>
        </div>

        <!-- Form 3: Catat Kendala / Exceptions -->
        <div class="col-12 col-lg-6">
            <div class="metric-card h-100" style="border-top: 4px solid #ef4444;">
                <h5 class="fw-bold text-dark mb-2">
                    <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Catat Kendala Pengiriman (Exception)
                </h5>
                <p class="text-secondary small mb-3">Catat keterlambatan, cuaca buruk, atau hambatan kepabeanan yang dihadapi paket.</p>

                <form action="{{ route('operator.shipments.store_exception', $shipment->id) }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Jenis Kendala</label>
                            <select name="exception_type" class="form-select rounded-3" required>
                                <option value="WEATHER_DELAY">WEATHER DELAY (Cuaca Buruk)</option>
                                <option value="CUSTOMS_HOLD">CUSTOMS HOLD (Tertahan Bea Cukai)</option>
                                <option value="PORT_CONGESTION">PORT CONGESTION (Kepadatan Dermaga)</option>
                                <option value="DAMAGED">DAMAGED (Kemasan Rusak)</option>
                                <option value="MISROUTED">MISROUTED (Salah Jalur Rute)</option>
                                <option value="DOCUMENTATION_ISSUE">DOCUMENTATION ISSUE (Masalah Dokumen)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Tingkat Keparahan (Severity)</label>
                            <select name="severity" class="form-select rounded-3" required>
                                <option value="LOW">LOW (Tunda 0 - 6 jam)</option>
                                <option value="MEDIUM">MEDIUM (Tunda 6 - 24 jam)</option>
                                <option value="HIGH">HIGH (Tunda > 24 jam / Kritis)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Deskripsi & Alasan Kendala</label>
                        <textarea name="notes" class="form-control rounded-3" rows="3" placeholder="Jelaskan secara detail penyebab kendala dan estimasi waktu penanganan..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-semibold w-100">
                        <i class="fa-solid fa-bullhorn me-1"></i> Publikasikan Laporan Kendala
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- RIWAYAT KENDALA & CHECKPOINTS -->
    <div class="row g-4">
        <!-- Riwayat Kendala Aktif -->
        <div class="col-12 col-lg-5">
            <div class="metric-card h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-list-check text-danger me-2"></i>Daftar Kendala Tercatat</h6>
                @forelse($shipment->exceptions as $ex)
                <div class="p-3 mb-3 rounded-3 border {{ $ex->status == 'RESOLVED' ? 'border-success-subtle bg-success-subtle bg-opacity-25' : 'border-danger-subtle bg-danger-subtle bg-opacity-25' }}">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-danger">{{ $ex->exception_type }}</span>
                        <span class="badge bg-{{ $ex->status == 'RESOLVED' ? 'success' : 'warning text-dark' }}">{{ $ex->status }}</span>
                    </div>
                    <p class="small text-dark mt-2 mb-2">{{ $ex->notes }}</p>
                    <small class="text-muted d-block mb-2">Terdeteksi: {{ date('d M Y, H:i', strtotime($ex->detected_at)) }}</small>

                    @if($ex->status !== 'RESOLVED')
                    <form action="{{ route('operator.exceptions.update_status', $ex->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="status" value="RESOLVED">
                        <input type="text" name="resolution_notes" class="form-control form-control-sm rounded-pill" placeholder="Catatan solusi penanganan..." required>
                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Tandai Selesai</button>
                    </form>
                    @endif
                </div>
                @empty
                <div class="text-muted small text-center py-4">Belum ada kendala tercatat pada kargo ini.</div>
                @endforelse
            </div>
        </div>

        <!-- Riwayat Checkpoints -->
        <div class="col-12 col-lg-7">
            <div class="metric-card h-100">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Riwayat Checkpoint Perjalanan Kargo</h6>
                <div class="timeline position-relative ps-3" style="border-left: 2px solid #e2e8f0; margin-left: 8px;">
                    @forelse($shipment->trackingEvents as $ev)
                    <div class="mb-4 position-relative">
                        <div style="position: absolute; left: -22px; top: 0; width: 12px; height: 12px; border-radius: 50%; background-color: #16a34a; border: 2px solid white;"></div>
                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                            {{ $ev->event_type }} &mdash; {{ $ev->location_name }}
                        </div>
                        <small class="text-secondary d-block mb-1">{{ date('d M Y, H:i:s', strtotime($ev->event_timestamp)) }}</small>
                        <p class="small text-muted mb-1">{{ $ev->description }}</p>
                        @if($ev->latitude && $ev->longitude)
                            <small class="text-primary font-monospace">Koordinat: {{ $ev->latitude }}, {{ $ev->longitude }}</small>
                        @endif
                    </div>
                    @empty
                    <div class="text-muted small py-3">Belum ada riwayat tracking.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const locationInput = document.getElementById('locationInput');
    
    if (statusSelect && locationInput) {
        function autoFillLocation() {
            const val = statusSelect.value;
            if (val === 'DELIVERED') {
                locationInput.value = "{{ $shipment->destination->name }} ({{ $shipment->destination->city }})";
            } else if (val === 'PICKED_UP' || val === 'BOOKED') {
                if (!locationInput.value) {
                    locationInput.value = "{{ $shipment->origin->name }} ({{ $shipment->origin->city }})";
                }
            }
        }
        
        statusSelect.addEventListener('change', autoFillLocation);
        // Jalankan saat pertama kali dimuat jika statusnya DELIVERED
        if (statusSelect.value === 'DELIVERED') {
            autoFillLocation();
        }
    }
});
</script>
@endsection
