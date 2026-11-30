@extends('layouts.app')

@section('title', 'Paket Kargo Saya')
@section('page_title', 'Paket Kargo Saya')

@section('content')
<div class="container-fluid p-0">
    <!-- Card Lacak Resi & Linimasa Cepat (Modern & Luwes) -->
    <style>
        .quick-resi-pill:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            border-color: rgba(255, 255, 255, 0.6) !important;
            transform: translateY(-1px);
            color: #ffffff !important;
        }
    </style>
    <div id="trackSection" class="metric-card mb-4 border-0 position-relative overflow-hidden" style="background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #10b981 100%); color: white; border-radius: 20px; padding: 2.25rem 2.5rem; box-shadow: 0 10px 30px rgba(6, 78, 59, 0.15);">
        <!-- Watermark Kapal Latar Belakang -->
        <div class="position-absolute end-0 bottom-0 text-white" style="opacity: 0.06; transform: translate(15%, 25%) scale(1.4); pointer-events: none;">
            <i class="fa-solid fa-ship" style="font-size: 14rem;"></i>
        </div>

        <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
            <div class="col-12 col-xl-5">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white text-success fw-bold shadow-xs mb-3" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <span style="width: 7px; height: 7px; background: #16a34a; border-radius: 50%; display: inline-block;"></span>
                    <span>LIVE CARGO VISIBILITY</span>
                </div>
                <h3 class="fw-bold text-white mb-2" style="font-size: 1.45rem; letter-spacing: -0.3px;">Lacak Kargo & Riwayat Linimasa</h3>
                <p class="text-white text-opacity-90 mb-0" style="font-size: 0.88rem; line-height: 1.65; max-width: 460px;">
                    Masukkan nomor resi pengiriman untuk memantau pergerakan fisik armada dan seluruh riwayat linimasa checkpoint secara realtime.
                </p>
            </div>
            <div class="col-12 col-xl-7">
                <div class="bg-white p-2 rounded-4 shadow-sm" style="border: 1px solid rgba(255, 255, 255, 0.5);">
                    <!-- Mode 1: Dropdown Pilihan Resi (Default, Bersih & Rapi) -->
                    <form id="dropdownTrackForm" action="{{ route('customer.dashboard') }}" method="GET" class="d-flex flex-column flex-sm-row align-items-stretch gap-2">
                        <div class="d-flex align-items-center flex-grow-1 px-3">
                            <i class="fa-solid fa-box-archive text-success me-2" style="font-size: 1.1rem;"></i>
                            <select name="track_number" class="form-select border-0 shadow-none px-1 fw-semibold text-dark" required style="font-size: 0.92rem; background: transparent; cursor: pointer;">
                                <option value="" disabled selected>-- Pilih Nomor Resi Kargo Anda --</option>
                                @if(isset($myShipmentsList) && $myShipmentsList->count() > 0)
                                    @foreach($myShipmentsList as $ms)
                                        <option value="{{ $ms->shipment_number }}">
                                            📦 {{ $ms->shipment_number }} &nbsp;—&nbsp; {{ $ms->origin->city ?? 'Asal' }} ke {{ $ms->destination->city ?? 'Tujuan' }} [{{ $ms->status }}]
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada kiriman terdaftar</option>
                                @endif
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success fw-semibold px-4 py-2.5 rounded-3 text-nowrap shadow-xs d-flex align-items-center justify-content-center gap-2" style="background-color: #16a34a; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-location-arrow"></i>
                            <span>Lacak Sekarang</span>
                        </button>
                    </form>

                    <!-- Mode 2: Input Manual (Bisa dibuka jika ingin ketik manual) -->
                    <form id="manualTrackForm" action="{{ route('customer.dashboard') }}" method="GET" class="d-none flex-column flex-sm-row align-items-stretch gap-2">
                        <div class="d-flex align-items-center flex-grow-1 px-3">
                            <i class="fa-solid fa-magnifying-glass text-muted me-2" style="font-size: 0.95rem;"></i>
                            <input type="text" name="track_number" id="manualTrackInput" class="form-control border-0 shadow-none px-1" placeholder="Ketik nomor resi manual (cth: SHP-2024-001284)..." style="font-size: 0.92rem; background: transparent;">
                        </div>
                        <button type="submit" class="btn btn-success fw-semibold px-4 py-2.5 rounded-3 text-nowrap shadow-xs d-flex align-items-center justify-content-center gap-2" style="background-color: #16a34a; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-location-arrow"></i>
                            <span>Lacak Resi</span>
                        </button>
                    </form>
                </div>

                <!-- Info status & toggle rapi tanpa pil berantakan -->
                <div class="mt-2.5 d-flex justify-content-between align-items-center px-2">
                    <span class="text-white text-opacity-85 small" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-boxes-stacked me-1" style="color: #a7f3d0;"></i>{{ $myShipmentsList->count() }} resi kargo terhubung di akun Anda
                    </span>
                    <a href="javascript:void(0)" id="toggleTrackModeBtn" onclick="toggleTrackMode()" class="text-white text-opacity-95 text-decoration-none small fw-semibold" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-keyboard me-1"></i><span id="toggleTrackModeText">Ketik Manual</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card Customer -->
    <div class="row g-3 mb-4">
        <!-- Total Paket Saya -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Total Kiriman Saya</span>
                    <h3 class="fw-bold mt-2 mb-0 text-dark">{{ $myTotal }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #e0f2fe; color: #0284c7;">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
        </div>

        <!-- Dalam Pengiriman -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Dalam Perjalanan</span>
                    <h3 class="fw-bold mt-2 mb-0 text-primary">{{ $myInTransit }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #e0f7fa; color: #00bcd4;">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
            </div>
        </div>

        <!-- Sudah Tiba -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Paket Telah Tiba</span>
                    <h3 class="fw-bold mt-2 mb-0 text-success">{{ $myDelivered }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>
        </div>

        <!-- Terkena Kendala -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small fw-semibold">Pemberitahuan Kendala</span>
                    <h3 class="fw-bold mt-2 mb-0 text-danger">{{ $myExceptions }}</h3>
                </div>
                <div class="metric-icon" style="background-color: #fee2e2; color: #dc2626;">
                    <i class="fa-solid fa-bell"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Kiriman Milik Customer -->
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Daftar Paket Kargo Anda</h5>
                <p class="text-secondary small mb-0">Hanya menampilkan kiriman resmi atas nama akun Anda secara aman dan privat.</p>
            </div>
            
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Dropdown Export Riwayat Kargo Saya -->
                <div class="dropdown">
                    <button class="btn btn-outline-success btn-sm rounded-pill px-3 dropdown-toggle shadow-xs fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-file-export me-1"></i> Unduh Riwayat
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border p-2" style="font-size: 0.85rem; border-radius: 12px; min-width: 230px;">
                        <li><h6 class="dropdown-header text-uppercase small fw-bold text-muted py-1" style="font-size: 0.7rem;">Pilih Format Unduh</h6></li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="{{ route('customer.shipments.export', array_merge(request()->query(), ['format' => 'excel'])) }}">
                                <i class="fa-solid fa-file-excel text-success fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Microsoft Excel (.xls)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Laporan tabel kiriman saya</small>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2" href="{{ route('customer.shipments.export', array_merge(request()->query(), ['format' => 'csv'])) }}">
                                <i class="fa-solid fa-file-csv text-primary fa-lg"></i>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 0.84rem;">Data CSV (.csv)</strong>
                                    <small class="text-muted" style="font-size: 0.72rem;">Format spreadsheet universal</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('tracking.map') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Buka Peta Pelacakan Penuh
                </a>
                <form action="{{ route('customer.dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select name="status" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="IN_TRANSIT" {{ request('status') == 'IN_TRANSIT' ? 'selected' : '' }}>Dalam Perjalanan</option>
                        <option value="DELIVERED" {{ request('status') == 'DELIVERED' ? 'selected' : '' }}>Telah Sampai</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Nomor Resi</th>
                        <th>Ekspedisi</th>
                        <th>Rute Perjalanan</th>
                        <th>Jenis Kargo / Berat</th>
                        <th>Perkiraan Tiba (ETA)</th>
                        <th>Status</th>
                        <th>Kendala</th>
                        <th class="text-end pe-3">Pelacakan</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($shipments as $s)
                    @php
                        $isDelayed = $s->status !== 'DELIVERED' && $s->expected_arrival && \Carbon\Carbon::parse($s->expected_arrival)->isPast();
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
                        <td>
                            <i class="fa-solid fa-truck text-muted me-1 small"></i>
                            <span class="fw-semibold text-dark">{{ $s->carrier->name ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $s->origin->city ?? 'Asal' }} &rarr; {{ $s->destination->city ?? 'Tujuan' }}</div>
                            <small class="text-muted">{{ $s->origin->country ?? '' }} ke {{ $s->destination->country ?? '' }}</small>
                        </td>
                        <td>
                            <div>{{ $s->cargo_type }}</div>
                            <small class="text-muted">{{ $s->weight ? $s->weight . ' kg' : '-' }}</small>
                        </td>
                        <td class="text-secondary">
                            {{ $s->expected_arrival ? date('d M Y, H:i', strtotime($s->expected_arrival)) : '-' }}
                        </td>
                        <td>
                            <div class="d-inline-flex flex-column gap-1 align-items-start">
                                <span class="badge-status {{ $statusClass }}">
                                    @if($s->status === 'IN_TRANSIT')
                                        <i class="fa-solid fa-truck-fast me-1"></i>
                                    @elseif($s->status === 'DELIVERED')
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                    @endif
                                    {{ $s->status }}
                                </span>
                                @if($isDelayed)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0.5 fw-bold" style="font-size: 0.68rem; letter-spacing: 0.2px;">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Delayed (Terlambat)
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @php
                                $openExceptions = $s->exceptions->where('status', 'OPEN');
                                $firstExc = $openExceptions->first();
                            @endphp
                            @if($openExceptions->count() > 0 && $firstExc)
                                @php
                                    $excLabel = match($firstExc->exception_type) {
                                        'WEATHER_DELAY' => 'Cuaca Buruk / Badai',
                                        'PORT_CONGESTION' => 'Antrean Pelabuhan',
                                        'CUSTOMS_HOLD' => 'Pemeriksaan Bea Cukai',
                                        'DOCUMENTATION_ISSUE' => 'Kendala Dokumen',
                                        'DAMAGED' => 'Inspeksi Fisik Kargo',
                                        'MISROUTED' => 'Penyimpangan Rute',
                                        default => str_replace('_', ' ', $firstExc->exception_type),
                                    };
                                @endphp
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;" title="{{ $firstExc->notes }}">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $excLabel }}</span>
                                </span>
                            @elseif($isDelayed)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;" title="Waktu pengiriman melewati estimasi awal (ETA)">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    <span>Lewat Jadwal ETA</span>
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.74rem;">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Lancar (Normal)</span>
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('customer.shipments.track', $s->id) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-1 fw-semibold shadow-sm">
                                <i class="fa-solid fa-location-dot me-1"></i> Lacak Peta & Linimasa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-boxes-packing fa-2x mb-2 d-block text-secondary opacity-50"></i>
                            Anda belum memiliki riwayat pengiriman kargo.
                        </td>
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

@push('scripts')
<script>
    function toggleTrackMode() {
        const dropdownForm = document.getElementById('dropdownTrackForm');
        const manualForm = document.getElementById('manualTrackForm');
        const toggleText = document.getElementById('toggleTrackModeText');
        const manualInput = document.getElementById('manualTrackInput');

        if (dropdownForm.classList.contains('d-none')) {
            // Switch to Dropdown mode
            dropdownForm.classList.remove('d-none');
            dropdownForm.classList.add('d-flex');
            manualForm.classList.remove('d-flex');
            manualForm.classList.add('d-none');
            toggleText.textContent = 'Ketik Manual';
            if (manualInput) manualInput.removeAttribute('required');
        } else {
            // Switch to Manual mode
            dropdownForm.classList.remove('d-flex');
            dropdownForm.classList.add('d-none');
            manualForm.classList.remove('d-none');
            manualForm.classList.add('d-flex');
            toggleText.textContent = 'Pilih dari Dropdown';
            if (manualInput) {
                manualInput.setAttribute('required', 'required');
                manualInput.focus();
            }
        }
    }
</script>
@endpush
@endsection
