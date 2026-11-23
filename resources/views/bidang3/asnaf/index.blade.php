@extends('layouts.app')

@section('title', 'Rekapitulasi Penyaluran GIS - SIMBAZ')
@section('page_title', 'Bidang 3: Rekapitulasi Penyaluran GIS')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Filter (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-pie-chart-fill me-1"></i> Rekapitulasi Penyaluran GIS
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Penyaluran GIS (8 Asnaf, Infak Terikat & Infak Bebas)</h3>
                    <p class="mb-0 text-white-50 small">Data ditarik otomatis dari seluruh arsip kegiatan penyaluran Bidang 2 (Pendistribusian & Pendayagunaan) serta Penerimaan Bidang 1.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2 align-items-center">
                    <form method="GET" action="{{ route('bidang3.asnaf.index') }}" class="d-flex align-items-center gap-2">
                        <select name="bulan" class="form-select form-select-sm shadow-sm" style="min-height: 38px;" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-select form-select-sm shadow-sm" style="min-height: 38px;" onchange="this.form.submit()">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                    <a href="{{ route('excel.report', ['report' => 'asnaf'] + request()->query()) }}" class="btn btn-gold btn-sm shadow-sm" style="min-height: 38px; display: inline-flex; align-items: center;">
                        <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Penyaluran GIS:</strong>
            <span>Halaman ini menyajikan rekapitulasi penyaluran dana zakat kepada <strong>8 golongan Asnaf</strong> serta penyaluran <strong>Infak Terikat</strong> dan <strong>Infak Bebas</strong>. Klik tombol <strong>Rincian</strong> pada baris kategori untuk melihat daftar kegiatan penyaluran yang telah terlaksana.</span>
        </div>
    </div>

    <!-- Summary KPI Boxes -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-semibold small">Penyaluran 8 Asnaf</span>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalSemuaAnggaran, 0, ',', '.') }}</h4>
                    </div>
                    <div class="rounded-3 p-2 text-white" style="background-color: var(--baznas-dark-green);">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid #0D6EFD !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-semibold small">Penyaluran Infak Terikat</span>
                        <h4 class="fw-bold text-primary mb-0 mt-1">Rp {{ number_format($totalSalurTerikat, 0, ',', '.') }}</h4>
                    </div>
                    <div class="rounded-3 p-2 text-white bg-primary">
                        <i class="bi bi-safe2-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-green) !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-semibold small">Penyaluran Infak Bebas</span>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalSalurBebas, 0, ',', '.') }}</h4>
                    </div>
                    <div class="rounded-3 p-2 text-white bg-success">
                        <i class="bi bi-cash-coin fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-gold) !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-semibold small">Total Penerima Manfaat</span>
                        <h4 class="fw-bold text-dark mb-0 mt-1">{{ number_format($totalSemuaPenerima, 0, ',', '.') }} <small class="text-muted fs-6">KK / Jiwa</small></h4>
                    </div>
                    <div class="rounded-3 p-2 text-white" style="background-color: var(--baznas-gold);">
                        <i class="bi bi-people-fill fs-5 text-dark"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel 1: Penyaluran GIS - Golongan 8 Asnaf -->
    <div class="card card-custom border-0 shadow-sm mb-4 gis-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-list-check text-success me-2"></i>I. Rincian Penyaluran GIS per Golongan Asnaf
            </h5>
            <span class="badge bg-light text-muted border">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control gis-search-input" placeholder="Cari golongan asnaf...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm gis-status-filter">
                        <option value="">Semua Status Penyaluran</option>
                        <option value="ada">Ada Realisasi (&gt; Rp 0)</option>
                        <option value="kosong">Belum Ada Realisasi (Rp 0)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary gis-reset-btn">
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
                            <th class="ps-4">Golongan Asnaf</th>
                            <th class="text-end">Distribusi (Rp)</th>
                            <th class="text-end">Pendayagunaan (Rp)</th>
                            <th class="text-end">Total Penyaluran (Rp)</th>
                            <th class="text-center">Penerima</th>
                            <th class="text-center" style="width: 170px;">Proporsi (%)</th>
                            <th class="text-center pe-4" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asnafList as $asnaf)
                            @php
                                $row = $rekapAsnaf[$asnaf];
                                $hasVal = $row['total_anggaran'] > 0 ? 'ada' : 'kosong';
                            @endphp
                            <tr class="gis-filter-row {{ $selectedAsnaf === $asnaf ? 'table-warning' : '' }}" data-status="{{ $hasVal }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark fs-6">{{ $asnaf }}</div>
                                    <small class="text-muted">{{ $row['jumlah_kegiatan'] }} arsip kegiatan</small>
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($row['anggaran_dist'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($row['anggaran_daya'], 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-bold text-success fs-6">
                                    Rp {{ number_format($row['total_anggaran'], 0, ',', '.') }}
                                </td>
                                <td class="text-center fw-semibold">
                                    {{ number_format($row['total_penerima'], 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <div class="progress flex-grow-1" style="height: 6px; max-width: 100px;">
                                            <div class="progress-bar" style="background-color: var(--baznas-green); width: {{ $row['persentase'] }}%"></div>
                                        </div>
                                        <span class="small fw-bold" style="width: 45px;">{{ $row['persentase'] }}%</span>
                                    </div>
                                </td>
                                <td class="text-center pe-4">
                                    <a href="{{ route('bidang3.asnaf.index', array_merge(request()->query(), ['asnaf' => $asnaf])) }}"
                                       class="btn btn-sm {{ $selectedAsnaf === $asnaf ? 'btn-baznas-dark' : 'btn-outline-success' }} py-1 px-3">
                                        <i class="bi bi-eye"></i> Rincian
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-green-light);">
                        <tr>
                            <td class="ps-4 text-dark">TOTAL PENYALURAN 8 ASNAF</td>
                            <td class="text-end">Rp {{ number_format(collect($rekapAsnaf)->sum('anggaran_dist'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format(collect($rekapAsnaf)->sum('anggaran_daya'), 0, ',', '.') }}</td>
                            <td class="text-end text-success fs-6">Rp {{ number_format($totalSemuaAnggaran, 0, ',', '.') }}</td>
                            <td class="text-center">{{ number_format($totalSemuaPenerima, 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge bg-success">100%</span></td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel 2: Penyaluran Infak Terikat & Infak Bebas (GIS) -->
    <div class="card card-custom border-0 shadow-sm mb-4 gis-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-safe2-fill text-primary me-2"></i>II. Rincian Penyaluran Infak Terikat & Infak Bebas
            </h5>
            <span class="badge bg-primary-subtle text-primary border">Terintegrasi Penerimaan B1 & Penyaluran B2</span>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control gis-search-input" placeholder="Cari Infak Terikat / Infak Bebas...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm gis-status-filter">
                        <option value="">Semua Status Penyaluran</option>
                        <option value="ada">Ada Realisasi (&gt; Rp 0)</option>
                        <option value="kosong">Belum Ada Realisasi (Rp 0)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary gis-reset-btn">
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
                            <th class="ps-4">Jenis Dana Infak</th>
                            <th class="text-end">Penerimaan B1 (Rp)</th>
                            <th class="text-end">Distribusi (Rp)</th>
                            <th class="text-end">Pendayagunaan (Rp)</th>
                            <th class="text-end">Total Penyaluran (Rp)</th>
                            <th class="text-end">Sisa Saldo (Rp)</th>
                            <th class="text-center">Penerima</th>
                            <th class="text-center pe-4" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekapInfak as $infakKey => $infakRow)
                            @php $hasValInfak = $infakRow['total_anggaran'] > 0 ? 'ada' : 'kosong'; @endphp
                            <tr class="gis-filter-row {{ $selectedAsnaf === $infakKey ? 'table-warning' : '' }}" data-status="{{ $hasValInfak }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark fs-6">{{ $infakRow['nama'] }}</div>
                                    <small class="text-muted">{{ $infakRow['keterangan'] }} &bull; {{ $infakRow['jumlah_kegiatan'] }} kegiatan</small>
                                </td>
                                <td class="text-end text-primary fw-semibold">
                                    Rp {{ number_format($infakRow['penerimaan'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($infakRow['anggaran_dist'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-muted">
                                    Rp {{ number_format($infakRow['anggaran_daya'], 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-bold text-success fs-6">
                                    Rp {{ number_format($infakRow['total_anggaran'], 0, ',', '.') }}
                                </td>
                                <td class="text-end fw-semibold {{ $infakRow['saldo'] >= 0 ? 'text-dark' : 'text-danger' }}">
                                    Rp {{ number_format($infakRow['saldo'], 0, ',', '.') }}
                                </td>
                                <td class="text-center fw-semibold">
                                    {{ number_format($infakRow['total_penerima'], 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4">
                                    <a href="{{ route('bidang3.asnaf.index', array_merge(request()->query(), ['asnaf' => $infakKey])) }}"
                                       class="btn btn-sm {{ $selectedAsnaf === $infakKey ? 'btn-baznas-dark' : 'btn-outline-success' }} py-1 px-3">
                                        <i class="bi bi-eye"></i> Rincian
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-gold-light);">
                        <tr>
                            <td class="ps-4 text-dark">TOTAL INFAK TERIKAT &amp; BEBAS</td>
                            <td class="text-end text-primary">Rp {{ number_format(collect($rekapInfak)->sum('penerimaan'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format(collect($rekapInfak)->sum('anggaran_dist'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format(collect($rekapInfak)->sum('anggaran_daya'), 0, ',', '.') }}</td>
                            <td class="text-end text-success fs-6">Rp {{ number_format(collect($rekapInfak)->sum('total_anggaran'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format(collect($rekapInfak)->sum('saldo'), 0, ',', '.') }}</td>
                            <td class="text-center">{{ number_format(collect($rekapInfak)->sum('total_penerima'), 0, ',', '.') }}</td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Riwayat Kegiatan Jika Kategori Dipilih -->
    @if($selectedAsnaf)
    <div class="card card-custom border-0 shadow-sm mb-4 gis-table-card" style="border-top: 4px solid var(--baznas-gold) !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-folder-symlink-fill text-warning me-2"></i>Daftar Arsip Kegiatan Penyaluran: <span class="text-success">{{ $selectedAsnaf }}</span>
            </h5>
            <a href="{{ route('bidang3.asnaf.index', request()->except('asnaf')) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Tutup Rincian
            </a>
        </div>
        @if($detailKegiatan->isNotEmpty())
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control gis-search-input" placeholder="Cari no. arsip, kegiatan, penerima...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm gis-status-filter">
                        <option value="">Semua Modul</option>
                        <option value="Pendistribusian">Pendistribusian</option>
                        <option value="Pendayagunaan">Pendayagunaan</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary gis-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        @endif
        <div class="card-body p-0">
            @if($detailKegiatan->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                    Belum ada arsip kegiatan penyaluran untuk {{ $selectedAsnaf }} pada periode ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Modul</th>
                                <th>No. Arsip</th>
                                <th>Tanggal</th>
                                <th>Nama Kegiatan &amp; Penerima</th>
                                <th class="text-center">Jumlah Penerima</th>
                                <th class="text-end pe-4">Anggaran Disalurkan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detailKegiatan as $keg)
                                <tr class="gis-filter-row" data-status="{{ $keg->tipe_arsip }}">
                                    <td class="ps-4">
                                        <span class="badge {{ $keg->tipe_arsip === 'Pendistribusian' ? 'bg-primary-subtle text-primary border' : 'bg-success-subtle text-success border' }}">
                                            {{ $keg->tipe_arsip }}
                                        </span>
                                    </td>
                                    <td><span class="badge bg-light text-dark font-monospace border">{{ $keg->nomor_arsip }}</span></td>
                                    <td class="small">{{ \Carbon\Carbon::parse($keg->tanggal_penyaluran)->isoFormat('D MMM Y') }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $keg->nama_kegiatan }}</div>
                                        <small class="text-muted">{{ $keg->nama_penerima_kelompok ?? $keg->nama_mustahik_lembaga }} &bull; {{ $keg->lokasi_kegiatan ?? $keg->lokasi }}</small>
                                    </td>
                                    <td class="text-center">{{ number_format($keg->penerima_count, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-bold text-success">
                                        Rp {{ number_format($keg->total_anggaran, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    @endif

    @include('shared.flexi-tables-section', [
        'flexiScope' => 'bidang3_asnaf',
        'flexiBidang' => '3',
        'flexiTitle' => 'Tabel Fleksibel Tambahan Penyaluran GIS',
        'flexiTables' => $flexiTables,
    ])
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.gis-table-card').forEach(card => {
        const searchInput = card.querySelector('.gis-search-input');
        const statusSel = card.querySelector('.gis-status-filter');
        const resetBtn = card.querySelector('.gis-reset-btn');
        const rows = card.querySelectorAll('.gis-filter-row');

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
});
</script>
@endpush
@endsection
