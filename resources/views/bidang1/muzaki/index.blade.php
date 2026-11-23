@extends('layouts.app')

@section('title', 'Data Master Muzaki - SIMBAZ')
@section('page_title', 'Bidang 1: Direktori Master Muzaki')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-person-lines-fill me-1"></i> Basis Data Muzaki Terintegrasi
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Direktori Master Muzaki & Munfiq</h3>
                    <p class="mb-0 text-white-50 small">Pusat data terpadu seluruh muzaki (Zakat Fitrah, Potongan ASN OPD, dan ZIS Bulanan) dengan filter spesifik.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
                    <form action="{{ route('bidang1.muzaki.sync') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm shadow-sm text-dark fw-semibold" title="Tarik dan perbarui data dari seluruh tabel penerimaan">
                            <i class="bi bi-arrow-repeat text-success me-1"></i> Sinkron Semua Data
                        </button>
                    </form>
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.muzaki.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Muzaki Baru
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
            <strong class="d-block mb-1 text-dark">Petunjuk Direktori Master Muzaki:</strong>
            <span class="text-secondary small">Seluruh transaksi dari <strong>Penerimaan ZIS Bulanan</strong>, <strong>Potongan ZIS OPD</strong>, dan <strong>Zakat Fitrah</strong> secara otomatis tersinkronisasi ke dalam tabel Data Master Muzaki ini. Anda dapat menyaring data berdasarkan <em>Kegiatan RKAT</em>, <em>Via Asal Setoran</em>, <em>Kategori Muzaki</em>, maupun <em>Instansi OPD</em>.</span>
        </div>
    </div>

    <!-- Summary Box Statistik Master Muzaki -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.72rem;">Total Muzaki</small>
                <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">{{ number_format($stats['total'] ?? 0) }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Jiwa / Entitas</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #0d6efd !important;">
                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.72rem;">Zakat Fitrah</small>
                <h4 class="fw-bold mb-0 text-primary" style="font-size: 1.35rem;">{{ number_format($stats['fitrah'] ?? 0) }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Muzaki Fitrah</small>
            </div>
        </div>
        <div class="col-md-4 col-lg-2">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #198754 !important;">
                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.72rem;">Zakat Maal</small>
                <h4 class="fw-bold mb-0 text-success" style="font-size: 1.35rem;">{{ number_format($stats['maal'] ?? 0) }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Perorangan & Badan</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-gold) !important;">
                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.72rem;">ASN Pemkot / OPD</small>
                <h4 class="fw-bold mb-0 text-warning" style="font-size: 1.35rem;">{{ number_format($stats['opd'] ?? 0) }}</h4>
                <small class="text-muted" style="font-size: 0.75rem;">Pegawai Terdaftar</small>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-medium-green) !important;">
                <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.72rem;">Akumulasi Setoran Terakhir</small>
                <h4 class="fw-bold mb-0 text-truncate" style="color: var(--baznas-dark-green); font-size: 1.25rem;">
                    Rp {{ number_format($stats['totalNominal'] ?? 0, 0, ',', '.') }}
                </h4>
                <small class="text-muted" style="font-size: 0.75rem;">Total Nilai Tercatat</small>
            </div>
        </div>
    </div>

    <!-- Pusat Data & Integrasi Excel Master Muzaki (Format Fleksibel) -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Integrasi Data Excel Master Muzaki (Format Fleksibel)</h6>
                    <small class="text-muted">Dukungan format bebas: lewati judul/kop, otomatis mendeteksi nama muzaki, NIK, NPWZ, kontak, OPD, dan nominal.</small>
                </div>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-2 shadow-sm" href="{{ route('excel.export', 'muzaki') }}">
                    <i class="bi bi-download me-1"></i> Unduh Data Muzaki (.xlsx)
                </a>
            </div>
        </div>
        @if(auth()->user()->canEditBidang('1'))
        <div class="card-body bg-light-subtle p-3 p-md-4">
            <form method="POST" action="{{ route('excel.import', 'muzaki') }}" enctype="multipart/form-data" class="bg-white p-3 rounded border shadow-xs">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label fw-bold text-dark mb-0 small">
                        <i class="bi bi-cloud-arrow-up-fill text-success me-1"></i> Unggah Berkas Excel/CSV Daftar Muzaki
                    </label>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-magic me-1"></i> Detektor Header & Kolom Fleksibel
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
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">* Nama Muzaki / Lembaga</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">NPWZ / NIK</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Kategori (Individu / OPD / Korporasi)</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Instansi OPD</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">No. HP / Email / Alamat</span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Kegiatan RKAT / Via Setoran</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- Filter Bar Spesifik -->
    <div class="card card-custom mb-4 shadow-sm">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.muzaki.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Data</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nama, NPWZ, NIK, alamat..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Kegiatan RKAT</label>
                    <select name="kegiatan_rkat" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kegiatan</option>
                        <option value="zakat_fitrah" {{ request('kegiatan_rkat') == 'zakat_fitrah' ? 'selected' : '' }}>Zakat Fitrah</option>
                        <option value="maal_perorangan" {{ request('kegiatan_rkat') == 'maal_perorangan' ? 'selected' : '' }}>Maal Perorangan</option>
                        <option value="maal_badan_usaha" {{ request('kegiatan_rkat') == 'maal_badan_usaha' ? 'selected' : '' }}>Maal Badan Usaha</option>
                        <option value="opd" {{ request('kegiatan_rkat') == 'opd' ? 'selected' : '' }}>Potongan OPD</option>
                    </select>
                </div>

                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Via Asal Setoran</label>
                    <select name="via" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Saluran</option>
                        <option value="tunai" {{ request('via') == 'tunai' ? 'selected' : '' }}>Uang Tunai / Kasir</option>
                        <option value="bank_bsi" {{ request('via') == 'bank_bsi' ? 'selected' : '' }}>Bank BSI</option>
                        <option value="bank_sulutgo" {{ request('via') == 'bank_sulutgo' ? 'selected' : '' }}>Bank SulutGo</option>
                        <option value="bank_bri" {{ request('via') == 'bank_bri' ? 'selected' : '' }}>Bank BRI</option>
                        <option value="bank_mandiri" {{ request('via') == 'bank_mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                        <option value="bank_bca" {{ request('via') == 'bank_bca' ? 'selected' : '' }}>Bank BCA</option>
                        <option value="bank_btn" {{ request('via') == 'bank_btn' ? 'selected' : '' }}>Bank BTN</option>
                        <option value="bank_muamalat" {{ request('via') == 'bank_muamalat' ? 'selected' : '' }}>Bank Muamalat</option>
                        <option value="bank_lainnya" {{ request('via') == 'bank_lainnya' ? 'selected' : '' }}>Bank Lainnya / Transfer</option>
                    </select>
                </div>

                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Kategori Muzaki</label>
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <option value="individu" {{ request('type') == 'individu' ? 'selected' : '' }}>Perorangan / Individu</option>
                        <option value="opd" {{ request('type') == 'opd' ? 'selected' : '' }}>ASN / Pegawai OPD</option>
                        <option value="korporasi" {{ request('type') == 'korporasi' ? 'selected' : '' }}>Badan Usaha</option>
                    </select>
                </div>

                <div class="col-md-2 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Sumber Data</label>
                    <select name="sumber_data" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Sumber</option>
                        <option value="zakat_fitrah" {{ request('sumber_data') == 'zakat_fitrah' ? 'selected' : '' }}>Zakat Fitrah</option>
                        <option value="opd" {{ request('sumber_data') == 'opd' ? 'selected' : '' }}>Potongan OPD</option>
                        <option value="zis_bulanan" {{ request('sumber_data') == 'zis_bulanan' ? 'selected' : '' }}>ZIS Bulanan</option>
                        <option value="manual" {{ request('sumber_data') == 'manual' ? 'selected' : '' }}>Input Manual</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas btn-sm w-100" title="Terapkan Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'type', 'kegiatan_rkat', 'via', 'sumber_data', 'opd_id']))
                        <a href="{{ route('bidang1.muzaki.index') }}" class="btn btn-light btn-sm border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'muzaki',
        'label' => 'Data Muzaki Terdaftar'
    ])

    <!-- Table Master Muzaki -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-people text-success me-2"></i>Daftar Master Muzaki ({{ $muzakis->total() }})
            </h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-3 py-1">Halaman {{ $muzakis->currentPage() }} dari {{ $muzakis->lastPage() ?: 1 }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="muzaki">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">Nama Muzaki</th>
                            <th class="py-3 text-white">Kategori & OPD</th>
                            <th class="py-3 text-white">Kegiatan RKAT</th>
                            <th class="py-3 text-white">Via Setoran</th>
                            <th class="text-end py-3 text-white">Nominal Terakhir</th>
                            <th class="py-3 text-white">Sumber Asal</th>
                            <th class="py-3 text-white">Alamat / Kontak</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($muzakis as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $muzakis->firstItem() + $index }}</td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->name }}</div>
                                    @if($row->npwz)
                                        <small class="text-success font-monospace"><i class="bi bi-card-heading me-1"></i>NPWZ: {{ $row->npwz }}</small>
                                    @elseif($row->nik)
                                        <small class="text-muted"><i class="bi bi-person-vcard me-1"></i>NIK: {{ $row->nik }}</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $row->type == 'opd' ? 'bg-primary-subtle text-primary border-primary-subtle' : ($row->type == 'korporasi' ? 'bg-warning-subtle text-dark border-warning-subtle' : 'bg-success-subtle text-success border-success-subtle') }} border px-2 py-1">
                                        {{ ucfirst($row->type) }}
                                    </span>
                                    @if($row->opd)
                                        <div class="small text-muted mt-1">{{ $row->opd->name }}</div>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @php
                                        $rkatBadge = match($row->kegiatan_rkat) {
                                            'zakat_fitrah' => ['bg' => 'bg-info-subtle', 'text' => 'text-info-emphasis', 'label' => 'Zakat Fitrah'],
                                            'maal_perorangan' => ['bg' => 'bg-success-subtle', 'text' => 'text-success-emphasis', 'label' => 'Maal Perorangan'],
                                            'maal_badan_usaha' => ['bg' => 'bg-warning-subtle', 'text' => 'text-warning-emphasis', 'label' => 'Maal Badan Usaha'],
                                            'opd' => ['bg' => 'bg-primary-subtle', 'text' => 'text-primary-emphasis', 'label' => 'Potongan OPD'],
                                            default => ['bg' => 'bg-light', 'text' => 'text-muted', 'label' => '-']
                                        };
                                    @endphp
                                    <span class="badge {{ $rkatBadge['bg'] }} {{ $rkatBadge['text'] }} border px-2 py-1">
                                        {{ $rkatBadge['label'] }}
                                    </span>
                                </td>
                                <td class="py-3 text-nowrap">
                                    @php
                                        $viaLabel = match($row->via) {
                                            'bank_bsi' => 'Bank BSI',
                                            'bank_sulutgo' => 'Bank SulutGo',
                                            'bank_bri' => 'Bank BRI',
                                            'bank_mandiri' => 'Bank Mandiri',
                                            'bank_bca' => 'Bank BCA',
                                            'bank_btn' => 'Bank BTN',
                                            'bank_muamalat' => 'Bank Muamalat',
                                            'bank_lainnya' => 'Transfer',
                                            'tunai' => 'Tunai / Kasir',
                                            default => $row->via ?: '-'
                                        };
                                    @endphp
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="bi bi-wallet2 me-1 text-success"></i>{{ $viaLabel }}
                                    </span>
                                </td>
                                <td class="text-end py-3 fw-bold text-nowrap" style="color: var(--baznas-dark-green);">
                                    {{ $row->nominal_terakhir > 0 ? 'Rp ' . number_format($row->nominal_terakhir, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                                        {{ match($row->sumber_data) {
                                            'zakat_fitrah' => 'Zakat Fitrah',
                                            'opd' => 'Potongan OPD',
                                            'zis_bulanan' => 'ZIS Bulanan',
                                            default => 'Input Manual'
                                        } }}
                                    </span>
                                </td>
                                <td class="py-3 text-muted small" style="max-width: 200px;">
                                    @if($row->phone)
                                        <div><i class="bi bi-telephone text-muted me-1"></i>{{ $row->phone }}</div>
                                    @endif
                                    <div class="text-truncate">{{ $row->address ?: '-' }}</div>
                                </td>
                                <td class="text-center pe-3 py-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bidang1.muzaki.show', $row) }}" class="btn btn-light border text-primary" title="Lihat Profil & Riwayat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->canEditBidang('1'))
                                            <a href="{{ route('bidang1.muzaki.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.muzaki.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data muzaki ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-lines-fill fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada data muzaki yang sesuai dengan kriteria filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($muzakis->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $muzakis->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
