@extends('layouts.app')

@section('title', 'Detail Arsip Penerimaan')
@section('page_title', 'Detail Arsip Penerimaan ZIS')

@section('content')
<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="card page-header-card border-0 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-receipt-cutoff me-1"></i> Arsip Penerimaan ZIS
                    </div>
                    <h3 class="fw-bold mb-1 text-white">No. Bukti: {{ $penerimaan->nomor_bukti }}</h3>
                    <p class="mb-0 text-white-50 small">
                        {{ $penerimaan->tanggal_penerimaan->isoFormat('dddd, D MMMM Y') }}
                        &bull; Dicatat oleh: {{ $penerimaan->creator?->name ?? 'Amil BAZNAS' }}
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang1.penerimaan.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.penerimaan.edit', $penerimaan) }}" class="btn btn-gold btn-sm">
                            <i class="bi bi-pencil-square me-1"></i> Edit Arsip
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Rincian Data --}}
        <div class="col-lg-6">
            <div class="card card-custom border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-info-circle-fill text-success me-2"></i>Detail Arsip Penerimaan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-4">
                        <tr>
                            <td class="text-muted" style="width: 180px; vertical-align: middle;">Nomor Bukti</td>
                            <td class="fw-bold"><code class="fs-6">{{ $penerimaan->nomor_bukti }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Tanggal Penerimaan</td>
                            <td class="fw-bold text-dark">{{ $penerimaan->tanggal_penerimaan->isoFormat('dddd, D MMMM Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Jumlah Muzaki</td>
                            <td class="fw-bold">{{ $penerimaan->jumlah_muzaki }} Jiwa/Orang</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Dicatat Oleh</td>
                            <td>{{ $penerimaan->creator?->name ?? 'Amil BAZNAS' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted" style="vertical-align: middle;">Waktu Pencatatan</td>
                            <td class="text-muted">{{ $penerimaan->created_at->format('d/m/Y H:i') }} WITA</td>
                        </tr>
                    </table>

                    @if($penerimaan->keterangan)
                    <div class="p-3 rounded-3 border" style="background-color: #F8FAFC;">
                        <small class="text-muted d-block fw-semibold mb-1">
                            <i class="bi bi-chat-square-text me-1 text-muted"></i>Keterangan / Uraian:
                        </small>
                        <p class="mb-0 text-dark" style="line-height: 1.6;">{{ $penerimaan->keterangan }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Finansial --}}
        <div class="col-lg-6">
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-cash-stack text-success me-2"></i>Rincian Finansial Penerimaan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Zakat Maal / Profesi</span>
                        <span class="fw-bold text-success fs-6">Rp {{ number_format($penerimaan->jumlah_zakat, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Infak / Sedekah</span>
                        <span class="fw-bold text-primary fs-6">Rp {{ number_format($penerimaan->jumlah_infak, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-secondary">Infak Terikat Khusus</span>
                        <span class="fw-bold text-warning fs-6">Rp {{ number_format($penerimaan->jumlah_infak_terikat, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3 mt-1">
                        <span class="fw-bold text-dark fs-5">Total Penerimaan</span>
                        <span class="fw-bold fs-4" style="color: #164D3A;">Rp {{ number_format($penerimaan->total_penerimaan, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Berkas Dokumen Digital --}}
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Berkas Dokumen Digital
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if($penerimaan->file_bukti)
                        @php
                            $ext = strtolower(pathinfo($penerimaan->file_bukti, PATHINFO_EXTENSION));
                            $filePath = route('arsip.file', ['path' => $penerimaan->file_bukti]);
                        @endphp
                        <div class="p-3 bg-light rounded-3 border mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <i class="bi bi-file-earmark-check-fill text-success fs-4 me-2 align-middle"></i>
                                <span class="fw-semibold text-dark">{{ basename($penerimaan->file_bukti) }}</span>
                                <span class="badge bg-secondary ms-2">{{ strtoupper($ext) }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ $filePath }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                </a>
                                <a href="{{ $filePath }}" download class="btn btn-sm btn-baznas">
                                    <i class="bi bi-download me-1"></i>Unduh
                                </a>
                            </div>
                        </div>
                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                            <div class="text-center p-3 bg-white rounded border">
                                <img src="{{ $filePath }}" class="img-fluid rounded shadow-sm" style="max-height: 420px;" alt="Bukti Penerimaan">
                            </div>
                        @elseif($ext === 'pdf')
                            <div class="border rounded shadow-sm" style="height: 480px;">
                                <iframe src="{{ $filePath }}#toolbar=1" class="w-100 h-100 rounded" allowfullscreen></iframe>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-2 opacity-25"></i>
                            Tidak ada berkas bukti digital yang diunggah untuk arsip ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
