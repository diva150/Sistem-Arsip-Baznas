@extends('layouts.app')

@section('title', 'Edit Arsip Dokumen - SIAPZ')
@section('page_title', 'Bidang 4: Edit Dokumen SK / SOP')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil text-warning me-2"></i>Edit Arsip Dokumen Administrasi
                        </h5>
                        <small class="text-muted">Perbarui data atau berkas dokumen</small>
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

                    <form action="{{ route('bidang4.dokumen.update', $dokumen->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori Dokumen <span class="text-danger">*</span></label>
                                <select name="kategori_dokumen" class="form-select" required>
                                    @foreach($kategoriList as $kKey => $kVal)
                                        <option value="{{ $kKey }}" {{ old('kategori_dokumen', $dokumen->kategori_dokumen) === $kKey ? 'selected' : '' }}>{{ $kVal }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tahun Dokumen <span class="text-danger">*</span></label>
                                <input type="number" name="tahun" class="form-control" value="{{ old('tahun', $dokumen->tahun) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Judul / Nama Lengkap Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="judul_dokumen" class="form-control" value="{{ old('judul_dokumen', $dokumen->judul_dokumen) }}" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat / SK Dokumen</label>
                                <input type="text" name="nomor_dokumen" class="form-control font-monospace" value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Penetapan / Pembuatan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_dokumen" class="form-control" value="{{ old('tanggal_dokumen', $dokumen->tanggal_dokumen?->format('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi / Ringkasan Isi Dokumen</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Ganti File Berkas Dokumen (Opsional)</label>
                            <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                            @if($dokumen->file_dokumen)
                                <div class="form-text small mt-1">
                                    File saat ini: <a href="{{ route('arsip.file', ['path' => $dokumen->file_dokumen]) }}" target="_blank">Lihat/Unduh File Berkas</a>
                                </div>
                            @endif
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive', $dokumen->link_google_drive) }}" placeholder="https://drive.google.com/file/d/...">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.dokumen.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #164D3A;">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
