@extends('layouts.app')

@section('title', 'Detail Arsip Pendistribusian')
@section('page_title', 'Detail Penyaluran ZIS: ' . $arsip->nomor_arsip)

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-box-arrow-up me-1"></i>
                        Proposal {{ strtoupper($arsip->status_proposal) }} &bull; {{ strtoupper(str_replace('_', ' ', $arsip->sub_kategori)) }}
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $arsip->nama_kegiatan }}</h3>
                    <p class="mb-0 text-white-50 small">No. Arsip: <code class="text-warning">{{ $arsip->nomor_arsip }}</code></p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang2.pendistribusian.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @if(auth()->user()->canEditBidang('2'))
                        <a href="{{ route('bidang2.pendistribusian.edit', $arsip) }}" class="btn btn-gold btn-sm">
                            <i class="bi bi-pencil-square me-1"></i> Edit Arsip
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Detail Data --}}
        <div class="col-lg-6">
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-success me-2"></i>Detail Penyaluran
                    </h6>
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 185px; vertical-align: middle;">Tanggal Penyaluran</td>
                            <td class="fw-bold text-dark">{{ $arsip->tanggal_penyaluran?->isoFormat('dddd, D MMMM Y') ?? 'Belum selesai' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Asnaf Penerima</td>
                            <td><span class="badge-selesai">{{ ucfirst($arsip->asnaf) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Tingkat Desil</td>
                            <td>{{ $arsip->desil ? 'Desil '.$arsip->desil : 'Belum diketahui' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Nama Penerima/Kelompok</td>
                            <td class="fw-bold">{{ $arsip->nama_penerima_kelompok }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Jumlah Mustahik</td>
                            <td class="fw-bold">{{ $arsip->jumlah_kk_jiwa }} KK / Jiwa</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Lokasi / Alamat</td>
                            <td>{{ $arsip->lokasi_kegiatan ?: '-' }}
                                @if($arsip->alamat) <small class="text-muted">({{ $arsip->alamat }})</small> @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Sumber Program</td>
                            <td><span class="badge bg-light text-dark border">{{ strtoupper($arsip->sumber_dana) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Alokasi RKAT B3</td>
                            <td><code>{{ strtoupper($arsip->program_rkat) }}</code></td>
                        </tr>
                    </table>
                </div>
            </div>

            @if($arsip->sub_kategori === 'kemanusiaan_bencana')
            <div class="card card-custom border-0 shadow-sm" style="border-left: 4px solid #EF4444 !important;">
                <div class="card-body p-3">
                    <small class="text-danger fw-bold d-block mb-1">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Informasi Bencana:
                    </small>
                    <div class="fw-semibold mt-1">Nama Bencana: {{ $arsip->nama_bencana ?: ($arsip->jenisBencana?->name ?? '-') }}</div>
                    <div class="small text-muted">Tanggal Laporan Kejadian: {{ optional($arsip->tanggal_laporan_kejadian)->format('d/m/Y') ?: '-' }}</div>
                    <div class="small text-muted mt-1">{{ $arsip->deskripsi_kejadian }}</div>
                </div>
            </div>
            @elseif($arsip->sub_kategori === 'paket_logistik')
            <div class="card card-custom border-0 shadow-sm" style="border-left: 4px solid #164D3A !important;">
                <div class="card-body p-3">
                    <small class="fw-bold d-block mb-1" style="color:#164D3A;"><i class="bi bi-box-seam-fill me-1"></i>Informasi Paket Logistik:</small>
                    <div class="fw-semibold mt-1">Program: {{ $arsip->program_manual ?: $arsip->nama_kegiatan }}</div>
                    <div class="small text-muted">Keterangan Proposal: {{ $arsip->asal_proposal ?: '-' }}</div>
                </div>
            </div>
            @endif
        </div>

        {{-- Kolom Kanan: Anggaran & Dokumen --}}
        <div class="col-lg-6">
            {{-- Rincian Anggaran --}}
            <div class="card card-custom border-0 shadow-sm mb-4" style="border-left: 4px solid #EF4444 !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-currency-dollar text-danger me-2"></i>
                        {{ $arsip->status_proposal === 'selesai' ? 'Realisasi Anggaran Tuntas' : 'Estimasi Anggaran Proposal' }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Anggaran per KK / Paket</span>
                        <span class="fw-semibold">Rp {{ number_format($arsip->anggaran_satuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Jumlah Paket / Satuan</span>
                        <span class="fw-semibold">{{ $arsip->jumlah_paket_kk }} Paket</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3 mt-1">
                        <span class="fw-bold text-dark">Total Anggaran Penyaluran</span>
                        <span class="fw-bold fs-4 text-danger">Rp {{ number_format($arsip->total_anggaran, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Dokumen BAST & LPJ --}}
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-check-fill text-primary me-2"></i>Dokumen BAST & LPJ
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded border mb-2">
                        <div>
                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5 me-2 align-middle"></i>
                            <span class="fw-semibold small">Berita Acara Serah Terima (BAST)</span>
                        </div>
                        @if($arsip->file_bast)
                            <a href="{{ route('arsip.file', ['path' => $arsip->file_bast]) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-download me-1"></i>Unduh BAST
                            </a>
                        @else
                            <span class="text-muted small"><i class="bi bi-dash-circle me-1"></i>Belum diunggah</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded border">
                        <div>
                            <i class="bi bi-file-earmark-text-fill text-primary fs-5 me-2 align-middle"></i>
                            <span class="fw-semibold small">Laporan Pertanggungjawaban (LPJ)</span>
                        </div>
                        @if($arsip->file_lpj)
                            <a href="{{ route('arsip.file', ['path' => $arsip->file_lpj]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i>Unduh LPJ
                            </a>
                        @else
                            <span class="text-muted small"><i class="bi bi-dash-circle me-1"></i>Belum diunggah</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Lampiran Foto Kegiatan --}}
            @if($arsip->lampiranFiles->isNotEmpty())
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-images text-warning me-2"></i>Lampiran Foto/Berkas ({{ $arsip->lampiranFiles->count() }})
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        @foreach($arsip->lampiranFiles as $file)
                        <div class="col-6 col-md-4">
                            <div class="card h-100 border shadow-sm overflow-hidden">
                                @php $isImg = str_starts_with($file->mime_type, 'image/'); @endphp
                                @if($isImg)
                                    <a href="{{ route('arsip.file', ['path' => $file->file_path]) }}" target="_blank">
                                        <img src="{{ route('arsip.file', ['path' => $file->file_path]) }}" class="card-img-top" style="height: 110px; object-fit: cover;" alt="{{ $file->file_name }}">
                                    </a>
                                @else
                                    <div class="p-3 text-center bg-light" style="height: 110px; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-file-earmark-pdf fs-1 text-danger"></i>
                                    </div>
                                @endif
                                <div class="card-body p-2 text-center">
                                    <small class="fw-semibold text-truncate d-block" title="{{ $file->file_name }}">{{ $file->file_title ?: $file->file_name }}</small>
                                    <a href="{{ route('arsip.file', ['path' => $file->file_path]) }}" target="_blank" class="btn btn-sm btn-link p-0 small text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
