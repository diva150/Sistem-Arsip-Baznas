@extends('layouts.app')

@section('title', 'Atur Teks Beranda - SIAPZ')
@section('page_title', 'Pengaturan Teks Sambutan Beranda')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-window me-1"></i> Tampilan Dashboard
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Pengaturan Teks Sambutan Beranda</h3>
                    <p class="mb-0 text-white-50 small">Sesuaikan judul sambutan dan narasi penjelasan SIAPZ yang tampil di banner dashboard utama.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Pengaturan Sambutan:</strong>
            <span>Teks ini adalah pesan pembuka resmi yang akan dibaca oleh seluruh pimpinan dan staf saat membuka halaman Beranda. Anda dapat memperbarui salam atau penegasan aturan kerja SIAPZ (fokus pada pengarsipan kegiatan yang sudah selesai) melalui formulir ini.</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3" style="color: var(--baznas-dark-green);">
                    <i class="bi bi-pencil-square me-1"></i> Formulir Sambutan Dashboard
                </h5>

                <form method="POST" action="{{ route('admin.beranda.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Judul Sambutan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" maxlength="120" required value="{{ old('judul', $content['judul'] ?? 'Assalamu\'alaikum') }}" placeholder="Contoh: Assalamu'alaikum Warahmatullahi Wabarakatuh">
                        <small class="text-muted">Maksimal 120 karakter. Tampil dengan ukuran teks tebal pada banner utama.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Deskripsi / Penjelasan Singkat <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" rows="5" maxlength="1000" class="form-control" required placeholder="Tuliskan pesan sambutan...">{{ old('deskripsi', isset($content['deskripsi']) ? str_replace(['SIMBAZ (Sistem Informasi Manajemen Arsip BAZNAS Kota Gorontalo)', 'SIMBAZ'], ['SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo', 'SIAPZ'], $content['deskripsi']) : 'Selamat datang di SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo. Sistem ini difokuskan khusus untuk pengarsipan digital kegiatan dan bantuan yang telah selesai terlaksana.') }}</textarea>
                        <small class="text-muted">Maksimal 1000 karakter. Jelaskan fungsi sistem secara ringkas dan ramah bagi pengguna.</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('dashboard') }}" class="btn btn-light border px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                        <button type="submit" class="btn btn-baznas px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Teks
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
