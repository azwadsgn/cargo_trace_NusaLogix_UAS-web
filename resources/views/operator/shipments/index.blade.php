@extends('layouts.app')

@section('title', 'Daftar Pengiriman Operasional')
@section('page_title', 'Operational Shipments')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Operasional Pengiriman Kargo</h5>
                <p class="text-secondary small mb-0">Kelola siklus status pengiriman, tambahkan titik koordinat perjalanan, dan catat kendala lapangan.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Dropdown Export Laporan Data Kargo (Excel / CSV) -->
                <div class="dropdown">
                    <button class="btn btn-outline-success rounded-pill px-3 py-2 btn-sm fw-semibold dropdown-toggle shadow-xs" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-file-export me-1"></i> Export Data Kargo
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="font-size: 0.85rem; border-radius: 12px; min-width: 240px;">
                        <li><h6 class="dropdown-header text-uppercase small fw-bold text-muted py-1" style="font-size: 0.7rem;">Pilih Format Unduh</h6></li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2.5" href="{{ route('operator.shipments.export', array_merge(request()->query(), ['format' => 'excel'])) }}">
                                <i class="fa-solid fa-file-excel text-success fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Microsoft Excel (.xls)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Format tabel hijau operasional</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2.5" href="{{ route('operator.shipments.export', array_merge(request()->query(), ['format' => 'csv'])) }}">
                                <i class="fa-solid fa-file-csv text-primary fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Data CSV (.csv)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Format UTF-8 BOM spreadsheet</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('operator.shipments.create') }}" class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold shadow-xs">
                    <i class="fa-solid fa-plus me-1"></i> Buat Resi Pengiriman Baru
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Shipment No.</th>
                        <th>Customer</th>
                        <th>Carrier</th>
                        <th>Rute Asal &rarr; Tujuan</th>
                        <th>Status Lifecycle</th>
                        <th>Checkpoints</th>
                        <th>Exceptions</th>
                        <th class="text-end pe-3">Aksi Lapangan</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($shipments as $s)
                    @php
                        $statusClass = match($s->status) {
                            'IN_TRANSIT' => 'in-transit',
                            'DELIVERED' => 'delivered',
                            'PICKED_UP' => 'picked-up',
                            'BOOKED' => 'booked',
                            default => 'created',
                        };
                    @endphp
                    <tr>
                        <td class="ps-3 fw-bold" style="color: #16a34a;">
                            {{ $s->shipment_number }}
                        </td>
                        <td class="fw-semibold text-dark">{{ $s->customer->name ?? '-' }}</td>
                        <td>{{ $s->carrier->name ?? '-' }}</td>
                        <td>
                            <small class="fw-semibold text-dark">{{ $s->origin->city ?? '' }}</small> &rarr; 
                            <small class="fw-semibold text-dark">{{ $s->destination->city ?? '' }}</small>
                        </td>
                        <td>
                            <span class="badge-status {{ $statusClass }}">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                <i class="fa-solid fa-map-pin text-primary me-1"></i> {{ $s->trackingEvents->count() }} titik
                            </span>
                        </td>
                        <td>
                            @php $openExc = $s->exceptions->where('status', 'OPEN')->count(); @endphp
                            @if($openExc > 0)
                                <span class="badge bg-danger">{{ $openExc }} Kendala</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Lancar</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('operator.shipments.show', $s->id) }}" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold">
                                <i class="fa-solid fa-sliders me-1"></i> Kelola / Update
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada pengiriman dalam sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
