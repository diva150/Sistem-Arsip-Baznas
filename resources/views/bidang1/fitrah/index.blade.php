@extends('layouts.app')

@section('title', 'Arsip Zakat Fitrah - SIAPZ')
@section('page_title', 'Bidang 1: Arsip Penerimaan Zakat Fitrah')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action -->
    <div class="card page-header-card border-0 mb-3 text-white shadow-sm" style="background: linear-gradient(135deg, var(--baznas-dark-green) 0%, var(--baznas-green) 100%);">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-moon-stars-fill me-1"></i> Zakat Fitrah Ramadhan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Rekapitulasi Zakat Fitrah</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi hasil pengumpulan zakat fitrah (uang tunai &amp; beras) dari Perorangan, Kelurahan, dan OPD di Kota Gorontalo.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.fitrah.create') }}" class="btn btn-gold btn-sm fw-bold shadow-sm px-3">
                            <i class="bi bi-plus-circle-fill me-1"></i> Input Arsip Zakat Fitrah
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat -->
    <div class="hint-box mb-4 shadow-sm">
        <i class="bi bi-info-circle-fill text-success fs-5"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Zakat Fitrah Ramadhan:</strong>
            <span class="text-secondary small">
                Halaman ini merekap perolehan zakat fitrah musiman per tahun. Gunakan tab <strong>Perorangan / Kelurahan / OPD</strong> untuk menyaring data sesuai jenis sumber setoran. Anda dapat mengimpor laporan resmi Excel BAZNAS secara langsung atau memanfaatkan fitur hapus terpilih/semua untuk kelola data massal.
            </span>
        </div>
    </div>

    <!-- Pusat Data & Integrasi Excel Zakat Fitrah -->
    <div class="card card-custom mb-4 shadow-sm border">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle p-2">
                    <i class="bi bi-file-earmark-excel-fill fs-6"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Integrasi Data Excel Zakat Fitrah</h6>
                    <small class="text-muted">Unduh rekapitulasi data atau impor berkas Excel laporan Ramadhan (.xlsx, .xls, .csv).</small>
                </div>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-2 shadow-sm" href="{{ route('excel.export', 'fitrah') }}">
                    <i class="bi bi-download me-1"></i> Unduh Format / Ekspor Data (.xlsx)
                </a>
            </div>
        </div>
        @if(auth()->user()->canEditBidang('1'))
        <div class="card-body bg-light-subtle p-3 p-md-4">
            <form method="POST" action="{{ route('bidang1.fitrah.import-flexible') }}" enctype="multipart/form-data" class="bg-white p-3 rounded border shadow-xs">
                @csrf
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label fw-bold text-dark mb-0 small">
                        <i class="bi bi-cloud-arrow-up-fill text-success me-1"></i> Unggah Berkas Excel Laporan Zakat Fitrah
                    </label>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-magic me-1"></i> Detektor Laporan Ramadhan Cerdas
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
                            Format Otomatis Dikenali:
                        </div>
                        <div class="col-12 col-md d-flex flex-wrap gap-1 align-items-center">
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Wajib">
                                * Nama Muzaki / UPZ / Uraian
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Tanggal Penerimaan
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Jumlah Jiwa
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                OPD / Kelurahan / Perorangan (Tunai & Transfer)
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Uang Tunai (Rp) & Beras (Kg)
                            </span>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                Ramadhan 1447 H / Tahun Hijriah
                            </span>
                        </div>
                    </div>
                    <div class="form-text mt-1 text-muted small">
                        <i class="bi bi-check2-circle text-success"></i> Sistem cerdas otomatis memproses format resmi multi-kolom BAZNAS Kota Gorontalo (termasuk kolom OPD, Kelurahan, Individu, Bagian Amil, dll.) dan secara otomatis mengabaikan baris ringkasan (Jumlah, Total, Hak Amil, dan tanda tangan).
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-3 shadow-sm border">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.fitrah.index') }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari UPZ / Muzaki / Lokasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Nama UPZ, muzaki, lokasi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Masehi</label>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }} Masehi</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Jenis Sumber</label>
                    <select name="jenis_sumber" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Sumber</option>
                        <option value="perorangan" {{ $jenisSumber == 'perorangan' ? 'selected' : '' }}>
                            👤 Perorangan ({{ $countPerorangan }})
                        </option>
                        <option value="kelurahan" {{ $jenisSumber == 'kelurahan' ? 'selected' : '' }}>
                            🏘️ Kelurahan ({{ $countKelurahan }})
                        </option>
                        <option value="opd" {{ $jenisSumber == 'opd' ? 'selected' : '' }}>
                            🏢 OPD / Instansi ({{ $countOpd }})
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end">
                    <button type="submit" class="btn btn-baznas w-100 fw-semibold" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'jenis_sumber']))
                        <a href="{{ route('bidang1.fitrah.index', ['tahun' => $tahun]) }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Tab Filter Jenis Sumber (Visual Shortcut) -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('bidang1.fitrah.index', ['tahun' => $tahun]) }}"
           class="btn btn-sm {{ !$jenisSumber ? 'btn-baznas-dark text-white' : 'btn-light border' }}">
            <i class="bi bi-grid-fill me-1"></i> Semua <span class="badge {{ !$jenisSumber ? 'bg-warning text-dark' : 'bg-secondary' }} ms-1">{{ $countPerorangan + $countKelurahan + $countOpd }}</span>
        </a>
        <a href="{{ route('bidang1.fitrah.index', ['tahun' => $tahun, 'jenis_sumber' => 'perorangan']) }}"
           class="btn btn-sm {{ $jenisSumber == 'perorangan' ? 'btn-baznas-dark text-white' : 'btn-light border' }}">
            <i class="bi bi-person-fill me-1"></i> Perorangan <span class="badge {{ $jenisSumber == 'perorangan' ? 'bg-warning text-dark' : 'bg-secondary' }} ms-1">{{ $countPerorangan }}</span>
        </a>
        <a href="{{ route('bidang1.fitrah.index', ['tahun' => $tahun, 'jenis_sumber' => 'kelurahan']) }}"
           class="btn btn-sm {{ $jenisSumber == 'kelurahan' ? 'btn-baznas-dark text-white' : 'btn-light border' }}">
            <i class="bi bi-houses-fill me-1"></i> Kelurahan <span class="badge {{ $jenisSumber == 'kelurahan' ? 'bg-warning text-dark' : 'bg-secondary' }} ms-1">{{ $countKelurahan }}</span>
        </a>
        <a href="{{ route('bidang1.fitrah.index', ['tahun' => $tahun, 'jenis_sumber' => 'opd']) }}"
           class="btn btn-sm {{ $jenisSumber == 'opd' ? 'btn-baznas-dark text-white' : 'btn-light border' }}">
            <i class="bi bi-building-fill me-1"></i> OPD / Instansi <span class="badge {{ $jenisSumber == 'opd' ? 'bg-warning text-dark' : 'bg-secondary' }} ms-1">{{ $countOpd }}</span>
        </a>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-3 border-0 shadow-sm text-center" style="border-left: 4px solid #0D6EFD !important; background-color: #EBF5FF;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Jiwa Muzaki</small>
                <h4 class="fw-bold mb-0 text-primary mt-1" style="font-size: 1.45rem;">{{ number_format($totalJiwa, 0, ',', '.') }} Jiwa</h4>
                @if($jenisSumber)<small class="text-muted">Filter: {{ ucfirst($jenisSumber) }}</small>@endif
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3 border-0 shadow-sm text-center" style="border-left: 4px solid var(--baznas-dark-green) !important; background-color: #EAF5F0;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Uang Tunai</small>
                <h4 class="fw-bold mb-0 text-success mt-1" style="font-size: 1.45rem;">Rp {{ number_format($totalUang, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-3 border-0 shadow-sm text-center" style="border-left: 4px solid var(--baznas-gold) !important; background-color: #FEF8EC;">
                <small class="text-muted d-block fw-bold text-uppercase">Total Beras Terkumpul</small>
                <h4 class="fw-bold mb-0 text-warning-emphasis mt-1" style="font-size: 1.45rem;">{{ number_format($totalBeras, 1, ',', '.') }} Kg</h4>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'fitrah',
        'label' => 'Arsip Zakat Fitrah',
        'filterTahun' => $tahun,
        'filterJenisSumber' => $jenisSumber
    ])

    <!-- Table -->
    <div class="card card-custom border shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-moon-stars text-success me-2"></i>Daftar Arsip Zakat Fitrah
                ({{ $fitrahs->total() }})
                @if($jenisSumber)
                    <span class="badge ms-2 px-2 py-1" style="background-color: var(--baznas-dark-green); font-size: 0.75rem;">
                        {{ $jenisSumber == 'perorangan' ? '👤 Perorangan' : ($jenisSumber == 'kelurahan' ? '🏘️ Kelurahan' : '🏢 OPD') }}
                    </span>
                @endif
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="fitrah" style="min-width: 1200px;">
                    <thead style="background-color: #14532D; color: #FFFFFF;">
                        <tr>
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua di Halaman Ini">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 45px;">No</th>
                            <th class="py-3 text-white" style="width: 105px;">Tanggal</th>
                            <th class="py-3 text-white">Nama UPZ / Muzaki</th>
                            <th class="text-center py-3 text-white" style="width: 120px;">Jenis Sumber</th>
                            <th class="py-3 text-white">Lokasi / Alamat</th>
                            <th class="text-center py-3 text-white" style="width: 90px;">Tahun H</th>
                            <th class="text-center py-3 text-white" style="width: 80px;">Jiwa</th>
                            <th class="text-center py-3 text-white" style="width: 90px;">Bentuk</th>
                            <th class="text-end py-3 text-white" style="width: 140px;">Uang Tunai (Rp)</th>
                            <th class="text-end py-3 text-white" style="width: 110px;">Beras (Kg)</th>
                            <th class="text-center py-3 text-white" style="width: 70px;">Bukti</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fitrahs as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $fitrahs->firstItem() + $index }}</td>
                                <td class="py-3 text-nowrap">
                                    <span class="badge bg-light text-dark border">
                                        {{ $row->tanggal ? $row->tanggal->format('d/m/Y') : '-' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->nama_upz_muzaki }}</div>
                                    @if($row->keterangan)
                                        <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $row->keterangan }}</small>
                                    @endif
                                </td>
                                <td class="text-center py-3">
                                    @php
                                        $js = $row->jenis_sumber ?? 'perorangan';
                                        $jsBadge = match($js) {
                                            'kelurahan' => ['bg' => '#EFF6FF', 'color' => '#1D4ED8', 'icon' => 'bi-houses-fill', 'label' => 'Kelurahan'],
                                            'opd'       => ['bg' => '#FEF8EC', 'color' => '#92400E', 'icon' => 'bi-building-fill', 'label' => 'OPD'],
                                            default     => ['bg' => '#EAF5F0', 'color' => '#065F46', 'icon' => 'bi-person-fill', 'label' => 'Perorangan'],
                                        };
                                    @endphp
                                    <span class="badge px-2 py-1 fw-semibold" style="background-color: {{ $jsBadge['bg'] }}; color: {{ $jsBadge['color'] }}; border: 1px solid {{ $jsBadge['color'] }}33;">
                                        <i class="bi {{ $jsBadge['icon'] }} me-1"></i>{{ $jsBadge['label'] }}
                                    </span>
                                </td>
                                <td class="py-3 text-muted small">{{ $row->lokasi ?: '-' }}</td>
                                <td class="text-center py-3"><span class="badge bg-light text-dark border">{{ $row->tahun_hijriah ?: '-' }} H</span></td>
                                <td class="text-center py-3 fw-bold">{{ $row->jumlah_jiwa }}</td>
                                <td class="text-center py-3">
                                    <span class="badge {{ $row->bentuk_zakat == 'uang' ? 'bg-success-subtle text-success border-success-subtle' : ($row->bentuk_zakat == 'beras' ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-warning-subtle text-dark border-warning-subtle') }} border px-2 py-1">
                                        {{ ucfirst($row->bentuk_zakat) }}
                                    </span>
                                </td>
                                <td class="text-end py-3 text-success fw-bold font-monospace">
                                    {{ $row->nominal_uang > 0 ? 'Rp ' . number_format($row->nominal_uang, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end py-3 text-primary fw-bold font-monospace">
                                    {{ $row->jumlah_beras_kg > 0 ? number_format($row->jumlah_beras_kg, 1, ',', '.') . ' Kg' : '-' }}
                                </td>
                                <td class="text-center py-3">
                                    @if($row->file_bukti)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-xs" title="Unduh Bukti">
                                            <i class="bi bi-file-earmark-arrow-down"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if(auth()->user()->canEditBidang('1'))
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang1.fitrah.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.fitrah.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip zakat fitrah ini?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border">Lihat</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-5 text-muted">
                                    <i class="bi bi-moon-stars fs-1 d-block mb-2 text-muted"></i>
                                    <div class="fw-bold fs-6">Belum ada arsip penerimaan zakat fitrah</div>
                                    <span class="small text-secondary">
                                        @if($jenisSumber) untuk jenis sumber <strong>{{ ucfirst($jenisSumber) }}</strong> @endif
                                        pada tahun ini. Silakan input manual atau gunakan form impor Excel di atas.
                                    </span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($fitrahs->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $fitrahs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
