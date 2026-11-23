@extends('layouts.app')

@section('title', 'Laporan Keuangan Komprehensif - SIMBAZ')
@section('page_title', 'Bidang 3: Rekapitulasi & Laporan Keuangan')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Pelaporan Keuangan Resmi
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Ikhtisar Laporan Keuangan BAZNAS Kota Gorontalo</h3>
                    <p class="mb-0 text-white-50 small">Rekapitulasi otomatis gabungan dari Penerimaan (B1), Penyaluran (B2), dan Kas Amil (B3) standar PSAK 109.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2 align-items-center">
                    <form method="GET" action="{{ route('bidang3.laporan.index') }}" class="d-flex align-items-center gap-2">
                        <select name="bulan" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="min-height: 38px;">
                            <option value="">Semua Bulan (Setahun Penuh)</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()" style="min-height: 38px; min-width: 120px;">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                    <a href="{{ route('bidang3.laporan.cetak', ['tahun' => $tahun, 'bulan' => $bulan]) }}" target="_blank" class="btn btn-gold btn-sm shadow-sm">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Resmi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Laporan Arus Kas ZIS:</strong>
            <span>Laporan ini mengonsolidasikan seluruh arus kas masuk dan keluar sesuai kaidah akuntansi zakat PSAK 109. Angka penerimaan dihimpun otomatis dari data Bidang 1, penyaluran dari Bidang 2, dan beban operasional dari Kas Amil Bidang 3. Anda dapat mencetak dokumen siap tanda tangan pimpinan dengan menekan tombol <strong>Cetak Laporan Resmi</strong>.</span>
        </div>
    </div>

    <!-- Quick Export Bar -->
    <div class="card card-custom p-3 mb-4 d-flex flex-row flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                <i class="bi bi-check-circle-fill me-1"></i> Terintegrasi Otomatis
            </span>
            <span class="text-muted small">Periode: <strong>{{ $bulan ? \Carbon\Carbon::create()->month((int)$bulan)->isoFormat('MMMM') . ' ' : 'Setahun Penuh ' }}{{ $tahun }}</strong></span>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-success" href="{{ route('excel.report', ['report' => 'laporan'] + request()->query()) }}">
                <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
            </a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('word.index', ['report-laporan', $tahun * 100 + (int) $bulan]) }}">
                <i class="bi bi-file-earmark-word me-1"></i> Ekspor Word
            </a>
        </div>
    </div>

    <!-- 4 KPI Box (Warna Solid, Kontras Tinggi) -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Total Penerimaan ZIS</span>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: var(--baznas-light-green); color: var(--baznas-dark-green); width: 36px; height: 36px;">
                        <i class="bi bi-arrow-down-left-circle-fill"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--baznas-dark-green); font-size: 1.45rem;">Rp {{ number_format($totPenerimaan, 0, ',', '.') }}</h4>
                <small class="text-muted">Zakat + Infak + Fitrah (B1)</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-gold) !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Total Penyaluran</span>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #FEF9EE; color: var(--baznas-gold); width: 36px; height: 36px;">
                        <i class="bi bi-arrow-up-right-circle-fill"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-1" style="color: #B58123; font-size: 1.45rem;">Rp {{ number_format($totPenyaluran, 0, ',', '.') }}</h4>
                <small class="text-muted">5 Program Penyaluran BAZNAS (B2)</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-medium-green) !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Biaya Operasional Amil</span>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #E8F4F0; color: var(--baznas-medium-green); width: 36px; height: 36px;">
                        <i class="bi bi-briefcase-fill"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-1 text-danger" style="font-size: 1.45rem;">Rp {{ number_format($totAmilKeluar, 0, ',', '.') }}</h4>
                <small class="text-muted">Beban operasional pengelola (B3)</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid #0D6EFD !important;">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Surplus / Defisit Kas</span>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #EBF3FE; color: #0D6EFD; width: 36px; height: 36px;">
                        <i class="bi bi-cash-stack"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-1 {{ $surplusDefisit >= 0 ? 'text-primary' : 'text-danger' }}" style="font-size: 1.45rem;">
                    Rp {{ number_format($surplusDefisit, 0, ',', '.') }}
                </h4>
                <small class="text-muted">{{ $surplusDefisit >= 0 ? 'Surplus Penambahan Kas' : 'Defisit Kas Berjalan' }}</small>
            </div>
        </div>
    </div>

    <!-- Ringkasan Arus Kas ZIS Komprehensif -->
    <div class="card card-custom border-0 shadow-sm mb-4 laporan-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-journal-text text-success me-2"></i>Laporan Rekapitulasi Arus Kas ZIS Periode {{ $bulan ? \Carbon\Carbon::create()->month((int)$bulan)->isoFormat('MMMM') . ' ' : '' }}{{ $tahun }}
                </h5>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i>Standar PSAK 109 BAZNAS
                </span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a class="btn btn-sm btn-outline-success fw-semibold px-3" href="{{ route('excel.report', ['report' => 'laporan'] + request()->query()) }}" title="Unduh berkas Excel .xlsx">
                    <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                </a>
                <a class="btn btn-sm btn-outline-primary fw-semibold px-3" href="{{ route('bidang3.laporan.export-word', request()->query()) }}" title="Unduh berkas Word .docx">
                    <i class="bi bi-file-earmark-word me-1"></i> Ekspor Word
                </a>
                <a class="btn btn-sm btn-gold fw-semibold px-3" href="{{ route('bidang3.laporan.cetak', ['tahun' => $tahun, 'bulan' => $bulan]) }}" target="_blank" title="Cetak Format Resmi">
                    <i class="bi bi-printer-fill me-1"></i> Cetak
                </a>
            </div>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control laporan-search-input" placeholder="Cari uraian rekening arus kas...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm laporan-bagian-filter">
                        <option value="">Semua Bagian Arus Kas</option>
                        <option value="penerimaan">A. Arus Kas Penerimaan (B1)</option>
                        <option value="penyaluran">B. Arus Kas Penyaluran (B2)</option>
                        <option value="amil">C. Pengeluaran Amil (B3)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary laporan-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 align-middle">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-4 py-3 text-white" style="width: 52%; font-size: 0.95rem;">Uraian Rekening Arus Kas</th>
                            <th class="text-end py-3 text-white" style="width: 28%; font-size: 0.95rem;">Jumlah (Rp)</th>
                            <th class="text-center pe-4 py-3 text-white" style="width: 20%; font-size: 0.95rem;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Penerimaan -->
                        <tr class="laporan-filter-row" data-bagian="penerimaan" style="background-color: #EAF5F0;">
                            <td class="ps-4 text-dark fw-bold py-2" colspan="3">
                                <i class="bi bi-box-arrow-in-down me-2" style="color: var(--baznas-dark-green);"></i>A. ARUS KAS DARI PENERIMAAN PENGUMPULAN (BIDANG 1)
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penerimaan">
                            <td class="ps-5 py-3">1. Penerimaan Zakat Maal & Penghasilan</td>
                            <td class="text-end text-success fw-bold">Rp {{ number_format($totZakatMaal, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penerimaan Zakat Maal & Penghasilan"
                                        data-bagian="A. Penerimaan Pengumpulan"
                                        data-sumber="Bidang 1: Pengumpulan & Penerimaan"
                                        data-jumlah="Rp {{ number_format($totZakatMaal, 0, ',', '.') }}"
                                        data-keterangan="Penerimaan zakat harta/maal dari muzaki ASN, muzaki perorangan, dan muzaki badan/lembaga.">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang1.penerimaan.index') }}" class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Arsip Penerimaan Bidang 1">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penerimaan">
                            <td class="ps-5 py-3">2. Penerimaan Infak & Sedekah Umum</td>
                            <td class="text-end text-success fw-bold">Rp {{ number_format($totInfak, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penerimaan Infak & Sedekah Umum"
                                        data-bagian="A. Penerimaan Pengumpulan"
                                        data-sumber="Bidang 1: Pengumpulan & Penerimaan"
                                        data-jumlah="Rp {{ number_format($totInfak, 0, ',', '.') }}"
                                        data-keterangan="Penerimaan infak dan sedekah bebas tidak terikat peruntukan khusus.">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang1.infak.index') }}" class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Arsip Infak Bidang 1">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penerimaan">
                            <td class="ps-5 py-3">3. Penerimaan Infak Terikat (Khusus)</td>
                            <td class="text-end text-success fw-bold">Rp {{ number_format($totInfakTerikat, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penerimaan Infak Terikat (Khusus)"
                                        data-bagian="A. Penerimaan Pengumpulan"
                                        data-sumber="Bidang 1 (Terintegrasi ke Buku Infak Terikat Bidang 3)"
                                        data-jumlah="Rp {{ number_format($totInfakTerikat, 0, ',', '.') }}"
                                        data-keterangan="Penerimaan infak terikat amanah peruntukan khusus (bencana, Palestina, wakaf, dll).">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang3.infak-terikat.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Buku Pembantu Infak Terikat">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penerimaan">
                            <td class="ps-5 py-3">4. Penerimaan Zakat Fitrah (Uang Tunai)</td>
                            <td class="text-end text-success fw-bold">Rp {{ number_format($totFitrah, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penerimaan Zakat Fitrah (Uang Tunai)"
                                        data-bagian="A. Penerimaan Pengumpulan"
                                        data-sumber="Bidang 1: Pengumpulan & Penerimaan"
                                        data-jumlah="Rp {{ number_format($totFitrah, 0, ',', '.') }}"
                                        data-keterangan="Penerimaan zakat fitrah dalam bentuk uang tunai terhimpun.">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang1.fitrah.index') }}" class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Arsip Zakat Fitrah Bidang 1">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="fw-bold laporan-filter-row" data-bagian="penerimaan" style="background-color: #D9ECE4;">
                            <td class="ps-4 py-3" style="color: var(--baznas-dark-green);">TOTAL PENERIMAAN PENGUMPULAN</td>
                            <td class="text-end py-3 fs-6" style="color: var(--baznas-dark-green);">Rp {{ number_format($totPenerimaan, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Total Masuk B1</span>
                            </td>
                        </tr>

                        <!-- Penyaluran -->
                        <tr class="laporan-filter-row" data-bagian="penyaluran" style="background-color: #FEF9EE;">
                            <td class="ps-4 text-dark fw-bold py-2" colspan="3">
                                <i class="bi bi-box-arrow-up-right me-2" style="color: var(--baznas-gold);"></i>B. ARUS KAS PENYALURAN DANA ZIS (BIDANG 2)
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penyaluran">
                            <td class="ps-5 py-3">1. Realisasi Penyaluran Pendistribusian (Kemanusiaan, Logistik, Dakwah, Kesehatan)</td>
                            <td class="text-end fw-bold" style="color: #B58123;">Rp {{ number_format($totDistribusi, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penyaluran Pendistribusian"
                                        data-bagian="B. Penyaluran Dana ZIS"
                                        data-sumber="Bidang 2: Pendistribusian"
                                        data-jumlah="Rp {{ number_format($totDistribusi, 0, ',', '.') }}"
                                        data-keterangan="Penyaluran dana zakat/infak yang bersifat karitatif/darurat (bantuan bencana, paket logistik, dakwah, dan kesehatan).">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang2.data-master.index', ['modul' => 'pendistribusian']) }}" class="btn btn-sm btn-outline-warning py-0 px-2 text-dark" title="Buka Arsip Pendistribusian">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="penyaluran">
                            <td class="ps-5 py-3">2. Realisasi Penyaluran Pendayagunaan (Ekonomi UMKM, Pendidikan, Stunting)</td>
                            <td class="text-end fw-bold" style="color: #B58123;">Rp {{ number_format($totDayaguna, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Penyaluran Pendayagunaan"
                                        data-bagian="B. Penyaluran Dana ZIS"
                                        data-sumber="Bidang 2: Pendayagunaan"
                                        data-jumlah="Rp {{ number_format($totDayaguna, 0, ',', '.') }}"
                                        data-keterangan="Penyaluran program pemberdayaan produktif (Z-Mart, Z-Chicken, peternakan, beasiswa, dan infrastruktur pendidikan).">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang2.data-master.index', ['modul' => 'pendayagunaan']) }}" class="btn btn-sm btn-outline-warning py-0 px-2 text-dark" title="Buka Arsip Pendayagunaan">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>
                        <tr class="fw-bold laporan-filter-row" data-bagian="penyaluran" style="background-color: #F8ECD2;">
                            <td class="ps-4 py-3" style="color: #8C6212;">TOTAL PENYALURAN PROGRAM ZIS</td>
                            <td class="text-end py-3 fs-6" style="color: #8C6212;">Rp {{ number_format($totPenyaluran, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <a href="{{ route('bidang3.asnaf.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-outline-warning py-0 px-2 text-dark" title="Rekapitulasi Penyaluran GIS">
                                    <i class="bi bi-pie-chart me-1"></i>GIS
                                </a>
                                <a href="{{ route('bidang3.program.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-outline-warning py-0 px-2 text-dark" title="Realisasi 5 Program">
                                    <i class="bi bi-grid-3x3-gap me-1"></i>5 Program
                                </a>
                            </td>
                        </tr>

                        <!-- Kas Amil -->
                        <tr class="laporan-filter-row" data-bagian="amil" style="background-color: #FDF2F2;">
                            <td class="ps-4 text-dark fw-bold py-2" colspan="3">
                                <i class="bi bi-cash me-2 text-danger"></i>C. PENGELUARAN OPERASIONAL AMIL (BIDANG 3)
                            </td>
                        </tr>
                        <tr class="laporan-filter-row" data-bagian="amil">
                            <td class="ps-5 py-3">1. Beban Operasional Pengelolaan & Hak Amil</td>
                            <td class="text-end text-danger fw-bold">Rp {{ number_format($totAmilKeluar, 0, ',', '.') }}</td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-arus-kas"
                                        title="Rincian Pos"
                                        data-judul="Beban Operasional Pengelolaan & Hak Amil"
                                        data-bagian="C. Pengeluaran Amil"
                                        data-sumber="Bidang 3: Kas & Bank Amil"
                                        data-jumlah="Rp {{ number_format($totAmilKeluar, 0, ',', '.') }}"
                                        data-keterangan="Beban operasional amil pengelola zakat (maksimal 1/8 atau 12,5% dari perolehan zakat).">
                                    <i class="bi bi-eye me-1"></i>Rincian
                                </button>
                                <a href="{{ route('bidang3.amil.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-outline-danger py-0 px-2" title="Buka Buku Kas & Bank Amil">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Arsip
                                </a>
                            </td>
                        </tr>

                        <!-- Saldo Akhir -->
                        <tr class="fw-bold fs-6" style="background-color: #EBF3FE;">
                            <td class="ps-4 py-3 text-dark">
                                <i class="bi bi-calculator me-2 text-primary"></i>SURPLUS / (DEFISIT) BERSIH PENERIMAAN & PENYALURAN
                            </td>
                            <td class="text-end py-3 {{ $surplusDefisit >= 0 ? 'text-primary' : 'text-danger' }}">
                                Rp {{ number_format($surplusDefisit, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary py-0 px-2 btn-detail-arus-kas"
                                        title="Kalkulasi Bersih"
                                        data-judul="Surplus / Defisit Bersih Arus Kas"
                                        data-bagian="Rekapitulasi Bersih"
                                        data-sumber="Kalkulasi Otomatis (Penerimaan - Penyaluran)"
                                        data-jumlah="Rp {{ number_format($surplusDefisit, 0, ',', '.') }}"
                                        data-keterangan="Total Penerimaan ZIS (Rp {{ number_format($totPenerimaan, 0, ',', '.') }}) dikurangi Total Penyaluran ZIS (Rp {{ number_format($totPenyaluran, 0, ',', '.') }}). {{ $surplusDefisit >= 0 ? 'Surplus penambahan kas berjalan.' : 'Defisit kas berjalan.' }}">
                                    <i class="bi bi-info-circle me-1"></i>Detail
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pos Arus Kas -->
<div class="modal fade" id="modalDetailArusKas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="detailArusKasJudul">Detail Pos Arus Kas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-sm mb-0">
                    <tr>
                        <th class="bg-light" style="width: 35%;">Bagian Laporan</th>
                        <td id="detailArusKasBagian" class="fw-semibold"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Pos Rekening</th>
                        <td id="detailArusKasNama" class="fw-bold text-dark"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Jumlah Tercatat</th>
                        <td id="detailArusKasJumlah" class="fw-bold text-success fs-6"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Sumber Integrasi</th>
                        <td id="detailArusKasSumber" class="text-muted"></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Keterangan</th>
                        <td id="detailArusKasKeterangan" class="small"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.laporan-table-card').forEach(card => {
        const searchInput = card.querySelector('.laporan-search-input');
        const bagianSel = card.querySelector('.laporan-bagian-filter');
        const resetBtn = card.querySelector('.laporan-reset-btn');
        const rows = card.querySelectorAll('.laporan-filter-row');

        function applyFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const bg = bagianSel?.value || '';
            rows.forEach(r => {
                const textMatch = !q || r.textContent.toLowerCase().includes(q);
                const bgMatch = !bg || r.dataset.bagian === bg;
                r.style.display = (textMatch && bgMatch) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilter);
        bagianSel?.addEventListener('change', applyFilter);
        resetBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (bagianSel) bagianSel.value = '';
            applyFilter();
        });
    });

    const detailModalEl = document.getElementById('modalDetailArusKas');
    if (detailModalEl) {
        const detailModal = new bootstrap.Modal(detailModalEl);
        document.querySelectorAll('.btn-detail-arus-kas').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('detailArusKasJudul').textContent = this.dataset.judul || 'Detail Pos Arus Kas';
                document.getElementById('detailArusKasBagian').textContent = this.dataset.bagian || '-';
                document.getElementById('detailArusKasNama').textContent = this.dataset.judul || '-';
                document.getElementById('detailArusKasJumlah').textContent = this.dataset.jumlah || '-';
                document.getElementById('detailArusKasSumber').textContent = this.dataset.sumber || '-';
                document.getElementById('detailArusKasKeterangan').textContent = this.dataset.keterangan || '-';
                detailModal.show();
            });
        });
    }
});
</script>
@endpush
@endsection
