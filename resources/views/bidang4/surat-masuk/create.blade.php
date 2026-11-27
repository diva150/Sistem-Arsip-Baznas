@extends('layouts.app')

@section('title', 'Arsipkan Surat Masuk - SIAPZ')
@section('page_title', 'Bidang 4: Arsipkan Surat Masuk Baru')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-inbox-fill text-success me-2"></i>Formulir Pengarsipan Surat Masuk
                        </h5>
                        <small class="text-muted">Digitalisasi dan pencatatan lokasi fisik surat masuk</small>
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

                    <form action="{{ route('bidang4.surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat Asal <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_surat" class="form-control font-monospace" placeholder="Contoh: 005/SETDA/123/2026" value="{{ old('nomor_surat') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pengirim / Instansi Asal <span class="text-danger">*</span></label>
                                <input type="text" name="pengirim" class="form-control" placeholder="Contoh: Kantor Walikota Gorontalo" value="{{ old('pengirim') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tanggal Diterima BAZNAS <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_diterima" class="form-control" value="{{ old('tanggal_diterima', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kategori Surat</label>
                                <select name="kategori_surat" class="form-select">
                                    <option value="Undangan">Undangan Resmi</option>
                                    <option value="Permohonan Bantuan Dana">Permohonan Bantuan Dana</option>
                                    <option value="Dinas / Edaran">Surat Dinas / Edaran Pemerintah</option>
                                    <option value="Audiensi">Audiensi / Kerjasama</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Perihal Surat <span class="text-danger">*</span></label>
                            <textarea name="perihal" class="form-control" rows="2" placeholder="Tuliskan perihal atau isi ringkas surat masuk" required>{{ old('perihal') }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Lokasi Penyimpanan Berkas Fisik</label>
                                <input type="text" name="lokasi_fisik_berkas" class="form-control" placeholder="Contoh: Lemari 2 / Bantex SM-2026 / Rak B" value="{{ old('lokasi_fisik_berkas') }}">
                                <div class="form-text small">Untuk mempermudah pelacakan dokumen fisik saat audit</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Upload Scan File Surat (PDF / Gambar / Word)</label>
                                <input type="file" name="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text small">Format PDF, JPG, PNG, DOC (Maksimal 10MB — opsional jika memakai link Google Drive).</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive') }}" placeholder="https://drive.google.com/file/d/...">
                            <div class="form-text small">Tempel tautan berkas di Google Drive agar dapat diklik langsung dari tabel arsip.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Keterangan / Catatan Tambahan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan bila diperlukan">{{ old('keterangan') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.surat-masuk.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #164D3A;">
                                <i class="bi bi-save me-1"></i> Simpan Arsip Surat Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
