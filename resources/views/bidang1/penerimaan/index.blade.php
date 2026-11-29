@extends('layouts.app')

@section('title', 'Arsip Penerimaan ZIS - SIAPZ')
@section('page_title', 'Bidang 1: Arsip Penerimaan ZIS Bulanan')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card page-header-card border-0 mb-3 text-white shadow-sm" style="background: linear-gradient(135deg, var(--baznas-dark-green) 0%, var(--baznas-green) 100%);">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-wallet2 me-1"></i> Pengumpulan & Penerimaan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Laporan Arsip Penerimaan ZIS Bulanan</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi transaksi penerimaan zakat maal, infak, sedekah, dan infak terikat yang telah tuntas diterima BAZNAS. Konfirmasi kuitansi muzaki terintegrasi langsung di tiap baris arsip.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <a href="{{ route('bidang1.penerimaan.print', request()->all()) }}" target="_blank" class="btn btn-gold btn-sm shadow-sm px-3">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Laporan
                    </a>
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.penerimaan.create') }}" class="btn btn-light btn-sm fw-bold shadow-sm px-3" style="color: var(--baznas-dark-green);">
                            <i class="bi bi-plus-circle-fill me-1"></i> Input Arsip Baru
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Operasional -->
    <div class="hint-box mb-4 shadow-sm">
        <i class="bi bi-info-circle-fill text-success fs-5"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Pengelolaan Arsip Penerimaan:</strong>
            <span class="text-secondary small">
                Modul ini mendokumentasikan penerimaan kas ZIS bulanan. Konfirmasi kuitansi muzaki dapat dilihat dengan mengklik tombol <strong>Konfirmasi Kuitansi Muzaki</strong> pada setiap baris. Gunakan filter pencarian atau periode untuk mempermudah audit dan cetak rekapitulasi.
            </span>
        </div>
    </div>

    <!-- Pusat Data & Integrasi Excel -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Pusat Integrasi Data Excel</h6>
                    <small class="text-muted">Unduh rekapitulasi arsip penerimaan atau impor data massal dari file Excel / CSV.</small>
                </div>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-2 shadow-sm" href="{{ route('excel.export', 'penerimaan') }}">
                    <i class="bi bi-download me-1"></i> Unduh Format / Ekspor Data (.xlsx)
                </a>
            </div>
        </div>
        @if(auth()->user()->canEditBidang('1'))
        <div class="card-body bg-light-subtle p-3 p-md-4">
            <div class="row g-3">
                <div class="col-lg-12">
                    <form method="POST" action="{{ route('bidang1.penerimaan.import-flexible') }}" enctype="multipart/form-data" class="bg-white p-3 rounded border shadow-xs">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label fw-bold text-dark mb-0 small">
                                <i class="bi bi-cloud-arrow-up-fill text-success me-1"></i> Unggah Berkas Excel (.xlsx, .xls, .csv)
                            </label>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                <i class="bi bi-magic me-1"></i> Deteksi Header Cerdas Otomatis
                            </span>
                        </div>

                        <div class="row g-2 align-items-center">
                            <div class="col-md-9 col-sm-8">
                                <input type="file" name="excel" class="form-control @error('excel') is-invalid @enderror" accept=".xlsx,.xls,.csv" required>
                            </div>
                            <div class="col-md-3 col-sm-4">
                                <button type="submit" class="btn btn-baznas w-100 fw-semibold">
                                    <i class="bi bi-upload me-1"></i> Impor Sekarang
                                </button>
                            </div>
                        </div>

                        @error('excel')
                            <div class="alert alert-danger d-flex align-items-center gap-2 mt-3 mb-2 py-2 px-3 small border-danger">
                                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger flex-shrink-0"></i>
                                <div><strong>Gagal Mengimpor:</strong> {{ $message }}</div>
                            </div>
                        @enderror

                        <div class="mt-3 pt-2 border-top">
                            <div class="row g-2 align-items-center">
                                <div class="col-12 col-md-auto text-muted small fw-semibold">
                                    Format Kolom Dikenali:
                                </div>
                                <div class="col-12 col-md d-flex flex-wrap gap-1 align-items-center">
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Wajib">
                                        * Tanggal Penerimaan
                                    </span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Wajib (otomatis jika kosong)">
                                        * No. Bukti / Transaksi
                                    </span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Wajib">
                                        * Keterangan / Uraian
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        Zakat
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        Infak
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        Infak Terikat
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        Jumlah Muzaki
                                    </span>
                                </div>
                            </div>
                            <div class="form-text mt-1 text-muted small">
                                <i class="bi bi-check2-circle text-success"></i> Sistem cerdas otomatis mencari baris header meskipun terdapat kop surat / judul, mendukung format tanggal Indonesia, otomatis membersihkan titik koma nominal, dan mengabaikan baris ringkasan (Total/Jumlah).
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.penerimaan.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-4 col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Transaksi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Nomor bukti, uraian penerimaan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-lg-3 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan Penerimaan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-lg-3 col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-lg-2 col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-baznas w-100 fw-semibold" title="Terapkan Filter">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'bulan']))
                        <a href="{{ route('bidang1.penerimaan.index', ['tahun' => $tahun]) }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Rekapitulasi Totals (Statistik Utama) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #EAF5F0; border-left: 4px solid #1E6B52 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Zakat Maal</span>
                        <i class="bi bi-cash-stack text-success"></i>
                    </div>
                    <div class="fs-6 fw-bold text-success text-truncate" title="Rp {{ number_format($totalZakat, 0, ',', '.') }}">
                        Rp {{ number_format($totalZakat, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #EBF5FF; border-left: 4px solid #3F83F8 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Total Infak</span>
                        <i class="bi bi-wallet-fill text-primary"></i>
                    </div>
                    <div class="fs-6 fw-bold text-primary text-truncate" title="Rp {{ number_format($totalInfak, 0, ',', '.') }}">
                        Rp {{ number_format($totalInfak, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #FEF8EC; border-left: 4px solid #D9A441 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Infak Terikat</span>
                        <i class="bi bi-bookmark-star-fill text-warning"></i>
                    </div>
                    <div class="fs-6 fw-bold text-warning-emphasis text-truncate" title="Rp {{ number_format($totalInfakTerikat, 0, ',', '.') }}">
                        Rp {{ number_format($totalInfakTerikat, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #FDF2F2; border-left: 4px solid #E02424 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-bold">Grand Total</span>
                        <i class="bi bi-gem text-danger"></i>
                    </div>
                    <div class="fs-6 fw-bold text-danger text-truncate" title="Rp {{ number_format($grandTotal, 0, ',', '.') }}">
                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #F0FDF4; border-left: 4px solid #16A34A !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Muzaki</span>
                        <i class="bi bi-people-fill text-success"></i>
                    </div>
                    <div class="fs-6 fw-bold text-dark">
                        {{ number_format($totalMuzaki, 0, ',', '.') }} <span class="small fw-normal text-muted">Org</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100 rounded-3" style="background-color: #F8FAFC; border-left: 4px solid #64748B !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-muted small fw-semibold">Total Arsip</span>
                        <i class="bi bi-archive-fill text-secondary"></i>
                    </div>
                    <div class="fs-6 fw-bold text-dark">
                        {{ number_format($penerimaans->total(), 0, ',', '.') }} <span class="small fw-normal text-muted">Trx</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'penerimaan',
        'label' => 'Arsip Penerimaan ZIS Bulanan',
        'filterTahun' => $tahun
    ])

    <!-- Data Table -->
    <div class="card card-custom shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h6 class="mb-0 fw-bold text-dark">
                <i class="bi bi-table me-1 text-success"></i> Daftar Arsip Penerimaan ZIS Bulanan
            </h6>
            <span class="badge bg-light text-muted border">
                Menampilkan {{ $penerimaans->firstItem() ?? 0 }} - {{ $penerimaans->lastItem() ?? 0 }} dari {{ $penerimaans->total() }} data
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle" data-bulk-resource="penerimaan" style="min-width: 1200px;">
                    <thead style="background-color: #14532D; color: #FFFFFF;">
                        <tr>
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="px-3 py-3 text-center text-white" style="width: 50px;">No</th>
                            <th class="px-3 py-3 text-center text-white" style="width: 110px;">Tanggal</th>
                            <th class="px-3 py-3 text-white" style="width: 150px;">No. Bukti</th>
                            <th class="px-3 py-3 text-white">Keterangan / Uraian</th>
                            <th class="px-3 py-3 text-end text-white" style="width: 140px;">Zakat</th>
                            <th class="px-3 py-3 text-end text-white" style="width: 140px;">Infak</th>
                            <th class="px-3 py-3 text-end text-white" style="width: 150px;">Infak Terikat</th>
                            <th class="px-3 py-3 text-end text-white" style="width: 150px;">Total</th>
                            <th class="px-3 py-3 text-center text-white" style="width: 80px;">Muzaki</th>
                            <th class="px-3 py-3 text-center text-white" style="width: 80px;">Bukti</th>
                            <th class="px-3 py-3 text-center text-white" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penerimaans as $index => $item)
                            <tr>
                                <td class="text-center px-3 py-2">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $item->id }}">
                                </td>
                                <td class="text-center px-3 py-2 fw-semibold text-muted">{{ $penerimaans->firstItem() + $index }}</td>
                                <td class="text-center px-3 py-2 text-nowrap">
                                    <span class="badge bg-light text-dark border">
                                        {{ \Carbon\Carbon::parse($item->tanggal_penerimaan)->isoFormat('DD MMM YYYY') }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 fw-bold text-dark font-monospace">{{ $item->nomor_bukti }}</td>
                                <td class="px-3 py-2">{{ Str::limit($item->keterangan, 85) }}</td>
                                <td class="text-end px-3 py-2 font-monospace">{{ number_format($item->jumlah_zakat, 0, ',', '.') }}</td>
                                <td class="text-end px-3 py-2 font-monospace">{{ number_format($item->jumlah_infak, 0, ',', '.') }}</td>
                                <td class="text-end px-3 py-2 font-monospace">{{ number_format($item->jumlah_infak_terikat, 0, ',', '.') }}</td>
                                <td class="text-end px-3 py-2 fw-bold text-success font-monospace">Rp {{ number_format($item->total_penerimaan, 0, ',', '.') }}</td>
                                <td class="text-center px-3 py-2">
                                    <span class="badge bg-secondary-subtle text-secondary border">
                                        {{ $item->jumlah_muzaki }}
                                    </span>
                                </td>
                                <td class="text-center px-3 py-2">
                                    @if($item->file_bukti)
                                        <a href="{{ route('arsip.file', ['path' => $item->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-xs" title="Unduh / Lihat Berkas Bukti">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-center px-3 py-2">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bidang1.penerimaan.show', $item) }}" class="btn btn-light border text-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->canEditBidang('1'))
                                            <a href="{{ route('bidang1.penerimaan.edit', $item) }}" class="btn btn-light border text-warning" title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.penerimaan.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip penerimaan ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-light border text-danger" title="Hapus Data">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            <!-- Sub Panel Konfirmasi Kuitansi Muzaki -->
                            <tr class="bg-light">
                                <td colspan="12" class="p-0 border-bottom">
                                    <div class="px-3 py-2 bg-light-subtle">
                                        <button class="btn btn-sm btn-outline-secondary konfirmasi-toggle w-100 text-start d-flex align-items-center justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#konfirmasi-{{ $item->id }}" aria-expanded="false">
                                            <span>
                                                <i class="bi bi-chevron-down me-2 text-success"></i>
                                                <strong>Konfirmasi Kuitansi Muzaki</strong> 
                                                <span class="badge bg-secondary ms-1">{{ $item->konfirmasi->count() }} kwitansi</span>
                                            </span>
                                            <span class="small text-muted">Klik untuk buka/tutup rincian kuitansi</span>
                                        </button>
                                        <div class="collapse mt-2 pt-2 border-top" id="konfirmasi-{{ $item->id }}">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="small text-muted fw-bold">Daftar Kuitansi Terkait Nomor Bukti {{ $item->nomor_bukti }}:</span>
                                                @if(auth()->user()->canEditBidang('1'))
                                                    <a href="{{ route('bidang1.konfirmasi.create', ['penerimaan_id' => $item->id]) }}" class="btn btn-sm btn-success py-1 px-2 fw-semibold shadow-xs">
                                                        <i class="bi bi-plus-circle me-1"></i> Tambah Konfirmasi
                                                    </a>
                                                @endif
                                            </div>
                                            @if($item->konfirmasi->isNotEmpty())
                                                <div class="table-responsive bg-white rounded border">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="text-center py-2" style="width: 45px;">No</th>
                                                                <th class="py-2" style="width: 110px;">Tanggal</th>
                                                                <th class="py-2">Muzaki</th>
                                                                <th class="py-2" style="width: 150px;">No. Kuitansi</th>
                                                                <th class="py-2" style="width: 120px;">Media</th>
                                                                <th class="py-2" style="width: 110px;">Status</th>
                                                                <th class="py-2">Catatan</th>
                                                                <th class="text-center py-2" style="width: 70px;">Berkas</th>
                                                                @if(auth()->user()->canEditBidang('1'))
                                                                    <th class="text-center py-2 pe-2" style="width: 80px;">Aksi</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($item->konfirmasi as $kIdx => $konf)
                                                                <tr>
                                                                    <td class="text-center py-2 text-muted">{{ $kIdx + 1 }}</td>
                                                                    <td class="text-center py-2 text-nowrap">{{ $konf->tanggal_konfirmasi ? \Carbon\Carbon::parse($konf->tanggal_konfirmasi)->isoFormat('DD MMM YYYY') : '—' }}</td>
                                                                    <td class="py-2 fw-semibold">{{ $konf->muzaki?->name ?? '—' }}</td>
                                                                    <td class="py-2 font-monospace">{{ $konf->nomor_bukti ?: '—' }}</td>
                                                                    <td class="py-2">{{ ucfirst(str_replace('_', ' ', $konf->media_konfirmasi ?? '-')) }}</td>
                                                                    <td class="py-2">
                                                                        <span class="badge {{ $konf->status == 'terkirim' ? 'bg-success-subtle text-success border-success-subtle' : ($konf->status == 'tertunda' ? 'bg-warning-subtle text-dark border-warning-subtle' : 'bg-danger-subtle text-danger border-danger-subtle') }} border">
                                                                            {{ ucfirst($konf->status ?? '-') }}
                                                                        </span>
                                                                    </td>
                                                                    <td class="py-2 text-truncate" style="max-width: 200px;">{{ $konf->catatan ?: '—' }}</td>
                                                                    <td class="text-center py-2">
                                                                        @if($konf->file_kuitansi)
                                                                            <a href="{{ route('arsip.file', ['path' => $konf->file_kuitansi]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-0" title="Unduh Kuitansi">
                                                                                <i class="bi bi-file-earmark-pdf"></i>
                                                                            </a>
                                                                        @else
                                                                            <span class="text-muted small">—</span>
                                                                        @endif
                                                                    </td>
                                                                    @if(auth()->user()->canEditBidang('1'))
                                                                        <td class="text-center py-2 pe-2">
                                                                            <div class="btn-group btn-group-sm">
                                                                                <a href="{{ route('bidang1.konfirmasi.edit', $konf) }}" class="btn btn-light border text-warning px-2 py-0" title="Edit">
                                                                                    <i class="bi bi-pencil-square"></i>
                                                                                </a>
                                                                                <form action="{{ route('bidang1.konfirmasi.destroy', $konf) }}" method="POST" onsubmit="return confirm('Hapus konfirmasi kuitansi ini?');" class="d-inline">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                    <button class="btn btn-light border text-danger px-2 py-0" title="Hapus">
                                                                                        <i class="bi bi-trash"></i>
                                                                                    </button>
                                                                                </form>
                                                                            </div>
                                                                        </td>
                                                                    @endif
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="p-2 text-center text-muted small bg-white rounded border">
                                                    Belum ada kuitansi konfirmasi yang dihubungkan dengan transaksi ini.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                                    <div class="fw-bold fs-6">Belum ada arsip penerimaan yang sesuai.</div>
                                    <span class="small text-secondary">Silakan ubah filter periode atau lakukan input / impor data Excel di atas.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($penerimaans->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $penerimaans->links() }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Rotasi ikon chevron saat panel dibuka/tutup
    document.querySelectorAll('.konfirmasi-toggle').forEach(function(btn) {
        var targetId = btn.getAttribute('data-bs-target');
        var target = document.querySelector(targetId);
        if (!target) return;

        target.addEventListener('show.bs.collapse', function() {
            var chevron = btn.querySelector('.bi-chevron-down, .bi-chevron-up');
            if (chevron) {
                chevron.classList.remove('bi-chevron-down');
                chevron.classList.add('bi-chevron-up');
            }
        });
        target.addEventListener('hide.bs.collapse', function() {
            var chevron = btn.querySelector('.bi-chevron-down, .bi-chevron-up');
            if (chevron) {
                chevron.classList.remove('bi-chevron-up');
                chevron.classList.add('bi-chevron-down');
            }
        });
    });
</script>
@endpush
@endsection
