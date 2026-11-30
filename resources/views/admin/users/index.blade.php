@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Users Management')

@section('content')
<div class="container-fluid p-0">
    <div class="metric-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1">Daftar Pengguna Sistem</h5>
                <p class="text-secondary small mb-0">Kelola akun pengguna, hak akses peran (Admin, Operator, Customer), dan otoritas sistem.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fa-solid fa-user-plus me-1"></i> Tambah Pengguna
                </button>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.users') }}" class="btn btn-sm {{ !request('role') ? 'btn-dark' : 'btn-light border' }} rounded-pill px-3">Semua Role</a>
            <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="btn btn-sm {{ request('role') == 'admin' ? 'btn-danger' : 'btn-light border' }} rounded-pill px-3">Admin</a>
            <a href="{{ route('admin.users', ['role' => 'logistics_operator']) }}" class="btn btn-sm {{ request('role') == 'logistics_operator' ? 'btn-primary' : 'btn-light border' }} rounded-pill px-3">Operator Logistik</a>
            <a href="{{ route('admin.users', ['role' => 'customer']) }}" class="btn btn-sm {{ request('role') == 'customer' ? 'btn-success' : 'btn-light border' }} rounded-pill px-3">Customer</a>
        </div>

        <!-- Tabel Pengguna -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; font-size: 0.8rem; text-transform: uppercase; color: #64748b;">
                    <tr>
                        <th class="ps-3 py-3">Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role Akses</th>
                        <th>Terdaftar Sejak</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.88rem;">
                    @forelse($users as $user)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                @if(Auth::id() == $user->id)
                                    <span class="badge bg-light text-secondary border small">You</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Administrator</span>
                            @elseif($user->role === 'logistics_operator')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Operator Logistik</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Customer</span>
                            @endif
                        </td>
                        <td class="text-secondary">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="text-end pe-3">
                            @if(Auth::id() != $user->id)
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Hapus Pengguna">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada pengguna ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addUserModalLabel">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="email@contoh.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Role / Hak Akses</label>
                        <select name="role" class="form-select rounded-3" required>
                            <option value="customer">Customer (Pelanggan)</option>
                            <option value="logistics_operator">Logistics Operator (Operator Lapangan)</option>
                            <option value="admin">Administrator (Pengelola Sistem)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
