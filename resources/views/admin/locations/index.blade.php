@extends('layouts.app')

@section('title', 'Manajemen Lokasi')
@section('page_title', 'Locations & Hubs')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Titik Koordinat Gudang & Pelabuhan (Locations)</h5>
                <p class="text-secondary small mb-0">Kelola master titik simpul rute logistik untuk visualisasi peta interaktif Leaflet.js.</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addLocationModal">
                    <i class="fa-solid fa-location-plus me-1"></i> Tambah Lokasi
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Nama Lokasi / Gudang</th>
                        <th>Kota</th>
                        <th>Negara</th>
                        <th>Koordinat (Lat, Long)</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($locations as $loc)
                    <tr>
                        <td class="ps-3 fw-bold text-dark">
                            <i class="fa-solid fa-warehouse text-secondary me-2"></i> {{ $loc->name }}
                        </td>
                        <td>{{ $loc->city }}</td>
                        <td><span class="badge bg-light text-secondary border">{{ $loc->country }}</span></td>
                        <td>
                            <code class="text-primary small bg-light px-2 py-1 rounded">
                                {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                            </code>
                        </td>
                        <td class="text-end pe-3">
                            <form action="{{ route('admin.locations.destroy', $loc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi {{ $loc->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Hapus Lokasi">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data lokasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Lokasi -->
<div class="modal fade" id="addLocationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Titik Lokasi Gudang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.locations.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Hub / Gudang / Pelabuhan</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Tanjung Priok Port" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Kota</label>
                            <input type="text" name="city" class="form-control rounded-3" placeholder="Jakarta" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Negara</label>
                            <input type="text" name="country" class="form-control rounded-3" placeholder="Indonesia" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Latitude</label>
                            <input type="number" step="any" name="latitude" class="form-control rounded-3" placeholder="-6.1042" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Longitude</label>
                            <input type="number" step="any" name="longitude" class="form-control rounded-3" placeholder="106.8833" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
