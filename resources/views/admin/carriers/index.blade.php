@extends('layouts.app')

@section('title', 'Manajemen Carriers')
@section('page_title', 'Carriers Logistics')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Daftar Perusahaan Logistik (Carriers)</h5>
                <p class="text-secondary small mb-0">Kelola mitra kurir & ekspedisi pengiriman kargo (seperti JNE, DHL, FastShip, CargoPro).</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addCarrierModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Carrier
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Nama Carrier</th>
                        <th>Kode</th>
                        <th>No. Telepon</th>
                        <th>Email Kontak</th>
                        <th>Total Pengiriman</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($carriers as $carrier)
                    <tr>
                        <td class="ps-3 fw-bold text-dark">
                            <i class="fa-solid fa-truck text-secondary me-2"></i> {{ $carrier->name }}
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $carrier->code }}</span></td>
                        <td class="text-secondary">{{ $carrier->phone ?? '-' }}</td>
                        <td class="text-secondary">{{ $carrier->email ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                {{ $carrier->shipments_count ?? 0 }} Shipments
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <form action="{{ route('admin.carriers.destroy', $carrier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus carrier {{ $carrier->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Hapus Carrier">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data carrier.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Carrier -->
<div class="modal fade" id="addCarrierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Perusahaan Logistik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.carriers.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Perusahaan / Carrier</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: DHL Express / JNE Cargo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Kode Singkatan</label>
                        <input type="text" name="code" class="form-control rounded-3" placeholder="Contoh: DHL / JNE" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control rounded-3" placeholder="021-xxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="support@carrier.com">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
