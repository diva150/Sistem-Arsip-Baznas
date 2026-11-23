@extends('layouts.app')

@section('title', 'Edit Metadata Arsip: ' . $arsip->nama_tabel . ' - SIMBAZ')
@section('page_title', 'Edit Metadata Arsip Data Master')

@section('content')
<div class="container-fluid px-0">

    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('bidang2.data-master.show', $arsip) }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <div class="badge bg-warning text-dark mb-1 px-3 py-1 fw-bold" style="font-family: monospace;">
                        {{ $arsip->nama_tabel }}
                    </div>
                    <h4 class="fw-bold mb-0 text-white">Edit Metadata Arsip Data Master</h4>
                    <p class="mb-0 text-white-50 small">Hanya nama identitas dan deskripsi yang dapat diubah. Kolom dan data tidak berubah.</p>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            @foreach($errors->all() as $e){{ $e }}<br>@endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-baznas border-0 shadow-sm">
                <div class="card-header py-3 px-4" style="background:#14532D;">
                    <span class="fw-bold text-white"><i class="bi bi-pencil-square me-2"></i>Form Edit Metadata</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('bidang2.data-master.update', $arsip) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="mb-4">
                            <label for="nama_tabel" class="form-label fw-semibold">
                                <i class="bi bi-tag-fill text-baznas me-1"></i>
                                Nama / Identitas Arsip <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_tabel" name="nama_tabel"
                                value="{{ old('nama_tabel', $arsip->nama_tabel) }}"
                                class="form-control @error('nama_tabel') is-invalid @enderror"
                                style="text-transform: uppercase; font-family: monospace; font-size: 1rem;"
                                oninput="this.value = this.value.toUpperCase()">
                            <div class="form-text text-muted small">
                                <i class="bi bi-info-circle me-1"></i>Ini adalah kode/identitas arsip, bukan nama kolom.
                            </div>
                            @error('nama_tabel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-semibold">
                                <i class="bi bi-card-text text-muted me-1"></i> Deskripsi (Opsional)
                            </label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"
                                class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $arsip->deskripsi) }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Info Kolom (read-only) --}}
                        <div class="p-3 rounded mb-4" style="background: #F3F8F4; border: 1px solid #dee2e6;">
                            <div class="small fw-semibold text-muted mb-2">
                                <i class="bi bi-lock-fill me-1"></i> Kolom Arsip (tidak dapat diubah):
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($arsip->kolom ?? [] as $k)
                                    <span class="badge" style="background:#14532D; font-family: monospace;">{{ $k }}</span>
                                @endforeach
                            </div>
                            <div class="small text-muted mt-2">
                                Untuk mengubah kolom, hapus arsip ini dan import ulang dengan file Excel baru.
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-baznas px-5">
                                <i class="bi bi-save-fill me-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('bidang2.data-master.show', $arsip) }}" class="btn btn-outline-secondary">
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
