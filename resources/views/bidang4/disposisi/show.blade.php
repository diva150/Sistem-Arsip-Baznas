@extends('layouts.app')

@section('title', 'Detail Arsip Lembar Disposisi - SIAPZ')
@section('page_title', 'Bidang 4: Detail Lembar Disposisi')

@section('content')
@php $disposisiRoute = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi' : 'bidang4.disposisi'; @endphp
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-check-fill me-1"></i> Lembar Disposisi Fisik Pimpinan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $disposisi->perihal }}</h3>
                    <p class="mb-0 text-white-50 small">
                        No. Rujukan: <code class="text-warning">{{ $disposisi->nomor_surat_rujukan }}</code>
                        &bull; Dari: {{ $disposisi->pemberi_disposisi }} &rarr; {{ $disposisi->tujuan_disposisi }}
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route($disposisiRoute . '.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @if(!Auth::user()->hasRole('waka_2'))
                        <a href="{{ route('bidang4.disposisi.item-word', $disposisi->id) }}" class="btn btn-light btn-sm fw-semibold text-primary">
                            <i class="bi bi-file-earmark-word me-1"></i> Unduh Word (.docx)
                        </a>
                    @endif
                    @if(Auth::user()->canEditBidang('4'))
                        <a href="{{ route('bidang4.disposisi.edit', $disposisi->id) }}" class="btn btn-gold btn-sm">
                            <i class="bi bi-pencil me-1"></i> Edit Data
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Informasi Disposisi --}}
        <div class="col-lg-5">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-check text-success me-2"></i>Informasi Lembar Disposisi Fisik
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Nomor Surat Rujukan</small>
                        <h5 class="fw-bold font-monospace text-dark mb-1">{{ $disposisi->nomor_surat_rujukan }}</h5>
                        @if($disposisi->suratMasuk && Auth::user()->canAccessBidang('4'))
                            <a href="{{ route('bidang4.surat-masuk.show', $disposisi->suratMasuk->id) }}" class="small text-primary text-decoration-none">
                                <i class="bi bi-link-45deg"></i> Buka Arsip Surat Masuk Terkait
                            </a>
                        @endif
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Tanggal Disposisi</small>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($disposisi->tanggal_disposisi)->isoFormat('D MMMM Y') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Pemberi Disposisi</small>
                            <span class="badge-selesai">{{ $disposisi->pemberi_disposisi }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Diteruskan Kepada</small>
                        <div class="fw-semibold text-dark">{{ $disposisi->tujuan_disposisi }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Perihal</small>
                        <div class="fw-semibold text-dark">{{ $disposisi->perihal }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Catatan / Instruksi Fisik Pimpinan</small>
                        <div class="p-3 rounded-3 bg-light border text-dark fst-italic">
                            "{{ $disposisi->catatan_instruksi }}"
                        </div>
                    </div>
                    @if($disposisi->link_google_drive)
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold mb-1">Link Google Drive</small>
                        <a href="{{ $disposisi->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-google me-1"></i>Buka Berkas di Google Drive
                        </a>
                    </div>
                    @endif
                    <hr class="my-3">
                    <div class="small text-muted">
                        <i class="bi bi-person-circle me-1"></i>Diarsipkan oleh: <strong>{{ $disposisi->creator?->name ?? 'Amil' }}</strong><br>
                        <i class="bi bi-clock me-1"></i>Waktu arsip: {{ $disposisi->created_at->isoFormat('D MMMM Y, HH:mm') }} WITA
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Scan Lembar Disposisi --}}
        <div class="col-lg-7">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>Scan Lembar Fisik Disposisi
                    </h6>
                    @if($disposisi->file_lembar_disposisi)
                        <a href="{{ route('arsip.file', ['path' => $disposisi->file_lembar_disposisi]) }}" target="_blank" class="btn btn-sm btn-baznas">
                            <i class="bi bi-download me-1"></i> Unduh Lembar
                        </a>
                    @endif
                </div>
                <div class="card-body p-3 text-center">
                    @if($disposisi->file_lembar_disposisi)
                        @php $ext = strtolower(pathinfo($disposisi->file_lembar_disposisi, PATHINFO_EXTENSION)); @endphp
                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                            <img src="{{ route('arsip.file', ['path' => $disposisi->file_lembar_disposisi]) }}" alt="Lembar Disposisi" class="img-fluid rounded border shadow-sm" style="max-height: 600px;">
                        @elseif($ext === 'pdf')
                            <iframe src="{{ route('arsip.file', ['path' => $disposisi->file_lembar_disposisi]) }}" class="w-100 rounded border" style="height: 600px;"></iframe>
                        @else
                            <div class="py-5 text-muted">
                                <i class="bi bi-file-earmark-word fs-1 text-primary d-block mb-2"></i>
                                <a href="{{ route('arsip.file', ['path' => $disposisi->file_lembar_disposisi]) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download me-1"></i> Unduh Lembar Disposisi
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="py-5 text-muted">
                            <i class="bi bi-file-earmark-x fs-2 d-block mb-2 opacity-25"></i>
                            Berkas scan lembar disposisi belum diunggah.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
