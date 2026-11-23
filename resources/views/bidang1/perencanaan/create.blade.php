@extends('layouts.app')

@section('title', 'Unggah Dokumen Perencanaan B1')
@section('page_title', 'Unggah Dokumen Perencanaan & Laporan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Formulir Arsip Perencanaan Bidang 1</h5>
                    <p class="text-muted small mb-0">Arsipkan dokumen rencana kerja, target RKAT pengumpulan, atau laporan evaluasi.</p>
                </div>
                <a href="{{ route('bidang1.perencanaan.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bidang1.perencanaan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tahun Anggaran / Dokumen <span class="text-danger">*</span></label>
                        <select name="tahun" class="form-select" required>
                            @for($y = date('Y') + 1; $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ old('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Dokumen Perencanaan / Laporan <span class="text-danger">*</span></label>
                        <input type="text" name="judul_dokumen" class="form-control" value="{{ old('judul_dokumen') }}" required placeholder="Contoh: Rencana Kerja dan Anggaran Pengumpulan ZIS 2026">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Target Pengumpulan ZIS (Rp)</label>
                        <input type="number" step="0.01" name="target_pengumpulan" class="form-control" value="{{ old('target_pengumpulan', 0) }}" min="0">
                        <small class="text-muted">Target nominal penerimaan tahunan yang diproyeksikan.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Unggah File Dokumen <span class="text-danger">*</span></label>
                        <input type="file" name="file_dokumen" class="form-control" required accept=".pdf,.doc,.docx,.xls,.xlsx">
                        <small class="text-muted">Format: PDF, Word (doc/docx), Excel (xls/xlsx). Maksimal 15 MB.</small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / Ringkasan Dokumen</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Uraian ringkas sasaran pengumpulan...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.perencanaan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Simpan Dokumen Perencanaan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
