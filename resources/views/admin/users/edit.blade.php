@extends('layouts.app')

@section('title', 'Edit Pengguna - SIAPZ')
@section('page_title', 'Edit Pengguna: ' . $user->name)

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-pencil-square me-1"></i> Pembaruan Profil
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Edit Akun Pengguna: {{ $user->name }}</h3>
                    <p class="mb-0 text-white-50 small">Perbarui data profil, mutasi jabatan struktural, reset kata sandi, atau atur status keaktifan akun.</p>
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
            <strong class="d-block mb-1 text-dark">Petunjuk Edit Pengguna:</strong>
            <span>Jika tidak ingin mengubah kata sandi akun, biarkan kolom kata sandi dalam keadaan kosong. Mengubah jabatan akan langsung berdampak pada kewenangan amil saat login berikutnya.</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--baznas-dark-green);">
                    <i class="bi bi-person-gear me-1"></i> Formulir Pembaruan Data Akun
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

                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Username Login <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Ganti Password (Kosongkan jika tidak diubah)</label>
                            <div class="input-group">
                                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Minimal 6 karakter baru">
                                <button class="btn btn-light border border-start-0 text-muted px-3" type="button" id="togglePasswordBtn" title="Lihat/Sembunyikan Password">
                                    <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">Jabatan / Role Resmi <span class="text-danger">*</span></label>
                            <select name="role_id" class="form-select" required>
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}" {{ old('role_id', $user->role_id) == $r->id ? 'selected' : '' }}>
                                        {{ $r->display_name }} (Bidang: {{ strtoupper($r->bidang ?? 'Umum') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">NIP / Nomor Pegawai</label>
                            <input type="text" name="nip" class="form-control" value="{{ old('nip', $user->nip) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nomor WhatsApp / Telepon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark" for="isActive">Status Akun Aktif (Dapat Login ke SIAPZ)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Batal</a>
                        <button type="submit" class="btn btn-baznas px-4">
                            <i class="bi bi-check2-circle me-1"></i> Perbarui Akun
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
