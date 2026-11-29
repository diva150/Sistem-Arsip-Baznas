@extends('layouts.app')

@section('title', 'Arsip Potongan ZIS OPD - SIAPZ')
@section('page_title', 'Bidang 1: Potongan ZIS OPD Pemkot Gorontalo')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-buildings-fill me-1"></i> ZIS ASN Pemerintah Kota
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Potongan Zakat & Infak ASN per OPD</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi payroll pemotongan zakat profesi dan infak ASN Organisasi Perangkat Daerah Kota Gorontalo.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.opd.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Input Potongan OPD
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4 shadow-sm">
        <i class="bi bi-info-circle-fill text-success fs-5"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Potongan ZIS OPD:</strong>
            <span class="text-secondary small">Halaman ini merekam data potongan zakat profesi (2,5%) dan infak dari aparatur sipil negara (ASN) Pemkot Gorontalo per dinas/badan. Semua data yang tersimpan atau diimpor otomatis masuk ke <strong>Data Master Muzaki</strong> dan dapat dikelola dengan mudah.</span>
        </div>
    </div>

    <!-- Pusat Data & Integrasi Excel Potongan ZIS OPD (Format Fleksibel) -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Integrasi Data Excel Potongan ZIS OPD (Format Fleksibel)</h6>
                    <small class="text-muted">Dukungan format bebas: lewati judul dokumen, deteksi kolom cerdas, otomatis masuk Master Muzaki.</small>
                </div>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-2 shadow-sm" href="{{ route('excel.export', 'opd') }}">
                    <i class="bi bi-download me-1"></i> Unduh Rekap Data (.xlsx)
                </a>
            </div>
        </div>
        @if(auth()->user()->canEditBidang('1'))
        <div class="card-body bg-light-subtle p-3 p-md-4">
            <form method="POST" action="{{ route('bidang1.opd.import-flexible') }}" enctype="multipart/form-data" class="bg-white p-3 rounded border shadow-xs">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label fw-bold text-dark mb-0 small">
                        <i class="bi bi-cloud-arrow-up-fill text-success me-1"></i> Unggah Berkas Excel/CSV Potongan OPD
                    </label>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-magic me-1"></i> Detektor Header & Kolom Fleksibel
                    </span>
                </div>

                <div class="row g-2 align-items-center mb-2">
                    <div class="col-md-3 col-sm-6">
                        <select name="opd_id" class="form-select form-select-sm" title="Default OPD jika di file tidak ada kolom OPD">
                            <option value="">-- Deteksi Otomatis OPD --</option>
                            @foreach($opds as $o)
                                <option value="{{ $o->id }}" {{ $opdId == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-3">
                        <select name="bulan" class="form-select form-select-sm" title="Default Bulan">
                            <option value="">-- Bulan File --</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ ($bulan ?: date('n')) == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-3">
                        <select name="tahun" class="form-select form-select-sm" title="Default Tahun">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-8">
                        <input type="file" name="excel" class="form-control form-control-sm @error('excel') is-invalid @enderror" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <button type="submit" class="btn btn-baznas btn-sm w-100 fw-semibold">
                            <i class="bi bi-upload me-1"></i> Impor Fleksibel
                        </button>
                    </div>
                </div>

                @error('excel')
                    <div class="alert alert-danger d-flex align-items-center gap-2 mt-2 mb-2 py-2 px-3 small border-danger">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger flex-shrink-0"></i>
                        <div><strong>Gagal Mengimpor:</strong> {{ $message }}</div>
                    </div>
                @enderror

                <div class="mt-2 pt-2 border-top">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-auto text-muted small fw-semibold">
                            Format Fleksibel yang Dikenali:
                        </div>
                        <div class="col-12 col-md d-flex flex-wrap gap-1 align-items-center">
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Nama ASN / Pegawai / Muzaki
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Dinas / Instansi OPD
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Penghasilan / Gaji / TPP
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Zakat Profesi (2,5%)
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Potongan Infak
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Total ZIS
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Tanggal / Periode
                            </span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.opd.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Data</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nama pegawai, keterangan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Instansi / OPD</label>
                    <select name="opd_id" class="form-select">
                        <option value="">Semua Instansi OPD</option>
                        @foreach($opds as $o)
                            <option value="{{ $o->id }}" {{ $opdId == $o->id ? 'selected' : '' }}>{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Terapkan
                    </button>
                    @if(request()->hasAny(['search', 'opd_id', 'bulan']))
                        <a href="{{ route('bidang1.opd.index', ['tahun' => $tahun]) }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #6C757D !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Penghasilan ASN</small>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">Rp {{ number_format($totalGaji, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Potongan Zakat</small>
                <h4 class="fw-bold mb-0 text-success" style="font-size: 1.35rem;">Rp {{ number_format($totalZakat, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-gold) !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Potongan Infak</small>
                <h4 class="fw-bold mb-0 text-warning" style="font-size: 1.35rem;">Rp {{ number_format($totalInfak, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-medium-green) !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total ZIS Masuk</small>
                <h4 class="fw-bold mb-0" style="color: var(--baznas-dark-green); font-size: 1.35rem;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'opd',
        'label' => 'Arsip Potongan ZIS OPD',
        'filterTahun' => $tahun
    ])

    <!-- Table per PRD -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-buildings text-success me-2"></i>Daftar Potongan ZIS OPD ({{ $potongans->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="opd">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">Nama OPD</th>
                            <th class="py-3 text-white">Periode</th>
                            <th class="py-3 text-white">Nama Pegawai / Rekap</th>
                            <th class="text-end py-3 text-white">Penghasilan</th>
                            <th class="text-end py-3 text-white">Zakat</th>
                            <th class="text-end py-3 text-white">Infak</th>
                            <th class="text-end py-3 text-white">Total ZIS</th>
                            <th class="py-3 text-white">Keterangan</th>
                            <th class="text-center py-3 text-white">Berkas</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($potongans as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $potongans->firstItem() + $index }}</td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->opd?->name ?? '-' }}</div>
                                    <small class="text-muted font-monospace">{{ $row->opd?->code }}</small>
                                </td>
                                <td class="py-3 text-nowrap">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        {{ \Carbon\Carbon::create()->month($row->bulan)->isoFormat('MMM') }} {{ $row->tahun }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $row->nama_pegawai ?: 'Semua ASN (Rekapitulasi)' }}</div>
                                </td>
                                <td class="text-end py-3 text-muted">
                                    {{ $row->penghasilan_kotor > 0 ? 'Rp ' . number_format($row->penghasilan_kotor, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end py-3 text-success fw-bold">
                                    Rp {{ number_format($row->potongan_zakat, 0, ',', '.') }}
                                </td>
                                <td class="text-end py-3 text-primary fw-bold">
                                    Rp {{ number_format($row->potongan_infak, 0, ',', '.') }}
                                </td>
                                <td class="text-end py-3 fw-bold" style="color: var(--baznas-dark-green); font-size: 1rem;">
                                    Rp {{ number_format($row->total_potongan, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-muted small" style="max-width: 200px;">{{ Str::limit($row->keterangan, 35) ?: '-' }}</td>
                                <td class="text-center py-3">
                                    @if($row->file_bukti)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-sm" title="Unduh Berkas Rekap">
                                             <i class="bi bi-file-earmark-arrow-down"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if(auth()->user()->canEditBidang('1'))
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang1.opd.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.opd.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data potongan OPD ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border">Lihat Saja</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center py-5 text-muted">
                                    <i class="bi bi-buildings fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada data potongan ZIS OPD pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($potongans->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $potongans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
