@extends('layouts.app')

@section('title', 'Edit Arsip Surat Masuk - SIAPZ')
@section('page_title', 'Bidang 4: Edit Arsip Surat Masuk')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil text-warning me-2"></i>Edit Arsip Surat Masuk
                        </h5>
                        <small class="text-muted">Perbarui data atau berkas surat masuk</small>
                    </div>
                    <a href="{{ route('bidang4.surat-masuk.index') }}" class="btn btn-outline-secondary btn-sm">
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

                    <form action="{{ route('bidang4.surat-masuk.update', $surat_masuk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat Asal <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_surat" class="form-control font-monospace" value="{{ old('nomor_surat', $surat_masuk->nomor_surat) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pengirim / Instansi Asal <span class="text-danger">*</span></label>
                                <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim', $surat_masuk->pengirim) }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $surat_masuk->tanggal_surat?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tanggal Diterima BAZNAS <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_diterima" class="form-control" value="{{ old('tanggal_diterima', $surat_masuk->tanggal_diterima?->format('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kategori Surat</label>
                                <select name="kategori_surat" class="form-select">
                                    <option value="Undangan" {{ old('kategori_surat', $surat_masuk->kategori_surat) === 'Undangan' ? 'selected' : '' }}>Undangan Resmi</option>
                                    <option value="Permohonan Bantuan Dana" {{ in_array(old('kategori_surat', $surat_masuk->kategori_surat), ['Permohonan Bantuan', 'Permohonan Bantuan Dana'], true) ? 'selected' : '' }}>Permohonan Bantuan Dana</option>
                                    <option value="Dinas / Edaran" {{ old('kategori_surat', $surat_masuk->kategori_surat) === 'Dinas / Edaran' ? 'selected' : '' }}>Surat Dinas / Edaran Pemerintah</option>
                                    <option value="Audiensi" {{ old('kategori_surat', $surat_masuk->kategori_surat) === 'Audiensi' ? 'selected' : '' }}>Audiensi / Kerjasama</option>
                                    <option value="Lainnya" {{ old('kategori_surat', $surat_masuk->kategori_surat) === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Perihal Surat <span class="text-danger">*</span></label>
                            <textarea name="perihal" class="form-control" rows="2" required>{{ old('perihal', $surat_masuk->perihal) }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Lokasi Penyimpanan Berkas Fisik</label>
                                <input type="text" name="lokasi_fisik_berkas" class="form-control" value="{{ old('lokasi_fisik_berkas', $surat_masuk->lokasi_fisik_berkas) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Ganti File Scan Surat (Opsional)</label>
                                <input type="file" name="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                @if($surat_masuk->file_surat)
                                    <div class="form-text small mt-1">
                                        File saat ini: <a href="{{ route('arsip.file', ['path' => $surat_masuk->file_surat]) }}" target="_blank">Lihat Dokumen</a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive', $surat_masuk->link_google_drive) }}" placeholder="https://drive.google.com/file/d/...">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Keterangan / Catatan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $surat_masuk->keterangan) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.surat-masuk.index') }}" class="btn btn-light border">Batal</a>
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
