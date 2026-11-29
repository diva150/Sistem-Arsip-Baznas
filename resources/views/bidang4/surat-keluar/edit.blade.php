@extends('layouts.app')

@section('title', 'Edit Arsip Surat Keluar - SIAPZ')
@section('page_title', 'Bidang 4: Edit Arsip Surat Keluar')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil text-warning me-2"></i>Edit Arsip Surat Keluar
                        </h5>
                        <small class="text-muted">Perbarui data atau berkas scan surat keluar</small>
                    </div>
                    <a href="{{ route('bidang4.surat-keluar.index') }}" class="btn btn-outline-secondary btn-sm">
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

                    <form action="{{ route('bidang4.surat-keluar.update', $surat_keluar->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat Keluar <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_surat" class="form-control font-monospace" value="{{ old('nomor_surat', $surat_keluar->nomor_surat) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tujuan Surat / Penerima <span class="text-danger">*</span></label>
                                <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $surat_keluar->tujuan) }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $surat_keluar->tanggal_surat?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kategori Surat Keluar</label>
                                <select name="kategori_surat" class="form-select">
                                    <option value="Dinas / Pemberitahuan" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Dinas / Pemberitahuan' ? 'selected' : '' }}>Dinas / Pemberitahuan</option>
                                    <option value="Undangan" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Undangan' ? 'selected' : '' }}>Undangan Resmi</option>
                                    <option value="Permohonan / Pengajuan" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Permohonan / Pengajuan' ? 'selected' : '' }}>Permohonan / Pengajuan</option>
                                    <option value="Instruksi / Edaran" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Instruksi / Edaran' ? 'selected' : '' }}>Instruksi / Edaran</option>
                                    <option value="Balasan Surat" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Balasan Surat' ? 'selected' : '' }}>Balasan Surat Masuk</option>
                                    <option value="Lainnya" {{ old('kategori_surat', $surat_keluar->kategori_surat) === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Perihal Surat <span class="text-danger">*</span></label>
                            <textarea name="perihal" class="form-control" rows="2" required>{{ old('perihal', $surat_keluar->perihal) }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Lokasi Berkas Fisik Lembar Arsip</label>
                                <input type="text" name="lokasi_fisik_berkas" class="form-control" value="{{ old('lokasi_fisik_berkas', $surat_keluar->lokasi_fisik_berkas) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Ganti Scan Surat (Opsional)</label>
                                <input type="file" name="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                @if($surat_keluar->file_surat)
                                    <div class="form-text small mt-1">
                                        File saat ini: <a href="{{ route('arsip.file', ['path' => $surat_keluar->file_surat]) }}" target="_blank">Lihat Dokumen</a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive', $surat_keluar->link_google_drive) }}" placeholder="https://drive.google.com/file/d/...">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Keterangan / Catatan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $surat_keluar->keterangan) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.surat-keluar.index') }}" class="btn btn-light border">Batal</a>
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
