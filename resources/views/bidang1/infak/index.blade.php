@extends('layouts.app')

@section('title', 'Arsip Infak Terikat & Tidak Terikat - SIAPZ')
@section('page_title', 'Bidang 1: Arsip Infak Terikat & Tidak Terikat')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-gift-fill me-1"></i> Pengumpulan Infak & Sedekah
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Infak Terikat & Tidak Terikat</h3>
                    <p class="mb-0 text-white-50 small">Pencatatan khusus penghimpunan infak terikat (peruntukan/DSAR) dan infak bebas/sedekah umum BAZNAS Kota Gorontalo.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.infak.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Catat Infak Baru
                        </a>
                    @endif
                    <a href="{{ route('bidang1.infak.export', ['tahun' => $tahun, 'bulan' => $bulan, 'jenis' => $jenis]) }}" class="btn btn-outline-light btn-sm shadow-sm">
                        <i class="bi bi-download me-1"></i> Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4 shadow-sm">
        <i class="bi bi-info-circle-fill text-success fs-5"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Modul Infak Terikat & Tidak Terikat:</strong>
            <span class="text-secondary small">
                <strong>Infak Terikat</strong> merupakan titipan infak dari donatur dengan amanah peruntukan khusus (seperti donasi bencana, renovasi masjid, beasiswa khusus/DSAR). Sedangkan <strong>Infak Tidak Terikat</strong> adalah sedekah/infak umum tanpa batasan peruntukan. Seluruh data dapat dicari, disaring, dan terintegrasi otomatis dengan Data Master Muzaki.
            </span>
        </div>
    </div>

    <!-- Pusat Data & Integrasi Excel Infak (Format Fleksibel) -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Integrasi Data Excel Infak (Format Fleksibel)</h6>
                    <small class="text-muted">Dukungan format bebas: otomatis mendeteksi kolom tanggal, nomor bukti, keterangan, dan nominal infak.</small>
                </div>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-2 shadow-sm" href="{{ route('bidang1.infak.export', ['tahun' => $tahun]) }}">
                    <i class="bi bi-download me-1"></i> Unduh Rekap (.xlsx)
                </a>
            </div>
        </div>
        @if(auth()->user()->canEditBidang('1'))
        <div class="card-body bg-light-subtle p-3 p-md-4">
            <form method="POST" action="{{ route('bidang1.infak.import-flexible') }}" enctype="multipart/form-data" class="bg-white p-3 rounded border shadow-xs">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label fw-bold text-dark mb-0 small">
                        <i class="bi bi-cloud-arrow-up-fill text-success me-1"></i> Unggah Berkas Excel/CSV Penerimaan Infak
                    </label>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-magic me-1"></i> Detektor Format Cerdas
                    </span>
                </div>

                <div class="row g-2 align-items-center">
                    <div class="col-md-9 col-sm-8">
                        <input type="file" name="excel" class="form-control form-control-sm @error('excel') is-invalid @enderror" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="col-md-3 col-sm-4">
                        <button type="submit" class="btn btn-baznas btn-sm w-100 fw-semibold">
                            <i class="bi bi-upload me-1"></i> Impor Fleksibel
                        </button>
                    </div>
                </div>

                @error('excel')
                    <div class="alert alert-danger d-flex align-items-center gap-2 mt-2 mb-0 py-2 px-3 small border-danger">
                        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger flex-shrink-0"></i>
                        <div><strong>Gagal Mengimpor:</strong> {{ $message }}</div>
                    </div>
                @enderror

                <div class="mt-2 pt-2 border-top">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-auto text-muted small fw-semibold">
                            Format Kolom yang Dikenali:
                        </div>
                        <div class="col-12 col-md d-flex flex-wrap gap-1 align-items-center">
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Tanggal</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nomor Bukti</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Uraian / Keterangan</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Infak Tidak Terikat (Rp)</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Infak Terikat (Rp)</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Total (Rp)</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- Summary Box Statistik Infak -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Infak Terikat (Khusus)</small>
                <h4 class="fw-bold mb-0 text-primary" style="font-size: 1.3rem;">Rp {{ number_format($totalTerikat, 0, ',', '.') }}</h4>
                <small class="text-muted">Amanah Program Spesifik</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Infak Bebas (Umum)</small>
                <h4 class="fw-bold mb-0 text-success" style="font-size: 1.3rem;">Rp {{ number_format($totalTidakTerikat, 0, ',', '.') }}</h4>
                <small class="text-muted">Sedekah & Infak Bebas</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-gold) !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Infak Masuk</small>
                <h4 class="fw-bold mb-0 text-warning" style="font-size: 1.3rem;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h4>
                <small class="text-muted">Akumulasi Periode Terpilih</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #6C757D !important;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Transaksi</small>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.3rem;">{{ number_format($totalTransaksi) }}</h4>
                <small class="text-muted">Catatan Transaksi</small>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4 shadow-sm">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.infak.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Infak</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nomor bukti, uraian, peruntukan..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Jenis Infak</label>
                    <select name="jenis" class="form-select" onchange="this.form.submit()">
                        <option value="semua" {{ $jenis == 'semua' ? 'selected' : '' }}>Semua Jenis Infak</option>
                        <option value="terikat" {{ $jenis == 'terikat' ? 'selected' : '' }}>Khusus: Infak Terikat (DSAR)</option>
                        <option value="tidak_terikat" {{ $jenis == 'tidak_terikat' ? 'selected' : '' }}>Umum: Infak Tidak Terikat</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select" onchange="this.form.submit()">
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
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        @for($y = date('Y') + 1; $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-1 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'bulan', 'jenis']))
                        <a href="{{ route('bidang1.infak.index', ['tahun' => $tahun]) }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'penerimaan',
        'label' => 'Arsip Transaksi Infak',
        'filterTahun' => $tahun
    ])

    <!-- Table Infak -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-gift text-success me-2"></i>Daftar Transaksi Infak ({{ $infaks->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="penerimaan">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">No. Bukti</th>
                            <th class="py-3 text-white">Tanggal</th>
                            <th class="py-3 text-white">Kategori Infak</th>
                            <th class="py-3 text-white">Uraian / Peruntukan</th>
                            <th class="text-end py-3 text-white">Infak Bebas</th>
                            <th class="text-end py-3 text-white">Infak Terikat</th>
                            <th class="text-end py-3 text-white">Total Nilai</th>
                            <th class="text-center py-3 text-white">Berkas</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($infaks as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $infaks->firstItem() + $index }}</td>
                                <td class="py-3">
                                    <span class="fw-bold text-dark font-monospace">{{ $row->nomor_bukti }}</span>
                                </td>
                                <td class="py-3 text-nowrap">
                                    {{ $row->tanggal_penerimaan ? $row->tanggal_penerimaan->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-3">
                                    @if($row->jumlah_infak_terikat > 0)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                            <i class="bi bi-lock-fill me-1"></i> Infak Terikat
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                            <i class="bi bi-unlock-fill me-1"></i> Infak Bebas
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3" style="max-width: 250px;">
                                    <div class="text-dark fw-semibold text-truncate">{{ $row->keterangan }}</div>
                                </td>
                                <td class="text-end py-3 text-success fw-bold">
                                    {{ $row->jumlah_infak > 0 ? 'Rp ' . number_format($row->jumlah_infak, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end py-3 text-primary fw-bold">
                                    {{ $row->jumlah_infak_terikat > 0 ? 'Rp ' . number_format($row->jumlah_infak_terikat, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end py-3 fw-bold text-nowrap" style="color: var(--baznas-dark-green); font-size: 1rem;">
                                    Rp {{ number_format($row->jumlah_infak + $row->jumlah_infak_terikat, 0, ',', '.') }}
                                </td>
                                <td class="text-center py-3">
                                    @if($row->file_bukti)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-sm" title="Unduh Berkas Bukti">
                                            <i class="bi bi-file-earmark-arrow-down"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if(auth()->user()->canEditBidang('1'))
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang1.infak.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.infak.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data infak ini?');" class="d-inline">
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
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="bi bi-gift fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada data arsip infak pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($infaks->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $infaks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
