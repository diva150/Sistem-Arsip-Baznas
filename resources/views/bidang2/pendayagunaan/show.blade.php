@extends('layouts.app')

@section('title', 'Detail Arsip Pendayagunaan')
@section('page_title', 'Detail Pendayagunaan: ' . $arsip->nomor_arsip)

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        Proposal {{ strtoupper($arsip->status_proposal) }} &bull; {{ strtoupper(str_replace('_', ' ', $arsip->sub_kategori)) }}
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $arsip->nama_program }}</h3>
                    <p class="mb-0 text-white-50 small">No. Arsip: <code class="text-warning">{{ $arsip->nomor_arsip }}</code></p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang2.pendayagunaan.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @if(auth()->user()->canEditBidang('2'))
                        <a href="{{ route('bidang2.pendayagunaan.edit', $arsip) }}" class="btn btn-gold btn-sm">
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
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-success me-2"></i>Detail Pendayagunaan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 185px; vertical-align: middle;">Program / Usaha</td>
                            <td class="fw-bold text-dark">{{ $arsip->jenisProgram?->name ?? $arsip->nama_program }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Nama Mustahik/Lembaga</td>
                            <td class="fw-bold text-primary">{{ $arsip->nama_mustahik_lembaga }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">NIK KTP</td>
                            <td>{{ $arsip->nik ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Kontak Telepon</td>
                            <td>{{ $arsip->telepon ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Jenis Bantuan</td>
                            <td><span class="badge bg-secondary-subtle text-secondary border">{{ $arsip->jenis_bantuan }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Asnaf Penerima</td>
                            <td><span class="badge-selesai">{{ ucfirst($arsip->asnaf) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Tanggal Penyerahan</td>
                            <td class="fw-bold">{{ $arsip->tanggal_penyerahan?->isoFormat('dddd, D MMMM Y') ?? 'Belum selesai' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Lokasi / Alamat</td>
                            <td>{{ $arsip->lokasi ?: '-' }}
                                @if($arsip->alamat) <small class="text-muted">({{ $arsip->alamat }})</small> @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Nominal & Dokumen --}}
        <div class="col-lg-6">
            {{-- Nominal Bantuan --}}
            <div class="card card-custom border-0 shadow-sm mb-4" style="border-left: 4px solid #10B981 !important;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-currency-dollar text-success me-2"></i>
                        {{ $arsip->status_proposal === 'selesai' ? 'Realisasi Bantuan Pendayagunaan' : 'Estimasi Bantuan Pendayagunaan' }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Nilai Bantuan / Aset</span>
                        <span class="fw-bold text-success fs-4">Rp {{ number_format($arsip->nominal_bantuan, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Jumlah Penerima</span>
                        <span class="fw-semibold">{{ $arsip->jumlah_penerima }} Mustahik/Orang</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <span class="small text-muted">Alokasi RKAT B3</span>
                        <span class="badge bg-light text-dark border"><code>{{ strtoupper($arsip->program_rkat) }}</code></span>
                    </div>
                </div>
            </div>

            {{-- Foto Usaha --}}
            @if($arsip->file_foto_usaha)
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-camera-fill text-warning me-2"></i>Foto Tempat Usaha / Ternak
                    </h6>
                </div>
                <div class="card-body p-3 text-center">
                    <img src="{{ route('arsip.file', ['path' => $arsip->file_foto_usaha]) }}" class="img-fluid rounded shadow-sm" style="max-height: 280px; object-fit: contain;" alt="Foto Usaha">
                </div>
            </div>
            @endif

            {{-- Dokumen Pendukung --}}
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-check-fill text-primary me-2"></i>Dokumen Berita Acara & Legalitas
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded border">
                        <div>
                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5 me-2 align-middle"></i>
                            <span class="fw-semibold small">{{ $arsip->file_dokumen ? basename($arsip->file_dokumen) : 'Berkas Pendukung / BAST' }}</span>
                        </div>
                        @if($arsip->file_dokumen)
                            <a href="{{ route('arsip.file', ['path' => $arsip->file_dokumen]) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-download me-1"></i>Unduh
                            </a>
                        @else
                            <span class="text-muted small"><i class="bi bi-dash-circle me-1"></i>Belum diunggah</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Lampiran Foto --}}
            @if($arsip->lampiranFiles->isNotEmpty())
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-images text-warning me-2"></i>Lampiran ({{ $arsip->lampiranFiles->count() }} Berkas)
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
                                        <img src="{{ route('arsip.file', ['path' => $file->file_path]) }}" class="card-img-top" style="height: 100px; object-fit: cover;" alt="{{ $file->file_name }}">
                                    </a>
                                @else
                                    <div class="p-3 text-center bg-light" style="height: 100px; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-file-earmark-pdf fs-2 text-danger"></i>
                                    </div>
                                @endif
                                <div class="card-body p-2 text-center">
                                    <small class="fw-semibold text-truncate d-block" title="{{ $file->file_name }}">{{ $file->file_name }}</small>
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
