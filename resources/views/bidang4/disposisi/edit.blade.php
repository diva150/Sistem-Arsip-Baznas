@extends('layouts.app')

@section('title', 'Edit Arsip Lembar Disposisi - SIAPZ')
@section('page_title', 'Bidang 4: Edit Arsip Lembar Disposisi')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil text-warning me-2"></i>Edit Arsip Lembar Disposisi
                        </h5>
                        <small class="text-muted">Perbarui data atau scan lembar fisik disposisi</small>
                    </div>
                    <a href="{{ route('bidang4.disposisi.index') }}" class="btn btn-outline-secondary btn-sm">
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

                    <form action="{{ route('bidang4.disposisi.update', $disposisi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Surat Rujukan <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_surat_rujukan" class="form-control font-monospace" value="{{ old('nomor_surat_rujukan', $disposisi->nomor_surat_rujukan) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Lembar Disposisi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_disposisi" class="form-control" value="{{ old('tanggal_disposisi', $disposisi->tanggal_disposisi?->format('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Pemberi Disposisi <span class="text-danger">*</span></label>
                                <select name="pemberi_disposisi" class="form-select" required>
                                    <option value="Ketua BAZNAS" {{ old('pemberi_disposisi', $disposisi->pemberi_disposisi) === 'Ketua BAZNAS' ? 'selected' : '' }}>Ketua BAZNAS Kota Gorontalo</option>
                                    <option value="Wakil Ketua I" {{ old('pemberi_disposisi', $disposisi->pemberi_disposisi) === 'Wakil Ketua I' ? 'selected' : '' }}>Wakil Ketua I (Pengumpulan)</option>
                                    <option value="Wakil Ketua II" {{ old('pemberi_disposisi', $disposisi->pemberi_disposisi) === 'Wakil Ketua II' ? 'selected' : '' }}>Wakil Ketua II (Pendistribusian & Pendayagunaan)</option>
                                    <option value="Wakil Ketua III" {{ old('pemberi_disposisi', $disposisi->pemberi_disposisi) === 'Wakil Ketua III' ? 'selected' : '' }}>Wakil Ketua III (Keuangan & RKAT)</option>
                                    <option value="Wakil Ketua IV" {{ old('pemberi_disposisi', $disposisi->pemberi_disposisi) === 'Wakil Ketua IV' ? 'selected' : '' }}>Wakil Ketua IV (Administrasi, SDM & Umum)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Diteruskan / Tujuan Disposisi Kepada <span class="text-danger">*</span></label>
                                <input type="text" name="tujuan_disposisi" class="form-control" value="{{ old('tujuan_disposisi', $disposisi->tujuan_disposisi) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Perihal Surat Disposisi <span class="text-danger">*</span></label>
                            <input type="text" name="perihal" class="form-control" value="{{ old('perihal', $disposisi->perihal) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan Instruksi Pimpinan <span class="text-danger">*</span></label>
                            <textarea name="catatan_instruksi" class="form-control" rows="3" required>{{ old('catatan_instruksi', $disposisi->catatan_instruksi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Ganti Scan Lembar Disposisi (Opsional)</label>
                            <input type="file" name="file_lembar_disposisi" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            @if($disposisi->file_lembar_disposisi)
                                <div class="form-text small mt-1">
                                    File saat ini: <a href="{{ route('arsip.file', ['path' => $disposisi->file_lembar_disposisi]) }}" target="_blank">Lihat Scan</a>
                                </div>
                            @endif
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold"><i class="bi bi-google text-primary me-1"></i>Link Google Drive (Opsional)</label>
                            <input type="url" name="link_google_drive" class="form-control" value="{{ old('link_google_drive', $disposisi->link_google_drive) }}" placeholder="https://drive.google.com/file/d/...">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang4.disposisi.index') }}" class="btn btn-light border">Batal</a>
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
