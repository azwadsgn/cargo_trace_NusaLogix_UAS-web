@extends('layouts.app')

@section('title', 'Buat Resi Pengiriman Baru')
@section('page_title', 'Create Shipment')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            <div class="metric-card">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Penerimaan Kargo & Buat Resi Pengiriman</h5>
                        <p class="text-secondary small mb-0">Input data pengiriman baru saat barang kargo pertama kali masuk ke fasilitas logistik.</p>
                    </div>
                    <a href="{{ route('operator.shipments.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> Batal
                    </a>
                </div>

                <form action="{{ route('operator.shipments.store') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Nomor Resi / Shipment Number <span class="text-danger">*</span></label>
                            <input type="text" name="shipment_number" class="form-control rounded-3" value="{{ old('shipment_number', $suggestedNumber) }}" required>
                            <small class="text-muted">Nomor unik tracking resi kargo.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Pelanggan Pemilik Kargo (Customer) <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Customer --</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Mitra Ekspedisi / Carrier <span class="text-danger">*</span></label>
                            <select name="carrier_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Carrier --</option>
                                @foreach($carriers as $carrier)
                                    <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }} ({{ $carrier->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Jenis Barang Elektronik (Cargo Type) <span class="text-danger">*</span></label>
                            <input list="electronicsCargoOptions" type="text" name="cargo_type" class="form-control rounded-3" placeholder="Pilih atau ketik jenis barang elektronik..." value="{{ old('cargo_type') }}" required>
                            <datalist id="electronicsCargoOptions">
                                <option value="Semiconductor Wafers & 3nm Microchips">
                                <option value="AI Accelerator Chips & GPU Server Modules">
                                <option value="High-End Smartphones & Mobile Devices">
                                <option value="Enterprise 5G Telecom Base Stations & Routers">
                                <option value="Lithium-Ion Power Storage Modules (UN3480)">
                                <option value="Precision Medical Imaging & Diagnostic Sensors">
                                <option value="Automotive Electronic Control Units (ECU)">
                                <option value="Consumer Laptops & OLED Display Panels">
                            </datalist>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-2 border-top"><i class="fa-solid fa-shield-halved text-success me-2"></i>Spesifikasi Penanganan Khusus Kargo Elektronik</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Instruksi Penanganan (Handling Instructions)</label>
                            <input type="text" name="handling_instructions" class="form-control rounded-3" placeholder="Contoh: ESD Protected, Climate-Controlled (18°C-22°C), Fragile" value="{{ old('handling_instructions', 'Anti-Static (ESD Safe), Climate-Controlled, Fragile') }}">
                            <small class="text-muted">Proteksi elektrostatik, kontrol kelembaban & suhu, sensor benturan.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Nomor Segel Pengaman Kontainer (Security Seal)</label>
                            <input type="text" name="security_seal_number" class="form-control rounded-3" placeholder="Contoh: SEAL-TECH-89214" value="{{ old('security_seal_number', 'SEAL-TECH-' . rand(10000, 99999)) }}">
                            <small class="text-muted">Nomor unik segel anti-rusak untuk kargo berharga tinggi.</small>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-2 border-top"><i class="fa-solid fa-route text-success me-2"></i>Rute Asal dan Tujuan</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Lokasi Asal (Origin) <span class="text-danger">*</span></label>
                            <select name="origin_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Lokasi Asal --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} - {{ $loc->city }} ({{ $loc->country }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Lokasi Tujuan (Destination) <span class="text-danger">*</span></label>
                            <select name="destination_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Lokasi Tujuan --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} - {{ $loc->city }} ({{ $loc->country }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3 pt-2 border-top"><i class="fa-solid fa-scale-balanced text-primary me-2"></i>Spesifikasi & Waktu Estimasi</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">Berat Kargo (kg)</label>
                            <input type="number" step="0.01" name="weight" class="form-control rounded-3" placeholder="Contoh: 150.5" value="{{ old('weight') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">Volume Kargo (m&sup3;)</label>
                            <input type="number" step="0.01" name="volume" class="form-control rounded-3" placeholder="Contoh: 2.4" value="{{ old('volume') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">Waktu Keberangkatan</label>
                            <input type="datetime-local" name="expected_departure" class="form-control rounded-3" value="{{ old('expected_departure', date('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-secondary">Estimasi Kedatangan (ETA)</label>
                            <input type="datetime-local" name="expected_arrival" class="form-control rounded-3" value="{{ old('expected_arrival', date('Y-m-d\TH:i', strtotime('+3 days'))) }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('operator.shipments.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-check me-1"></i> Terbitkan Resi (Status: CREATED)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
