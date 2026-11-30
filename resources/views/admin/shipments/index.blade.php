@extends('layouts.app')

@section('title', 'Semua Pengiriman')
@section('page_title', 'All Shipments Monitoring')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Pengawasan Seluruh Pengiriman (Global)</h5>
                <p class="text-secondary small mb-0">Sebagai Administrator, Anda memantau seluruh pergerakan kargo antar pelanggan & mitra carrier tanpa intervensi data lapangan.</p>
            </div>
            
            <!-- Filter Bar & Export Laporan -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form action="{{ route('admin.shipments') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="carrier_id" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="">Semua Carrier</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="CREATED" {{ request('status') == 'CREATED' ? 'selected' : '' }}>CREATED</option>
                        <option value="BOOKED" {{ request('status') == 'BOOKED' ? 'selected' : '' }}>BOOKED</option>
                        <option value="PICKED_UP" {{ request('status') == 'PICKED_UP' ? 'selected' : '' }}>PICKED_UP</option>
                        <option value="IN_TRANSIT" {{ request('status') == 'IN_TRANSIT' ? 'selected' : '' }}>IN_TRANSIT</option>
                        <option value="DELIVERED" {{ request('status') == 'DELIVERED' ? 'selected' : '' }}>DELIVERED</option>
                    </select>
                </form>

                <!-- Tombol Dropdown Export Laporan Data Kargo (Excel / CSV) -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-success rounded-pill px-3 dropdown-toggle shadow-xs fw-semibold text-nowrap" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-file-export me-1"></i> Export Laporan
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="font-size: 0.85rem; border-radius: 12px; min-width: 240px;">
                        <li><h6 class="dropdown-header text-uppercase small fw-bold text-muted py-1" style="font-size: 0.7rem;">Pilih Format Unduh</h6></li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2.5" href="{{ route('admin.shipments.export', array_merge(request()->query(), ['format' => 'excel'])) }}">
                                <i class="fa-solid fa-file-excel text-success fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Microsoft Excel (.xls)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Format tabel hijau bergaris resmi</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2.5" href="{{ route('admin.shipments.export', array_merge(request()->query(), ['format' => 'csv'])) }}">
                                <i class="fa-solid fa-file-csv text-primary fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Data CSV (.csv)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Format UTF-8 BOM spreadsheet</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Shipment No.</th>
                        <th>Customer</th>
                        <th>Carrier</th>
                        <th>Rute (Origin &rarr; Dest)</th>
                        <th>Jenis Kargo / Berat</th>
                        <th>ETA Kedatangan</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Detail</th>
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
                        <td>{{ $shipment->carrier->name ?? 'N/A' }}</td>
                        <td>
                            <div class="small fw-semibold">{{ $shipment->origin->city ?? 'Origin' }} &rarr; {{ $shipment->destination->city ?? 'Dest' }}</div>
                            <small class="text-muted">{{ $shipment->origin->country ?? '' }} to {{ $shipment->destination->country ?? '' }}</small>
                        </td>
                        <td>
                            <div>{{ $shipment->cargo_type }}</div>
                            <small class="text-muted">{{ $shipment->weight ? $shipment->weight . ' kg' : '-' }}</small>
                        </td>
                        <td class="text-secondary">
                            {{ $shipment->expected_arrival ? date('d M Y H:i', strtotime($shipment->expected_arrival)) : '-' }}
                        </td>
                        <td>
                            @if($isDelayed)
                                <span class="badge-status delayed">DELAYED</span>
                            @else
                                <span class="badge-status {{ $statusClass }}">{{ $shipment->status }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.shipments.show', $shipment->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 py-1">
                                <i class="fa-solid fa-eye me-1"></i> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data shipment ditemukan.</td>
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
