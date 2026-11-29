@extends('layouts.app')

@section('title', 'Integrasi Data Pengumpulan - SIAPZ')
@section('page_title', 'Pelaporan & Perencanaan: Data Pengumpulan Terpadu')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-diagram-3-fill me-1"></i> Konsolidasi Pengumpulan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Integrasi Data Pengumpulan & Verifikasi</h3>
                    <p class="mb-0 text-white-50 small">Rekonsiliasi otomatis seluruh transaksi dari arsip penerimaan, potongan OPD, zakat fitrah, dan direktori muzaki.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a class="btn btn-gold btn-sm shadow-sm" href="{{ route('bidang1.pelaporan-pengumpulan.index', array_merge(request()->query(), ['export' => 1])) }}">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Integrasi Data Pengumpulan:</strong>
            <span>Halaman ini menggabungkan seluruh catatan transaksi pengumpulan ZIS dari berbagai kanal (penerimaan kas, payroll OPD, zakat fitrah, dan muzaki). Amil dapat melakukan verifikasi, memeriksa kelengkapan lampiran bukti bayar, dan meninjau rekam riwayat status konfirmasi setiap transaksi.</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form class="row g-2 align-items-center" method="GET">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Nama, nomor bukti, rincian...">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Jenis Data</label>
                    <select class="form-select" name="jenis">
                        <option value="">Semua Jenis Data</option>
                        @foreach(['penerimaan'=>'Penerimaan bulanan','opd'=>'Potongan OPD','fitrah'=>'Zakat fitrah','muzaki'=>'Data muzaki'] as $key=>$label)
                            <option value="{{ $key }}" @selected(request('jenis')===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tipe Muzaki</label>
                    <select class="form-select" name="subjenis">
                        <option value="">Semua Tipe</option>
                        @foreach(['individu'=>'Individu','opd'=>'OPD','korporasi'=>'Korporasi'] as $key=>$label)
                            <option value="{{ $key }}" @selected(request('subjenis')===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status Konfirmasi</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        @foreach(['belum_dikonfirmasi'=>'Belum Dikonfirmasi','dalam_proses'=>'Dalam Proses','terkonfirmasi'=>'Terkonfirmasi','perlu_perbaikan'=>'Perlu Perbaikan'] as $key=>$label)
                            <option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan</label>
                    <select class="form-select" name="bulan">
                        <option value="">Semua</option>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" @selected(request('bulan')==$m)>{{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="{{ request('tahun', date('Y')) }}">
                </div>
                <div class="col-md-1 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'jenis', 'subjenis', 'status', 'bulan']))
                        <a href="{{ route('bidang1.pelaporan-pengumpulan.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-table text-success me-2"></i>Daftar Data Pengumpulan Terpadu
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Rekonsiliasi Otomatis</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-3 py-3 text-white">Tanggal</th>
                            <th class="py-3 text-white">Jenis Sumber / Ref</th>
                            <th class="py-3 text-white">Nama Pembayar</th>
                            <th class="py-3 text-white">Rincian Transaksi</th>
                            <th class="text-center py-3 text-white">Bukti</th>
                            <th class="text-end py-3 text-white">Nominal (Rp)</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $labels = ['penerimaan'=>'Penerimaan','opd'=>'Potongan OPD','fitrah'=>'Zakat Fitrah','muzaki'=>'Muzaki'];
                                $statusBadge = match($row['status']) {
                                    'terkonfirmasi' => 'bg-success-subtle text-success border-success-subtle',
                                    'dalam_proses' => 'bg-primary-subtle text-primary border-primary-subtle',
                                    'perlu_perbaikan' => 'bg-danger-subtle text-danger border-danger-subtle',
                                    default => 'bg-warning-subtle text-dark border-warning-subtle',
                                };
                                $statusLabel = match($row['status']) {
                                    'terkonfirmasi' => 'Terkonfirmasi',
                                    'dalam_proses' => 'Dalam Proses',
                                    'perlu_perbaikan' => 'Perlu Perbaikan',
                                    default => 'Belum Dikonfirmasi',
                                };
                            @endphp
                            <tr>
                                <td class="ps-3 py-3 text-nowrap">
                                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($row['date'])->format('d/m/Y') }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border fw-semibold">{{ $labels[$row['type']] ?? $row['type'] }}</span>
                                    <small class="d-block text-muted font-monospace mt-1">{{ $row['ref'] ?: '—' }}</small>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row['name'] }}</div>
                                </td>
                                <td class="py-3 text-dark small" style="max-width: 260px; line-height: 1.4;">
                                    {{ $row['detail'] }}
                                </td>
                                <td class="text-center py-3">
                                    @if($row['file'])
                                        <a href="{{ route('arsip.file', ['path' => $row['file']]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success px-2 py-1 shadow-sm" title="Periksa Bukti">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end py-3 fw-bold" style="color: var(--baznas-dark-green); font-size: 0.95rem;">
                                    {{ $row['amount'] === null ? '—' : 'Rp ' . number_format($row['amount'], 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $statusBadge }} border px-2 py-1">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="text-center pe-3 py-3 text-nowrap">
                                    <div class="btn-group btn-group-sm">
                                        <a class="btn btn-light border text-primary" title="Riwayat" href="{{ route('bidang1.pelaporan-pengumpulan.history', [$row['type'],$row['id']]) }}">
                                            <i class="bi bi-clock-history me-1"></i> {{ $row['history_count'] }}
                                        </a>
                                        <a class="btn btn-baznas" title="Konfirmasi" href="{{ route('bidang1.pelaporan-pengumpulan.create', [$row['type'],$row['id']]) }}">
                                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-diagram-3 fs-2 d-block mb-2 text-muted"></i>
                                    Tidak ada data transaksi pengumpulan untuk kriteria filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
