@extends('layouts.app')

@section('title', 'Import Arsip Data Master - SIMBAZ')
@section('page_title', 'Import Arsip Data Master Baru')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('bidang2.data-master.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0 text-white"><i class="bi bi-upload me-2"></i>Import Arsip Data Master Baru</h4>
                    <p class="mb-0 text-white-50 small">Kolom tabel akan menyesuaikan secara otomatis dengan baris pertama file Excel</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Panduan --}}
    <div class="hint-box mb-4">
        <i class="bi bi-lightbulb-fill text-warning"></i>
        <div>
            <strong class="d-block mb-2 text-dark">Panduan Import Arsip Data Master:</strong>
            <ul class="mb-0 ps-3 small">
                <li><strong>Nama/Identitas Arsip</strong> adalah kode atau nama arsip Anda (contoh: <code>IZN</code>, <code>KDZ</code>, <code>DATA-MUZAKI-2024</code>). Ini bukan nama kolom.</li>
                <li><strong>Baris pertama</strong> file Excel akan menjadi <strong>nama kolom</strong> tabel secara otomatis.</li>
                <li><strong>Baris kedua dan seterusnya</strong> adalah data yang akan tersimpan.</li>
                <li>Setiap arsip memiliki struktur kolom masing-masing — data tidak akan tercampur dengan arsip lain.</li>
                <li>Format file: <strong>.xlsx</strong> atau <strong>.xls</strong>, maks. 10 MB.</li>
            </ul>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3 small">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-baznas border-0 shadow-sm">
                <div class="card-header py-3 px-4" style="background:#14532D;">
                    <span class="fw-bold text-white"><i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>Form Import Arsip Data Master</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('bidang2.data-master.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nama/Identitas Arsip --}}
                        <div class="mb-4">
                            <label for="nama_tabel" class="form-label fw-semibold">
                                <i class="bi bi-tag-fill text-baznas me-1"></i>
                                Nama / Identitas Arsip <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_tabel" name="nama_tabel"
                                value="{{ old('nama_tabel') }}"
                                class="form-control @error('nama_tabel') is-invalid @enderror"
                                placeholder="Contoh: IZN, KDZ, DATA-MUZAKI-2024"
                                style="text-transform: uppercase; font-family: monospace; font-size: 1rem; letter-spacing: 0.05em;"
                                oninput="this.value = this.value.toUpperCase()">
                            <div class="form-text text-muted small">
                                <i class="bi bi-info-circle me-1"></i>
                                Ini adalah <strong>nama/kode arsip</strong>, bukan nama kolom. Nama kolom otomatis diambil dari baris pertama file Excel.
                            </div>
                            @error('nama_tabel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-semibold">
                                <i class="bi bi-card-text text-muted me-1"></i>
                                Deskripsi (Opsional)
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"
                                class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Contoh: Data IZN tahun 2024 dari Bidang Pengumpulan">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- File Excel --}}
                        <div class="mb-4">
                            <label for="file_excel" class="form-label fw-semibold">
                                <i class="bi bi-file-earmark-excel-fill text-success me-1"></i>
                                File Excel <span class="text-danger">*</span>
                            </label>
                            <input type="file" id="file_excel" name="file_excel"
                                class="form-control @error('file_excel') is-invalid @enderror"
                                accept=".xlsx,.xls">
                            <div class="form-text text-muted small">
                                <i class="bi bi-info-circle me-1"></i>
                                Format: <strong>.xlsx</strong> atau <strong>.xls</strong> &bull; Maks. 10 MB &bull;
                                Baris pertama = header kolom, baris berikutnya = data.
                            </div>
                            @error('file_excel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Contoh Visualisasi --}}
                        <div class="p-3 rounded mb-4" style="background: #F3F8F4; border: 1px dashed #14532D;">
                            <div class="small fw-semibold text-muted mb-2"><i class="bi bi-eye me-1"></i>Contoh Struktur File Excel:</div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0" style="font-size: 0.8rem; font-family: monospace;">
                                    <thead style="background:#14532D; color: white;">
                                        <tr><th>NO_IZN</th><th>NAMA</th><th>ALAMAT</th><th>JUMLAH</th></tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-muted"><td>001</td><td>Ahmad</td><td>Kel. Paguyaman</td><td>500000</td></tr>
                                        <tr class="text-muted" style="background:#F3F8F4;"><td>002</td><td>Siti</td><td>Kel. Dulalowo</td><td>750000</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="small text-muted mt-2">
                                ↑ Jika Anda mengimport file ini dengan nama arsip <code>IZN</code>,
                                tabel akan bernama <strong>IZN</strong> dengan kolom <strong>NO_IZN, NAMA, ALAMAT, JUMLAH</strong>.
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-baznas px-5">
                                <i class="bi bi-upload me-2"></i> Import Sekarang
                            </button>
                            <a href="{{ route('bidang2.data-master.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
