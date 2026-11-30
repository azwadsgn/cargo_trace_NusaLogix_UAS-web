@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page_title', 'System Audit Logs')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Catatan Jejak Aktivitas Sistem (Audit Logs)</h5>
                <p class="text-secondary small mb-0">Rekam jejak setiap perubahan penting, aktor pengguna, waktu kejadian, dan data terkait dalam CargoTrace.</p>
            </div>
            
            <form action="{{ route('admin.audit_logs') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="text" name="action" class="form-control form-control-sm rounded-pill px-3" placeholder="Filter aksi (misal: CREATE, UPDATE)" value="{{ request('action') }}">
                <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Waktu Kejadian</th>
                        <th>Aktor Pengguna</th>
                        <th>Tipe Aksi</th>
                        <th>Entitas Terkait</th>
                        <th>Deskripsi Aktivitas</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-3 text-secondary">
                            <i class="fa-regular fa-clock me-1 text-muted"></i>
                            {{ $log->created_at->format('d M Y, H:i:s') }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $log->user->name ?? 'System' }}</div>
                            <small class="text-muted">{{ $log->user->role ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $log->entity_type }} #{{ $log->entity_id }}</span>
                        </td>
                        <td class="text-dark">{{ $log->description ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan log aktivitas tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
