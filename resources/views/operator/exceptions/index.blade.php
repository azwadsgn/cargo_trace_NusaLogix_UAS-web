@extends('layouts.app')

@section('title', 'Daftar Kendala Logistik')
@section('page_title', 'Exceptions Management')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Daftar Kendala & Keterlambatan Pengiriman</h5>
                <p class="text-secondary small mb-0">Kelola dan selesaikan kendala di lapangan seperti cuaca buruk, antrean pelabuhan, atau penahanan kepabeanan.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">No. Resi Kargo</th>
                        <th>Pelanggan</th>
                        <th>Jenis Kendala</th>
                        <th>Tingkat (Severity)</th>
                        <th>Waktu Deteksi</th>
                        <th>Status</th>
                        <th>Catatan Penanganan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($exceptions as $ex)
                    <tr>
                        <td class="ps-3 fw-bold" style="color: #0284c7;">
                            <a href="{{ route('operator.shipments.show', $ex->shipment_id) }}" class="text-decoration-none">
                                {{ $ex->shipment->shipment_number ?? '-' }}
                            </a>
                        </td>
                        <td class="fw-semibold text-dark">{{ $ex->shipment->customer->name ?? '-' }}</td>
                        <td>
                            <span class="badge bg-danger">{{ $ex->exception_type }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ex->severity == 'HIGH' ? 'dark text-danger' : ($ex->severity == 'MEDIUM' ? 'warning text-dark' : 'secondary') }}">
                                {{ $ex->severity }}
                            </span>
                        </td>
                        <td class="text-secondary">{{ date('d M Y, H:i', strtotime($ex->detected_at)) }}</td>
                        <td>
                            <span class="badge bg-{{ $ex->status == 'RESOLVED' ? 'success' : 'warning text-dark' }} px-2 py-1">
                                {{ $ex->status }}
                            </span>
                        </td>
                        <td class="text-dark small" style="max-width: 280px;">{{ $ex->notes }}</td>
                        <td class="text-end pe-3">
                            @if($ex->status === 'RESOLVED')
                                <a href="{{ route('operator.shipments.show', $ex->shipment_id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-eye me-1"></i> Detail
                                </a>
                            @else
                                <a href="{{ route('operator.shipments.show', $ex->shipment_id) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold">
                                    <i class="fa-solid fa-wrench me-1"></i> Tangani &rarr;
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data kendala kargo saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $exceptions->links() }}
        </div>
    </div>
</div>
@endsection
