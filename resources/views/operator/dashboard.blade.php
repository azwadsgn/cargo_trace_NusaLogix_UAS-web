@extends('layouts.app')

@section('title', 'Operator Dashboard - NusaLogix')
@section('page_title', 'Operations Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Stat Cards Operasional -->
    <div class="row g-3 mb-4">
        <!-- Active Shipments -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Kargo Berjalan (Active)</span>
                    <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $activeShipmentsCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-boxes-packing"></i>
                </div>
            </div>
        </div>

        <!-- In Transit -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Sedang di Perjalanan</span>
                    <h3 class="fw-bold mt-2 mb-0" style="color: #059669;">{{ $inTransitCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #ecfdf5; color: #059669;">
                    <i class="fa-solid fa-truck-moving"></i>
                </div>
            </div>
        </div>

        <!-- Open Exceptions -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Kendala / Delay Terbuka</span>
                    <h3 class="fw-bold mt-2 mb-0 text-danger">{{ $openExceptionsCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #fee2e2; color: #dc2626;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
        </div>

        <!-- Delivered Hari Ini -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Tiba Hari Ini</span>
                    <h3 class="fw-bold mt-2 mb-0 text-success">{{ $deliveredTodayCount }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Banner (Tema Hijau Elegan) -->
    <div class="metric-card mb-4" style="background: linear-gradient(135deg, #15803d, #16a34a); color: white; border: 1px solid #166534;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-white"><i class="fa-solid fa-clipboard-check text-warning me-2"></i>Tugas Operasional Lapangan</h5>
                <p class="text-white opacity-90 small mb-0">Input penerimaan kargo baru, update checkpoints di pelabuhan/gudang, dan tangani kendala logistik.</p>
            </div>
            <div>
                <a href="{{ route('operator.shipments.create') }}" class="btn btn-white rounded-pill px-4 py-2 fw-bold shadow-sm" style="background-color: #ffffff; color: #15803d;">
                    <i class="fa-solid fa-circle-plus me-1"></i> Buat Resi Pengiriman Baru
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pengiriman Aktif yang Perlu Penanganan -->
        <div class="col-12 col-lg-8">
            <div class="metric-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Kargo Aktif dalam Penanganan</h6>
                        <small class="text-secondary">Pilih shipment untuk update status lifecycle & tracking checkpoint</small>
                    </div>
                    <a href="{{ route('operator.shipments.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8fafc; font-size: 0.78rem; text-transform: uppercase; color: #64748b;">
                            <tr>
                                <th class="ps-3 py-2">No. Resi</th>
                                <th>Customer</th>
                                <th>Rute</th>
                                <th>Status Terkini</th>
                                <th class="text-end pe-3">Aksi Operator</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.88rem;">
                            @forelse($operationalShipments as $s)
                            <tr>
                                <td class="ps-3 fw-bold" style="color: #16a34a;">
                                    {{ $s->shipment_number }}
                                </td>
                                <td class="fw-semibold text-dark">{{ $s->customer->name ?? '-' }}</td>
                                <td><small>{{ $s->origin->city ?? '' }} &rarr; {{ $s->destination->city ?? '' }}</small></td>
                                <td>
                                    <span class="badge-status {{ strtolower(str_replace('_', '-', $s->status)) }}">
                                        {{ $s->status }}
                                    </span>
                                    @if($s->exceptions->count() > 0)
                                        <span class="badge bg-danger ms-1" title="Memiliki kendala terbuka">!</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('operator.shipments.show', $s->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.8rem;">
                                        <i class="fa-solid fa-sliders me-1"></i> Kelola / Update
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada kargo aktif saat ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kendala / Exceptions Terbuka -->
        <div class="col-12 col-lg-4">
            <div class="metric-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Kendala Perlu Tindak Lanjut</h6>
                        <small class="text-secondary">Open shipment exceptions</small>
                    </div>
                    <a href="{{ route('operator.exceptions.index') }}" class="btn btn-sm btn-light border rounded-pill px-2">Semua</a>
                </div>

                <div class="d-flex flex-column gap-3">
                    @forelse($recentExceptions as $ex)
                    <div class="p-3 rounded-3 border {{ $ex->severity == 'HIGH' ? 'border-danger-subtle bg-danger-subtle bg-opacity-25' : 'border-warning-subtle bg-warning-subtle bg-opacity-25' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-danger small">{{ $ex->exception_type }}</span>
                            <span class="badge bg-dark small">{{ $ex->severity }}</span>
                        </div>
                        <div class="fw-bold text-dark small mt-1">Resi: {{ $ex->shipment->shipment_number ?? '-' }}</div>
                        <p class="small text-muted mb-2 mt-1">{{ Str::limit($ex->notes, 80) }}</p>
                        <a href="{{ route('operator.shipments.show', $ex->shipment_id) }}" class="btn btn-sm btn-outline-dark rounded-pill py-0 px-2" style="font-size: 0.75rem;">
                            Buka Shipment &rarr;
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted small">
                        <i class="fa-solid fa-check-double fa-2x mb-2 text-success opacity-50 d-block"></i>
                        Tidak ada kendala aktif saat ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
