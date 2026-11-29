@extends('layouts.app')

@section('title', 'Detail Arsip Surat Keluar - SIAPZ')
@section('page_title', 'Bidang 4: Detail Surat Keluar')

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-envelope-arrow-up-fill me-1"></i> Arsip Surat Keluar
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $surat_keluar->perihal }}</h3>
                    <p class="mb-0 text-white-50 small">
                        No: <code class="text-warning">{{ $surat_keluar->nomor_surat }}</code>
                        &bull; Kepada: {{ $surat_keluar->tujuan }}
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang4.surat-keluar.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('bidang4.surat-keluar.item-word', $surat_keluar->id) }}" class="btn btn-light btn-sm fw-semibold text-primary">
                        <i class="bi bi-file-earmark-word me-1"></i> Unduh Word (.docx)
                    </a>
                    @if(Auth::user()->canEditBidang('4'))
                        <a href="{{ route('bidang4.surat-keluar.edit', $surat_keluar->id) }}" class="btn btn-gold btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit Data
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Informasi Arsip --}}
        <div class="col-lg-5">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-success me-2"></i>Informasi Arsip Surat Keluar
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Nomor Surat Keluar Resmi</small>
                        <h5 class="fw-bold font-monospace text-dark mb-0">{{ $surat_keluar->nomor_surat }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Tujuan / Penerima Surat</small>
                        <div class="fw-semibold text-dark fs-6">{{ $surat_keluar->tujuan }}</div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Tanggal Surat</small>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($surat_keluar->tanggal_surat)->isoFormat('D MMMM Y') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Kategori</small>
                            <span class="badge-info-custom">{{ $surat_keluar->kategori_surat ?? 'Dinas' }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Perihal</small>
                        <div class="p-3 rounded-3 bg-light border text-dark">{{ $surat_keluar->perihal }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Lokasi Fisik Lembar Arsip</small>
                        <div class="fw-bold" style="color: #164D3A;">
                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $surat_keluar->lokasi_fisik_berkas ?? 'Lemari Arsip Utama' }}
                        </div>
                    </div>
                    @if($surat_keluar->link_google_drive)
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold mb-1">Link Google Drive</small>
                        <a href="{{ $surat_keluar->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-google me-1"></i>Buka Berkas di Google Drive
                        </a>
                    </div>
                    @endif
                    @if($surat_keluar->keterangan)
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Catatan Tambahan</small>
                        <div class="small text-muted">{{ $surat_keluar->keterangan }}</div>
                    </div>
                    @endif
                    <hr class="my-3">
                    <div class="small text-muted">
                        <i class="bi bi-person-circle me-1"></i>Diarsipkan oleh: <strong>{{ $surat_keluar->creator?->name ?? 'Amil' }}</strong><br>
                        <i class="bi bi-clock me-1"></i>Waktu arsip: {{ $surat_keluar->created_at->isoFormat('D MMMM Y, HH:mm') }} WITA
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Pratinjau Berkas --}}
        <div class="col-lg-7">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>Pratinjau Berkas Digital
                    </h6>
                    @if($surat_keluar->file_surat)
                        <a href="{{ route('arsip.file', ['path' => $surat_keluar->file_surat]) }}" target="_blank" class="btn btn-sm btn-baznas">
                            <i class="bi bi-download me-1"></i> Unduh Berkas
                        </a>
                    @endif
                </div>
                <div class="card-body p-3 text-center">
                    @if($surat_keluar->file_surat)
                        @php $ext = strtolower(pathinfo($surat_keluar->file_surat, PATHINFO_EXTENSION)); @endphp
                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                            <img src="{{ route('arsip.file', ['path' => $surat_keluar->file_surat]) }}" alt="Surat Keluar" class="img-fluid rounded border shadow-sm" style="max-height: 600px;">
                        @elseif($ext === 'pdf')
                            <iframe src="{{ route('arsip.file', ['path' => $surat_keluar->file_surat]) }}" class="w-100 rounded border" style="height: 600px;"></iframe>
                        @else
                            <div class="py-5 text-muted">
                                <i class="bi bi-file-earmark-word fs-1 text-primary d-block mb-2"></i>
                                Dokumen berformat <strong>.{{ $ext }}</strong><br>
                                <a href="{{ route('arsip.file', ['path' => $surat_keluar->file_surat]) }}" class="btn btn-outline-primary btn-sm mt-3">
                                    <i class="bi bi-download me-1"></i> Unduh untuk Membuka
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="py-5 text-muted">
                            <i class="bi bi-file-earmark-x fs-2 d-block mb-2 opacity-25"></i>
                            Berkas dokumen belum diunggah.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
