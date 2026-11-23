@extends('layouts.app')

@section('title', 'Arsipkan Dokumen Baru - SIMBAZ')
@section('page_title', 'Bidang 4: Arsipkan Dokumen SK / SOP')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-folder2-open text-success me-2"></i>Formulir Pengarsipan Dokumen Administrasi
                        </h5>
                        <small class="text-muted">Simpan dan kategorisasikan SK, SOP, Peraturan, MoU, atau Template</small>
                    </div>
                    <a href="{{ route('bidang4.dokumen.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('bidang4.dokumen.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori Dokumen <span class="text-danger">*</span></label>
                                <select name="kategori_dokumen" class="form-select" required>
                                    @foreach($kategoriList as $kKey => $kVal)
                                        <option value="{{ $kKey }}" {{ old('kategori_dokumen') === $kKey ? 'selected' : '' }}>{{ $kVal }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tahun Dokumen <span class="text-danger">*</span></label>
                                <input type="number" name="tahun" class="form-control" value="{{ old('tahun', date('Y')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Judul / Nama Lengkap Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="judul_dokumen" class="form-control" placeholder="Contoh: SK Penetapan Besaran Zakat Fitrah Tahun 1447 H / 2026 M" value="{{ old('judul_dokumen') }}" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat / SK Dokumen (Jika Ada)</label>
                                <input type="text" name="nomor_dokumen" class="form-control font-monospace" placeholder="Contoh: 012/SK/BAZNAS-KT.GTO/III/2026" value="{{ old('nomor_dokumen') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Penetapan / Pembuatan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_dokumen" class="form-control" value="{{ old('tanggal_dokumen', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi / Ringkasan Isi Dokumen</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Ringkasan poin penting atau peruntukan dokumen ini">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Upload File Berkas Dokumen (PDF, Word, Excel, Gambar)</label>
                            <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                            <div class="form-text small">Maksimal ukuran file 15MB (opsional jika menggunakan link Google Drive).</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive') }}" placeholder="https://drive.google.com/file/d/...">
                            <div class="form-text small">Tempel tautan berkas di Google Drive agar dapat diklik langsung dari tabel arsip.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.dokumen.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #164D3A;">
                                <i class="bi bi-cloud-arrow-up me-1"></i> Simpan & Arsipkan Dokumen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
