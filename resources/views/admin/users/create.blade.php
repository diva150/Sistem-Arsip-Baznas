@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru - SIAPZ')
@section('page_title', 'Tambah Pengguna Baru')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-person-plus-fill me-1"></i> Pendaftaran Akun
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Tambah Akun Pengguna Baru</h3>
                    <p class="mb-0 text-white-50 small">Buat akun amil baru dan tentukan jabatan struktural resmi BAZNAS Kota Gorontalo.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-gold btn-sm shadow-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Penambahan Pengguna:</strong>
            <span>Pilihlah salah satu dari 12 jabatan resmi BAZNAS. Jabatan yang dipilih akan secara otomatis mengatur hak akses menu, tombol cetak, tombol ekspor, serta izin edit/hapus pada setiap bidang kerja yang sesuai. Pastikan alamat email dan nomor telepon aktif untuk kemudahan koordinasi.</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--baznas-dark-green);">
                    <i class="bi bi-pencil-fill me-1"></i> Formulir Akun & Penugasan Jabatan
                </h5>

                @if($errors->any())
                    <div class="alert alert-danger py-2 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Abdullah, S.E.">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Username Login <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required placeholder="Contoh: ahmad">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Contoh: ahmad@baznas.go.id">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Kata Sandi (Password) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="passwordInput" class="form-control" required placeholder="Minimal 6 karakter">
                                <button class="btn btn-light border border-start-0 text-muted px-3" type="button" id="togglePasswordBtn" title="Lihat/Sembunyikan Password">
                                    <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">Jabatan / Role Resmi <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select" required>
                                <option value="">-- Pilih Jabatan Resmi Sesuai PRD --</option>
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}" {{ old('role_id') == $r->id ? 'selected' : '' }}>
                                        {{ $r->display_name }} (Bidang: {{ strtoupper($r->bidang ?? 'Umum') }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">Hak akses halaman dan tombol CRUD ditentukan otomatis oleh sistem berdasarkan jabatan ini.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">NIP / Nomor Induk Pegawai</label>
                            <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" placeholder="Opsional">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nomor WhatsApp / Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Contoh: 08123456789">
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark" for="isActive">Status Akun Aktif (Dapat Login ke SIAPZ)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" class="btn btn-baznas px-4">
                            <i class="bi bi-save me-1"></i> Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('togglePasswordBtn')?.addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('togglePasswordIcon');
        if (!input || !icon) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bi-eye-fill', !isHidden);
        icon.classList.toggle('bi-eye-slash-fill', isHidden);
    });
</script>
@endpush
@endsection
