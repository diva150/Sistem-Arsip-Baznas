@extends('layouts.app')

@section('title', 'Edit Dokumen Perencanaan B1')
@section('page_title', 'Edit Dokumen Perencanaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Edit Arsip Dokumen Perencanaan</h5>
                    <p class="text-muted small mb-0">Perbarui metadata dokumen atau ganti lampiran berkas.</p>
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

            <form action="{{ route('bidang1.perencanaan.update', $perencanaan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tahun Anggaran / Dokumen <span class="text-danger">*</span></label>
                        <select name="tahun" class="form-select" required>
                            @for($y = date('Y') + 1; $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ old('tahun', $perencanaan->tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Dokumen Perencanaan / Laporan <span class="text-danger">*</span></label>
                        <input type="text" name="judul_dokumen" class="form-control" value="{{ old('judul_dokumen', $perencanaan->judul_dokumen) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Target Pengumpulan ZIS (Rp)</label>
                        <input type="number" step="0.01" name="target_pengumpulan" class="form-control" value="{{ old('target_pengumpulan', $perencanaan->target_pengumpulan) }}" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ganti File Dokumen (Kosongkan jika tidak diganti)</label>
                        @if($perencanaan->file_dokumen)
                            <div class="mb-1">
                                <a href="{{ route('arsip.file', ['path' => $perencanaan->file_dokumen]) }}" target="_blank" class="small text-success">
                                    <i class="bi bi-file-earmark-check"></i> File tersimpan saat ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / Ringkasan Dokumen</label>
                        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $perencanaan->keterangan) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.perencanaan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Perbarui Dokumen</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
