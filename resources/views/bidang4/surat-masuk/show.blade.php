@extends('layouts.app')

@section('title', 'Detail Arsip Surat Masuk - SIAPZ')
@section('page_title', 'Bidang 4: Detail Surat Masuk')

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-envelope-arrow-down-fill me-1"></i> Arsip Surat Masuk
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $surat_masuk->perihal }}</h3>
                    <p class="mb-0 text-white-50 small">
                        No: <code class="text-warning">{{ $surat_masuk->nomor_surat }}</code>
                        &bull; Dari: {{ $surat_masuk->pengirim }}
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang4.surat-masuk.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('bidang4.surat-masuk.item-word', $surat_masuk->id) }}" class="btn btn-light btn-sm fw-semibold text-primary">
                        <i class="bi bi-file-earmark-word me-1"></i> Unduh Word (.docx)
                    </a>
                    @if(Auth::user()->canEditBidang('4'))
                        <a href="{{ route('bidang4.disposisi.create', ['surat_masuk_id' => $surat_masuk->id]) }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-file-earmark-check me-1"></i> Tambah Disposisi
                        </a>
                        <a href="{{ route('bidang4.surat-masuk.edit', $surat_masuk->id) }}" class="btn btn-gold btn-sm">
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
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-success me-2"></i>Informasi Arsip Surat
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Nomor Surat Asal</small>
                        <h5 class="fw-bold font-monospace text-dark mb-0">{{ $surat_masuk->nomor_surat }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Pengirim / Asal Surat</small>
                        <div class="fw-semibold text-dark fs-6">{{ $surat_masuk->pengirim }}</div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Tanggal Surat</small>
                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($surat_masuk->tanggal_surat)->isoFormat('D MMMM Y') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block fw-semibold">Tanggal Diterima</small>
                            <div class="fw-semibold text-success">{{ \Carbon\Carbon::parse($surat_masuk->tanggal_diterima)->isoFormat('D MMMM Y') }}</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Kategori Surat</small>
                        <span class="badge-info-custom">{{ $surat_masuk->kategori_surat ?? 'Umum' }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Perihal</small>
                        <div class="p-3 rounded-3 bg-light border text-dark">{{ $surat_masuk->perihal }}</div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Lokasi Penyimpanan Berkas Fisik</small>
                        <div class="fw-bold" style="color: #164D3A;">
                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $surat_masuk->lokasi_fisik_berkas ?? 'Lemari Arsip Utama' }}
                        </div>
                    </div>
                    @if($surat_masuk->link_google_drive)
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold mb-1">Link Google Drive</small>
                        <a href="{{ $surat_masuk->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-google me-1"></i>Buka Berkas di Google Drive
                        </a>
                    </div>
                    @endif
                    @if($surat_masuk->keterangan)
                    <div class="mb-3">
                        <small class="text-muted d-block fw-semibold">Catatan Tambahan</small>
                        <div class="small text-muted">{{ $surat_masuk->keterangan }}</div>
                    </div>
                    @endif
                    <hr class="my-3">
                    <div class="small text-muted">
                        <i class="bi bi-person-circle me-1"></i>Diarsipkan oleh: <strong>{{ $surat_masuk->creator?->name ?? 'Amil' }}</strong><br>
                        <i class="bi bi-clock me-1"></i>Waktu arsip: {{ $surat_masuk->created_at->isoFormat('D MMMM Y, HH:mm') }} WITA
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Disposisi & Pratinjau Berkas --}}
        <div class="col-lg-7">
            {{-- Disposisi Fisik Terkait --}}
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-check text-warning me-2"></i>Lembar Disposisi Fisik Pimpinan
                        <span class="badge ms-1" style="background-color: #FEF3C7; color: #92400E; border: 1px solid #FCD34D;">{{ $surat_masuk->disposisi->count() }}</span>
                    </h6>
                </div>
                <div class="card-body p-3">
                    @forelse($surat_masuk->disposisi as $d)
                        <div class="p-3 mb-2 rounded-3 border" style="background-color: #FAFAFA;">
                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark mb-1">
                                        <i class="bi bi-arrow-right-short text-success"></i>
                                        {{ $d->pemberi_disposisi }} <i class="bi bi-arrow-right mx-1 text-muted"></i> {{ $d->tujuan_disposisi }}
                                    </div>
                                    <div class="small text-muted mb-1">
                                        <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($d->tanggal_disposisi)->isoFormat('D MMM Y') }}
                                    </div>
                                    <div class="small text-dark fst-italic p-2 rounded bg-light border">
                                        "{{ $d->catatan_instruksi }}"
                                    </div>
                                </div>
                                @if($d->file_lembar_disposisi)
                                    <a href="{{ route('arsip.file', ['path' => $d->file_lembar_disposisi]) }}" target="_blank" class="btn btn-sm btn-outline-warning flex-shrink-0">
                                        <i class="bi bi-eye me-1"></i>Scan
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted small py-4">
                            <i class="bi bi-file-earmark-x fs-2 d-block mb-2 opacity-25"></i>
                            Belum ada lembar disposisi fisik yang diarsipkan untuk surat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pratinjau Berkas Digital --}}
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>Pratinjau Berkas Digital
                    </h6>
                    @if($surat_masuk->file_surat)
                        <a href="{{ route('arsip.file', ['path' => $surat_masuk->file_surat]) }}" target="_blank" class="btn btn-sm btn-baznas">
                            <i class="bi bi-download me-1"></i> Unduh Berkas
                        </a>
                    @endif
                </div>
                <div class="card-body p-3 text-center">
                    @if($surat_masuk->file_surat)
                        @php $ext = strtolower(pathinfo($surat_masuk->file_surat, PATHINFO_EXTENSION)); @endphp
                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                            <img src="{{ route('arsip.file', ['path' => $surat_masuk->file_surat]) }}" alt="Surat Masuk" class="img-fluid rounded border shadow-sm" style="max-height: 560px;">
                        @elseif($ext === 'pdf')
                            <iframe src="{{ route('arsip.file', ['path' => $surat_masuk->file_surat]) }}" class="w-100 rounded border" style="height: 560px;"></iframe>
                        @else
                            <div class="py-5 text-muted">
                                <i class="bi bi-file-earmark-word fs-1 text-primary d-block mb-2"></i>
                                Dokumen berformat <strong>.{{ $ext }}</strong><br>
                                <a href="{{ route('arsip.file', ['path' => $surat_masuk->file_surat]) }}" class="btn btn-outline-primary btn-sm mt-3">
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
