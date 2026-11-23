@extends('layouts.app')

@section('title', 'Log Aktivitas Pengguna - SIMBAZ')
@section('page_title', 'Audit Trail — Log Aktivitas Pengguna')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-shield-lock-fill me-1"></i> Keamanan & Akuntabilitas
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Perekaman Jejak Audit (Activity Logs)</h3>
                    <p class="mb-0 text-white-50 small">Pencatatan otomatis seluruh riwayat penambahan, pengubahan, penghapusan, login, dan pengunduhan arsip.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <span class="badge bg-light text-dark border px-3 py-2 fw-semibold">
                        <i class="bi bi-shield-check text-success me-1"></i> Audit Trail Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Log Aktivitas & Jejak Audit:</strong>
            <span>Halaman ini berfungsi sebagai buku rekam jejak digital (audit trail). Setiap tindakan amil seperti login, penambahan data arsip penerimaan/penyaluran, pengubahan data, pengunduhan berkas, hingga penghapusan terekam secara otomatis lengkap dengan waktu WITA dan alamat IP. Catatan ini bersifat kekal demi menjamin integritas data BAZNAS.</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.logs.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Keterangan / IP</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Keterangan, nama amil, IP..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Jenis Aksi</label>
                    <select name="action" class="form-select">
                        <option value="">Semua Jenis Aksi</option>
                        <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                        <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
                        <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Tambah Data (Create)</option>
                        <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Ubah Data (Update)</option>
                        <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Hapus Data (Delete)</option>
                        <option value="download" {{ request('action') == 'download' ? 'selected' : '' }}>Unduh Dokumen</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Modul Terkait</label>
                    <select name="module" class="form-select">
                        <option value="">Semua Modul</option>
                        <option value="auth" {{ request('module') == 'auth' ? 'selected' : '' }}>Autentikasi Akun</option>
                        <option value="bidang_1" {{ request('module') == 'bidang_1' ? 'selected' : '' }}>Bidang 1 (Pengumpulan)</option>
                        <option value="bidang_2" {{ request('module') == 'bidang_2' ? 'selected' : '' }}>Bidang 2 (Distribusi/Dayaguna)</option>
                        <option value="bidang_3" {{ request('module') == 'bidang_3' ? 'selected' : '' }}>Bidang 3 (Keuangan)</option>
                        <option value="bidang_4" {{ request('module') == 'bidang_4' ? 'selected' : '' }}>Bidang 4 (Administrasi)</option>
                        <option value="pengaturan" {{ request('module') == 'pengaturan' ? 'selected' : '' }}>Pengaturan Sistem</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'action', 'module']))
                        <a href="{{ route('admin.logs.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table Logs -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-clock-history text-success me-2"></i>Rekam Aktivitas Sistem ({{ $logs->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Terekam Otomatis</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-4 py-3 text-white" style="width: 150px;">Waktu Kejadian</th>
                            <th class="py-3 text-white">Nama Amil</th>
                            <th class="py-3 text-white">Jabatan</th>
                            <th class="py-3 text-white">Aksi</th>
                            <th class="py-3 text-white">Modul</th>
                            <th class="py-3 text-white">IP Address</th>
                            <th class="pe-4 py-3 text-white">Deskripsi Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-4 py-3 text-nowrap">
                                    <div class="fw-bold text-dark"><i class="bi bi-calendar3 me-1 text-muted"></i>{{ $log->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted"><i class="bi bi-clock me-1 text-muted"></i>{{ $log->created_at->format('H:i:s') }} WITA</small>
                                </td>
                                <td class="py-3 fw-bold text-dark">{{ $log->user?->name ?? 'Sistem / Tamu' }}</td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        {{ $log->user?->role?->display_name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @php
                                        $badgeColor = match($log->action) {
                                            'login' => 'bg-success-subtle text-success border-success-subtle',
                                            'logout' => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                            'delete' => 'bg-danger-subtle text-danger border-danger-subtle',
                                            'create' => 'bg-primary-subtle text-primary border-primary-subtle',
                                            'update' => 'bg-warning-subtle text-dark border-warning-subtle',
                                            'download' => 'bg-info-subtle text-info border-info-subtle',
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeColor }} border px-2 py-1 fw-bold text-uppercase">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-3"><code>{{ $log->module }}</code></td>
                                <td class="py-3"><small class="text-muted font-monospace">{{ $log->ip_address ?? '127.0.0.1' }}</small></td>
                                <td class="pe-4 py-3 text-dark small" style="line-height: 1.5;">{{ $log->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-clock-history fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada riwayat aktivitas yang tercatat pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
