@extends('layouts.app')

@section('title', 'Manajemen Pengguna - SIMBAZ')
@section('page_title', 'Manajemen Pengguna & Hak Akses')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-people-fill me-1"></i> Tata Kelola Hak Akses
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Manajemen Akun Pengguna & Hak Akses SIMBAZ</h3>
                    <p class="mb-0 text-white-50 small">Kelola data amil, penugasan jabatan struktural (12 Jabatan PRD), kredensial akun, dan status keaktifan login.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-gold btn-sm shadow-sm">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Manajemen Akun & Hak Akses:</strong>
            <span>Halaman ini digunakan oleh Administrator untuk mengelola seluruh akun pengguna SIMBAZ. Setiap akun dihubungkan dengan 1 dari 12 jabatan resmi BAZNAS (Ketua, Waka I–IV, Staf Pelaksana B1–B4, Staf Keuangan/Akuntansi, dan Admin). Jabatan menentukan menu dan wewenang penginputan data secara otomatis. Anda dapat menonaktifkan akun sewaktu-waktu jika amil mutasi atau purnatugas.</span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Akun Pengguna</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama lengkap, username, email, NIP..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Pilih Jabatan / Peran</label>
                    <select name="role_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Jabatan / Peran (12 Peran)</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ request('role_id') == $r->id ? 'selected' : '' }}>
                                {{ $r->display_name }} (Bidang {{ strtoupper($r->bidang ?? 'Umum') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'role_id']))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'users',
        'label' => 'Data Pengguna'
    ])

    <!-- Users Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-person-badge text-success me-2"></i>Daftar Pengguna Aktif & Terdaftar ({{ $users->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Total: {{ $users->total() }} Akun</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="users">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 50px;">No</th>
                            <th class="py-3 text-white">Nama Amil & Username</th>
                            <th class="py-3 text-white">Jabatan Resmi (Role)</th>
                            <th class="py-3 text-white">Kontak & Email</th>
                            <th class="py-3 text-white">NIP / No. Pegawai</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="text-center pe-4 py-3 text-white" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $u)
                            <tr>
                                <td class="text-center py-3">
                                    @if($u->id !== auth()->id())
                                        <input type="checkbox" class="form-check-input check-item" value="{{ $u->id }}">
                                    @else
                                        <i class="bi bi-person-fill text-muted" title="Akun Anda Sendiri"></i>
                                    @endif
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $users->firstItem() + $index }}</td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm" style="width: 40px; height: 40px; background-color: var(--baznas-dark-green); border: 2px solid var(--baznas-gold); font-size: 1rem; flex-shrink: 0;">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $u->name }}</div>
                                            <small class="text-muted font-monospace"><code>{{ $u->username }}</code></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="badge px-3 py-2 border" style="background-color: #EAF5F0; color: #164D3A; font-weight: 600; font-size: 0.82rem; border-color: #C3E2D5 !important;">
                                        <i class="bi bi-shield-check me-1"></i>{{ $u->role?->display_name ?? 'Belum Ditentukan' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark small"><i class="bi bi-envelope me-1 text-muted"></i>{{ $u->email }}</div>
                                    <small class="text-muted"><i class="bi bi-telephone me-1 text-muted"></i>{{ $u->phone ?? '-' }}</small>
                                </td>
                                <td class="py-3 text-muted font-monospace small">{{ $u->nip ?? '-' }}</td>
                                <td class="py-3">
                                    @if($u->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                                            <i class="bi bi-check-circle me-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-semibold">
                                            <i class="bi bi-x-circle me-1"></i> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4 py-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-light border text-warning" title="Edit Akun & Jabatan">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if($u->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun amil ini? Seluruh riwayat audit tetap tersimpan.');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light border text-danger" title="Hapus Akun">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2 text-muted"></i>
                                    Tidak ada data pengguna yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
