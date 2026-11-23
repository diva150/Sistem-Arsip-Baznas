@extends('layouts.app')

@section('title', 'Target & Realisasi RKAT - SIMBAZ')
@section('page_title', 'Bidang 3: Keuangan & Realisasi RKAT')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Filter Bar (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-clipboard2-data-fill me-1"></i> Rencana Kerja & Anggaran Tahunan (RKAT)
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Capaian Target vs Realisasi RKAT Tahun {{ $tahun }}</h3>
                    <p class="mb-0 text-white-50 small">Data realisasi dihitung otomatis dari data terverifikasi Bidang 1 (Pengumpulan) dan Bidang 2 (Penyaluran).</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2 align-items-center">
                    <form method="GET" action="{{ route('bidang3.rkat.index') }}" class="d-flex align-items-center gap-2">
                        <select name="tahun" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="min-width: 120px; min-height: 38px;">
                            @foreach($availableYears as $y)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('excel.report', ['report' => 'rkat-realisasi', 'tahun' => $tahun]) }}" class="btn btn-outline-light btn-sm shadow-sm" style="min-height: 38px; display: inline-flex; align-items: center;">
                        <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Capaian RKAT
                    </a>
                    @if(Auth::user()->canEditBidang('3'))
                        <a href="{{ route('bidang3.rkat.edit', $tahun) }}" class="btn btn-gold btn-sm shadow-sm" style="min-height: 38px; display: inline-flex; align-items: center;">
                            <i class="bi bi-pencil-square me-1"></i> Atur Target RKAT
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Modul RKAT:</strong>
            <span>Halaman ini menyajikan perbandingan antara target rencana anggaran tahunan dengan realisasi nyata penerimaan pengumpulan (Bidang 1) serta penyaluran bantuan (Bidang 2). Anda tidak perlu menginput ulang data realisasi karena sistem telah mengintegrasikannya secara otomatis.</span>
        </div>
    </div>

    <!-- Integrasi Excel RKAT (Format Fleksibel) -->
    @include('shared.excel-tools', ['resource' => 'rkat', 'bidang' => '3'])

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Target Penerimaan -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm h-100 p-3" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted fw-semibold small">Target Penerimaan</span>
                    <span class="badge bg-success-subtle text-success">Bidang 1</span>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalTargetPenerimaan, 0, ',', '.') }}</h4>
                <div class="small text-muted">Realisasi: <strong class="text-success">Rp {{ number_format($totalRealPenerimaan, 0, ',', '.') }}</strong></div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ min(100, $persenPenerimaan) }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size: 0.78rem;">
                    <span class="text-muted">Capaian</span>
                    <strong class="{{ $persenPenerimaan >= 100 ? 'text-success' : 'text-primary' }}">{{ $persenPenerimaan }}%</strong>
                </div>
            </div>
        </div>

        <!-- Target Penyaluran -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm h-100 p-3" style="border-left: 4px solid var(--baznas-gold) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted fw-semibold small">Target Penyaluran</span>
                    <span class="badge bg-warning-subtle text-warning">Bidang 2 + Amil</span>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalTargetPenyaluran, 0, ',', '.') }}</h4>
                <div class="small text-muted">Realisasi: <strong class="text-warning">Rp {{ number_format($totalRealPenyaluran, 0, ',', '.') }}</strong></div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ min(100, $persenPenyaluran) }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size: 0.78rem;">
                    <span class="text-muted">Capaian</span>
                    <strong class="{{ $persenPenyaluran >= 100 ? 'text-success' : 'text-dark' }}">{{ $persenPenyaluran }}%</strong>
                </div>
            </div>
        </div>

        <!-- Realisasi Hak Amil -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm h-100 p-3" style="border-left: 4px solid var(--baznas-green) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted fw-semibold small">Operasional Amil</span>
                    <span class="badge bg-info-subtle text-info">Kas Amil</span>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($realAmil, 0, ',', '.') }}</h4>
                <div class="small text-muted">Target: Rp {{ number_format($rkat->target_amil, 0, ',', '.') }}</div>
                @php $persenAmil = $rkat->target_amil > 0 ? round(($realAmil / $rkat->target_amil) * 100, 2) : 0; @endphp
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ min(100, $persenAmil) }}%"></div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size: 0.78rem;">
                    <span class="text-muted">Realisasi Anggaran</span>
                    <strong>{{ $persenAmil }}%</strong>
                </div>
            </div>
        </div>

        <!-- Surplus / Defisit Bersih -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm h-100 p-3" style="border-left: 4px solid #0D6EFD !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted fw-semibold small">Net Kas Periode</span>
                    <span class="badge bg-primary-subtle text-primary">Surplus/Defisit</span>
                </div>
                @php $netZis = $totalRealPenerimaan - $totalRealPenyaluran; @endphp
                <h4 class="fw-bold mb-1 {{ $netZis >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($netZis, 0, ',', '.') }}
                </h4>
                <div class="small text-muted">Penerimaan - Penyaluran Total</div>
                <div class="mt-2 text-muted small">
                    <i class="bi {{ $netZis >= 0 ? 'bi-arrow-up-circle-fill text-success' : 'bi-arrow-down-circle-fill text-danger' }} me-1"></i>
                    {{ $netZis >= 0 ? 'Surplus Operasional' : 'Defisit Pengeluaran' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Table 1: Realisasi Penerimaan ZIS vs Target RKAT -->
    <div class="card card-custom border-0 shadow-sm mb-4 rkat-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-box-arrow-in-down text-success me-2"></i>I. Realisasi Penerimaan ZIS (Bidang 1) vs Target RKAT
            </h5>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('excel.report', ['report' => 'rkat-realisasi', 'tahun' => $tahun]) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-download me-1"></i> Ekspor Excel
                </a>
                <span class="badge bg-success-subtle text-success border">Otomatis Terintegrasi Bidang 1</span>
            </div>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control rkat-search-input" placeholder="Cari sumber penerimaan...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm rkat-status-filter">
                        <option value="">Semua Status Capaian</option>
                        <option value="tercapai">Tercapai (&ge; 100%)</option>
                        <option value="belum">Belum Tercapai (&lt; 100%)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary rkat-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Sumber Penerimaan</th>
                            <th class="text-end">Target RKAT (Rp)</th>
                            <th class="text-end">Realisasi (Rp)</th>
                            <th class="text-center" style="width: 180px;">Capaian (%)</th>
                            <th class="text-end">Selisih (Rp)</th>
                            <th class="text-center pe-4" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $itemsPenerimaan = [
                                ['field' => 'target_zakat_maal', 'label' => 'Zakat Maal / Penghasilan', 'target' => $rkat->target_zakat_maal, 'real' => $realZakatMaal, 'url' => route('bidang1.penerimaan.index')],
                                ['field' => 'target_infak_sedekah', 'label' => 'Infak / Sedekah Terikat & Tidak Terikat', 'target' => $rkat->target_infak_sedekah, 'real' => $realInfakSedekah, 'url' => route('bidang1.infak.index')],
                                ['field' => 'target_infak_terikat', 'label' => 'Infak Terikat Khusus (Bencana/Palestina)', 'target' => $rkat->target_infak_terikat, 'real' => $realInfakTerikat, 'url' => route('bidang3.infak-terikat.index', ['tahun' => $tahun])],
                                ['field' => 'target_zakat_fitrah', 'label' => 'Zakat Fitrah (Uang Tunai)', 'target' => $rkat->target_zakat_fitrah, 'real' => $realZakatFitrah, 'url' => route('bidang1.fitrah.index')],
                            ];
                        @endphp
                        @foreach($itemsPenerimaan as $item)
                            @php
                                $persen = $item['target'] > 0 ? round(($item['real'] / $item['target']) * 100, 2) : 0;
                                $selisih = $item['real'] - $item['target'];
                                $statusKey = $persen >= 100 ? 'tercapai' : 'belum';
                            @endphp
                            <tr class="rkat-filter-row" data-status="{{ $statusKey }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $item['label'] }}</td>
                                <td class="text-end">Rp {{ number_format($item['target'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($item['real'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <div class="progress flex-grow-1" style="height: 6px; max-width: 100px;">
                                            <div class="progress-bar bg-success" style="width: {{ min(100, $persen) }}%"></div>
                                        </div>
                                        <span class="small fw-bold" style="width: 45px;">{{ $persen }}%</span>
                                    </div>
                                </td>
                                <td class="text-end {{ $selisih >= 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                    {{ $selisih >= 0 ? '+' : '' }}Rp {{ number_format($selisih, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4 text-nowrap">
                                    <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-info py-0 px-2" title="Lihat Sumber Data">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(Auth::user()->canEditBidang('3'))
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning py-0 px-2 btn-edit-rkat-item"
                                                title="Edit Target"
                                                data-field="{{ $item['field'] }}"
                                                data-label="{{ $item['label'] }}"
                                                data-nilai="{{ (float) $item['target'] }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('bidang3.rkat.update-item', $tahun) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset target {{ $item['label'] }} menjadi Rp 0?')">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="field" value="{{ $item['field'] }}">
                                            <input type="hidden" name="nilai" value="0">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Reset Target ke 0">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-green-light);">
                        <tr>
                            <td class="ps-4 text-dark">TOTAL PENERIMAAN</td>
                            <td class="text-end">Rp {{ number_format($totalTargetPenerimaan, 0, ',', '.') }}</td>
                            <td class="text-end text-success fs-6">Rp {{ number_format($totalRealPenerimaan, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge bg-success fs-6">{{ $persenPenerimaan }}%</span>
                            </td>
                            <td class="text-end {{ ($totalRealPenerimaan - $totalTargetPenerimaan) >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($totalRealPenerimaan - $totalTargetPenerimaan, 0, ',', '.') }}
                            </td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Table 2: Realisasi Penyaluran 5 Program & Amil vs Target RKAT -->
    <div class="card card-custom border-0 shadow-sm mb-4 rkat-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-box-arrow-up text-warning me-2"></i>II. Realisasi Penyaluran 5 Program & Amil vs Target RKAT
            </h5>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('excel.report', ['report' => 'rkat-realisasi', 'tahun' => $tahun]) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-download me-1"></i> Ekspor Excel
                </a>
                <span class="badge bg-warning-subtle text-warning border">Otomatis Terintegrasi Bidang 2</span>
            </div>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control rkat-search-input" placeholder="Cari program / alokasi penyaluran...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm rkat-status-filter">
                        <option value="">Semua Status Capaian</option>
                        <option value="tercapai">Tercapai (&ge; 100%)</option>
                        <option value="belum">Belum Tercapai (&lt; 100%)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary rkat-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Program / Alokasi</th>
                            <th class="text-end">Target RKAT (Rp)</th>
                            <th class="text-end">Realisasi (Rp)</th>
                            <th class="text-center" style="width: 180px;">Capaian (%)</th>
                            <th class="text-end">Sisa Pagu (Rp)</th>
                            <th class="text-center pe-4" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $itemsPenyaluran = [
                                ['field' => 'target_kemanusiaan', 'label' => 'Gorontalo Peduli (Kemanusiaan / Bencana / Logistik)', 'target' => $rkat->target_kemanusiaan, 'real' => $realKemanusiaan, 'url' => route('bidang3.program.index', ['tahun' => $tahun, 'program' => 'Gorontalo Peduli'])],
                                ['field' => 'target_pendidikan', 'label' => 'Gorontalo Cerdas (Pendidikan & Beasiswa)', 'target' => $rkat->target_pendidikan, 'real' => $realPendidikan, 'url' => route('bidang3.program.index', ['tahun' => $tahun, 'program' => 'Gorontalo Cerdas'])],
                                ['field' => 'target_kesehatan', 'label' => 'Gorontalo Sehat (Kesehatan Darurat & Stunting)', 'target' => $rkat->target_kesehatan, 'real' => $realKesehatan, 'url' => route('bidang3.program.index', ['tahun' => $tahun, 'program' => 'Gorontalo Sehat'])],
                                ['field' => 'target_ekonomi', 'label' => 'Gorontalo Makmur (Ekonomi / Z-Mart / Z-Chicken)', 'target' => $rkat->target_ekonomi, 'real' => $realEkonomi, 'url' => route('bidang3.program.index', ['tahun' => $tahun, 'program' => 'Gorontalo Makmur'])],
                                ['field' => 'target_dakwah', 'label' => 'Gorontalo Taqwa (Dakwah & Advokasi Keagamaan)', 'target' => $rkat->target_dakwah, 'real' => $realDakwah, 'url' => route('bidang3.program.index', ['tahun' => $tahun, 'program' => 'Gorontalo Taqwa'])],
                                ['field' => 'target_amil', 'label' => 'Hak Amil & Operasional Pengelolaan', 'target' => $rkat->target_amil, 'real' => $realAmil, 'url' => route('bidang3.amil.index', ['tahun' => $tahun])],
                            ];
                        @endphp
                        @foreach($itemsPenyaluran as $item)
                            @php
                                $persen = $item['target'] > 0 ? round(($item['real'] / $item['target']) * 100, 2) : 0;
                                $sisaPagu = $item['target'] - $item['real'];
                                $statusKey = $persen >= 100 ? 'tercapai' : 'belum';
                            @endphp
                            <tr class="rkat-filter-row" data-status="{{ $statusKey }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $item['label'] }}</td>
                                <td class="text-end">Rp {{ number_format($item['target'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-warning">Rp {{ number_format($item['real'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <div class="progress flex-grow-1" style="height: 6px; max-width: 100px;">
                                            <div class="progress-bar bg-warning" style="width: {{ min(100, $persen) }}%"></div>
                                        </div>
                                        <span class="small fw-bold" style="width: 45px;">{{ $persen }}%</span>
                                    </div>
                                </td>
                                <td class="text-end {{ $sisaPagu >= 0 ? 'text-muted' : 'text-danger fw-bold' }}">
                                    Rp {{ number_format($sisaPagu, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4 text-nowrap">
                                    <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-info py-0 px-2" title="Lihat Rincian">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(Auth::user()->canEditBidang('3'))
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning py-0 px-2 btn-edit-rkat-item"
                                                title="Edit Target"
                                                data-field="{{ $item['field'] }}"
                                                data-label="{{ $item['label'] }}"
                                                data-nilai="{{ (float) $item['target'] }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('bidang3.rkat.update-item', $tahun) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset target {{ $item['label'] }} menjadi Rp 0?')">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="field" value="{{ $item['field'] }}">
                                            <input type="hidden" name="nilai" value="0">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Reset Target ke 0">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-gold-light);">
                        <tr>
                            <td class="ps-4 text-dark">TOTAL PENYALURAN & AMIL</td>
                            <td class="text-end">Rp {{ number_format($totalTargetPenyaluran, 0, ',', '.') }}</td>
                            <td class="text-end text-warning fs-6">Rp {{ number_format($totalRealPenyaluran, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge bg-warning text-dark fs-6">{{ $persenPenyaluran }}%</span>
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($totalTargetPenyaluran - $totalRealPenyaluran, 0, ',', '.') }}
                            </td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @include('shared.flexi-tables-section', [
        'flexiScope' => 'bidang3_rkat',
        'flexiBidang' => '3',
        'flexiTitle' => 'Tabel Fleksibel Tambahan RKAT',
        'flexiTables' => $flexiTables,
    ])
</div>

@if(Auth::user()->canEditBidang('3'))
<!-- Modal Edit Target Item RKAT -->
<div class="modal fade" id="modalEditRkatItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Target RKAT</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang3.rkat.update-item', $tahun) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="field" id="editRkatField">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pos / Program RKAT</label>
                        <input type="text" id="editRkatLabel" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Target Anggaran Tahun {{ $tahun }} (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai" id="editRkatNilai" class="form-control" min="0" step="1000" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.rkat-table-card').forEach(card => {
        const searchInput = card.querySelector('.rkat-search-input');
        const statusSel = card.querySelector('.rkat-status-filter');
        const resetBtn = card.querySelector('.rkat-reset-btn');
        const rows = card.querySelectorAll('.rkat-filter-row');

        function applyFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const st = statusSel?.value || '';
            rows.forEach(r => {
                const textMatch = !q || r.textContent.toLowerCase().includes(q);
                const statusMatch = !st || r.dataset.status === st;
                r.style.display = (textMatch && statusMatch) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilter);
        statusSel?.addEventListener('change', applyFilter);
        resetBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (statusSel) statusSel.value = '';
            applyFilter();
        });
    });

    const editRkatModalEl = document.getElementById('modalEditRkatItem');
    if (editRkatModalEl) {
        const editRkatModal = new bootstrap.Modal(editRkatModalEl);
        document.querySelectorAll('.btn-edit-rkat-item').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('editRkatField').value = this.dataset.field;
                document.getElementById('editRkatLabel').value = this.dataset.label;
                document.getElementById('editRkatNilai').value = this.dataset.nilai;
                editRkatModal.show();
            });
        });
    }
});
</script>
@endpush
@endsection
