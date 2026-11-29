@extends('layouts.app')

@section('title', 'Rincian Dokumen Administrasi')
@section('page_title', 'Bidang 4: Rincian Dokumen Administrasi')

@section('content')
<div class="container-fluid px-0">
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold">
                    <i class="bi bi-folder-check me-1"></i>{{ strtoupper(str_replace('_', ' ', $dokumen->kategori_dokumen)) }}
                </div>
                <h3 class="fw-bold mb-1 text-white">{{ $dokumen->judul_dokumen }}</h3>
                <p class="mb-0 text-white-50 small">Nomor Dokumen: <code class="text-warning">{{ $dokumen->nomor_dokumen ?: '-' }}</code></p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('bidang4.dokumen.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
                <a href="{{ route('bidang4.dokumen.item-word', $dokumen) }}" class="btn btn-light btn-sm fw-semibold text-primary">
                    <i class="bi bi-file-earmark-word me-1"></i>Unduh Word (.docx)
                </a>
                @if(Auth::user()->canEditBidang('4'))
                    <a href="{{ route('bidang4.dokumen.edit', $dokumen) }}" class="btn btn-gold btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="card card-custom border-0 shadow-sm">
        <div class="card-body p-4">
            <table class="table table-bordered align-middle mb-0">
                <tr><th class="bg-light" style="width:240px;">Kategori Dokumen</th><td>{{ strtoupper(str_replace('_', ' ', $dokumen->kategori_dokumen)) }}</td></tr>
                <tr><th class="bg-light">Judul Dokumen</th><td class="fw-bold">{{ $dokumen->judul_dokumen }}</td></tr>
                <tr><th class="bg-light">Nomor Dokumen</th><td>{{ $dokumen->nomor_dokumen ?: '-' }}</td></tr>
                <tr><th class="bg-light">Tanggal Dokumen</th><td>{{ $dokumen->tanggal_dokumen?->isoFormat('D MMMM Y') ?? '-' }}</td></tr>
                <tr><th class="bg-light">Tahun</th><td>{{ $dokumen->tahun }}</td></tr>
                <tr><th class="bg-light">Deskripsi / Keterangan</th><td>{{ $dokumen->deskripsi ?: '-' }}</td></tr>
                <tr>
                    <th class="bg-light">Berkas Terunggah</th>
                    <td>
                        @if($dokumen->file_dokumen)
                            <a href="{{ route('arsip.file', ['path' => $dokumen->file_dokumen]) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i>Buka / Unduh Berkas
                            </a>
                        @else
                            <span class="text-muted">Tidak ada berkas fisik</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="bg-light">Link Google Drive</th>
                    <td>
                        @if($dokumen->link_google_drive)
                            <a href="{{ $dokumen->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-google me-1"></i>Buka Google Drive
                            </a>
                            <small class="text-muted ms-2 text-break">{{ $dokumen->link_google_drive }}</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                <tr><th class="bg-light">Diarsipkan Oleh</th><td>{{ $dokumen->creator->name ?? 'Admin' }} ({{ $dokumen->created_at?->isoFormat('D MMM Y, HH:mm') }})</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
