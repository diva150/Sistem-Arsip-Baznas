@extends('layouts.app')

@php
    $isPendistribusian = ($modul === 'pendistribusian');
    $pageTitle = $isPendistribusian 
        ? 'Arsip Data Mustahik Distribusi' 
        : 'Arsip Data Mustahik Dayaguna';
    $canManage = auth()->user()->isAdmin() || auth()->user()->canEditBidang('2');
@endphp

@section('title', $pageTitle . ' - SIAPZ')
@section('page_title', $pageTitle)

@section('content')
<div class="container-fluid px-0">

    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi {{ $isPendistribusian ? 'bi-box2-heart-fill' : 'bi-graph-up-arrow' }} me-1"></i> 
                        {{ $isPendistribusian ? 'Bidang 2: Distribusi Konsumtif' : 'Bidang 2: Dayaguna Produktif' }}
                    </div>
                    <h3 class="fw-bold mb-1 text-white">{{ $pageTitle }}</h3>
                    <p class="mb-0 text-white-50 small">
                        Pencatatan dan pengelolaan tabel data mustahik {{ $isPendistribusian ? 'pendistribusian' : 'pendayagunaan' }} dengan struktur tabel yang sepenuhnya fleksibel dan dinamis mengikuti format file Excel yang diimpor.
                    </p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
                    @if($canManage)
                        <button type="button" class="btn btn-gold btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportFleksibel">
                            <i class="bi bi-file-earmark-arrow-up-fill me-1"></i> Impor Berkas Excel Baru
                        </button>
                        @if($isPendistribusian)
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-outline-light btn-sm shadow-sm dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Arsip Distribusi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 290px;">
                                    <li><h6 class="dropdown-header text-uppercase fw-bold small text-muted">Pilih Kategori Bantuan:</h6></li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendistribusian.create', ['sub_kategori' => 'kemanusiaan_bencana']) }}">
                                            <span class="badge bg-danger me-2 p-1.5"><i class="bi bi-exclamation-triangle-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Bantuan Bencana</div>
                                                <small class="text-muted">Kebakaran, Banjir, Puting Beliung, dll</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendistribusian.create', ['sub_kategori' => 'paket_logistik']) }}">
                                            <span class="badge bg-success me-2 p-1.5"><i class="bi bi-box2-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Bantuan Paket Logistik</div>
                                                <small class="text-muted">Sembako, Paket Pangan, dll</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendistribusian.create', ['sub_kategori' => 'rlhb']) }}">
                                            <span class="badge bg-primary me-2 p-1.5"><i class="bi bi-house-heart-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">RLHB (Rumah Layak Huni BAZNAS)</div>
                                                <small class="text-muted">Bedah &amp; pembangunan rumah layak huni</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendistribusian.create', ['sub_kategori' => 'dakwah_advokasi']) }}">
                                            <span class="badge bg-warning text-dark me-2 p-1.5"><i class="bi bi-megaphone-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Dakwah & Advokasi</div>
                                                <small class="text-muted">Penyaluran syiar & kegiatan dakwah</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendistribusian.create', ['sub_kategori' => 'kesehatan_darurat']) }}">
                                            <span class="badge bg-info text-dark me-2 p-1.5"><i class="bi bi-heart-pulse-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Bantuan Kesehatan</div>
                                                <small class="text-muted">Layanan medis & darurat kesehatan</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-outline-light btn-sm shadow-sm dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Arsip Dayaguna
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 290px;">
                                    <li><h6 class="dropdown-header text-uppercase fw-bold small text-muted">Pilih Kategori Program:</h6></li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendayagunaan.create', ['sub_kategori' => 'ekonomi']) }}">
                                            <span class="badge bg-warning text-dark me-2 p-1.5"><i class="bi bi-shop"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Ekonomi Produktif</div>
                                                <small class="text-muted">Z-Mart, Z-Chicken, Ternak, Santripreneur, ZCD, Z-Coffee, Z-Auto</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendayagunaan.create', ['sub_kategori' => 'kesehatan_preventif']) }}">
                                            <span class="badge bg-danger me-2 p-1.5"><i class="bi bi-heart-pulse-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Kesehatan Masyarakat</div>
                                                <small class="text-muted">Pencegahan Stunting, Bantuan Operasional Faskes</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2 d-flex align-items-center" href="{{ route('bidang2.pendayagunaan.create', ['sub_kategori' => 'pendidikan']) }}">
                                            <span class="badge bg-primary me-2 p-1.5"><i class="bi bi-mortarboard-fill"></i></span>
                                            <div>
                                                <div class="fw-bold text-dark">Pendidikan &amp; SDM</div>
                                                <small class="text-muted">Beasiswa PT DN, Pembinaan Karakter, Infrastruktur</small>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @endif
                    <a href="{{ route('bidang2.data-master.export', array_merge(request()->all(), ['modul' => $modul, 'table_id' => $activeTableId])) }}" 
                       class="btn btn-outline-light btn-sm shadow-sm" title="Unduh data tabel saat ini">
                        <i class="bi bi-download me-1"></i> Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Tabel Fleksibel & Dinamis:</strong>
            <span>
                Setiap berkas Excel yang diimpor akan menjadi tabel arsip tersendiri dengan <strong>struktur kolom, nama kolom, jumlah kolom, dan urutan data yang 100% mengikuti file sumber asli</strong> tanpa template baku. Data yang diimpor tersimpan rapi di database, dapat dicari, dilihat detailnya, dan otomatis terhubung ke Data Master Mustahik.
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Terjadi Kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3 small">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- TAB / DATASET SELECTOR: Daftar Tabel Arsip Fleksibel -->
    <div class="card card-custom border-0 shadow-sm mb-3">
        <div class="card-body p-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-bold text-muted ps-2"><i class="bi bi-layers-fill me-1"></i>Daftar Tabel:</span>
                
                {{-- Tab Tabel Impor Fleksibel (IZN, KDZ, DLL) --}}
                @foreach($customTables as $ct)
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('bidang2.data-master.index', ['modul' => $modul, 'table_id' => $ct->id]) }}" 
                           class="btn {{ $activeTableId == $ct->id ? 'btn-baznas fw-bold shadow-sm' : 'btn-outline-secondary' }}"
                           title="{{ $ct->nama_tabel }} ({{ count($ct->kolom ?? []) }} kolom, {{ $ct->jumlah_baris }} baris)">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ $ct->nama_tabel }}
                            <span class="badge {{ $activeTableId == $ct->id ? 'bg-warning text-dark' : 'bg-light text-dark border' }} ms-1">
                                {{ count($ct->kolom ?? []) }}K &bull; {{ $ct->jumlah_baris }}B
                            </span>
                        </a>
                        @if($canManage)
                            <button type="button" class="btn {{ $activeTableId == $ct->id ? 'btn-baznas text-warning' : 'btn-outline-secondary text-warning' }} btn-edit-nama-tabel"
                                    data-id="{{ $ct->id }}"
                                    data-nama="{{ $ct->nama_tabel }}"
                                    data-deskripsi="{{ $ct->deskripsi }}"
                                    data-action="{{ route('bidang2.data-master.update', $ct) }}"
                                    title="Edit Nama Tabel {{ $ct->nama_tabel }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('bidang2.data-master.destroy', $ct) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus tabel arsip [{{ $ct->nama_tabel }}] beserta seluruh barisnya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn {{ $activeTableId == $ct->id ? 'btn-baznas text-danger' : 'btn-outline-secondary text-danger' }}" 
                                        title="Hapus Tabel {{ $ct->nama_tabel }}">
                                    <i class="bi bi-x"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach

                {{-- Tab Utama: Data Form Input (Dashboard) --}}
                <a href="{{ route('bidang2.data-master.index', ['modul' => $modul, 'table_id' => 'form_input']) }}" 
                   class="btn btn-sm {{ $activeTableId === 'form_input' ? 'btn-baznas fw-bold shadow-sm' : 'btn-outline-secondary' }}">
                    <i class="bi bi-ui-checks me-1"></i>
                    {{ $isPendistribusian ? 'Form Input Distribusi' : 'Form Input Dayaguna' }}
                </a>

                @if($canManage)
                    <button type="button" class="btn btn-sm btn-outline-success border-dashed" data-bs-toggle="modal" data-bs-target="#modalImportFleksibel">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Tabel
                    </button>
                @endif
            </div>

            <div class="d-flex align-items-center gap-2 pe-2">
                @if($activeCustomTable)
                    <span class="badge bg-info text-dark">
                        <i class="bi bi-columns me-1"></i>{{ count($columns) }} Kolom Asli Excel
                    </span>
                    @if($activeCustomTable->is_mustahik_source)
                        <span class="badge bg-success px-2 py-1">
                            <i class="bi bi-people-fill me-1"></i>Tersinkron Data Master Mustahik
                        </span>
                    @endif
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        <i class="bi bi-check2-all me-1"></i>Data Form Input
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang2.data-master.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="modul" value="{{ $modul }}">
                <input type="hidden" name="table_id" value="{{ $activeTableId }}">

                <div class="{{ $activeTableId === 'form_input' ? 'col-md-3' : 'col-md-5' }}">
                    <label for="search_input" class="form-label small fw-bold text-muted mb-1">
                        <i class="bi bi-search me-1"></i>Cari di Semua Kolom Tabel Ini
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="search_input" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="Ketik kata kunci pencarian...">
                    </div>
                </div>

                @if($activeTableId === 'form_input')
                    @if($isPendistribusian)
                        <div class="col-md-2">
                            <label for="filter_sub_kategori" class="form-label small fw-bold text-muted mb-1">Jenis Bantuan</label>
                            <select id="filter_sub_kategori" name="sub_kategori" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Bantuan</option>
                                <option value="kemanusiaan_bencana" @selected(request('sub_kategori') === 'kemanusiaan_bencana')>🚨 Bantuan Bencana</option>
                                <option value="paket_logistik" @selected(request('sub_kategori') === 'paket_logistik')>📦 Paket Logistik</option>
                                <option value="rlhb" @selected(request('sub_kategori') === 'rlhb')>🏠 RLHB (Rumah Layak Huni)</option>
                                <option value="dakwah_advokasi" @selected(request('sub_kategori') === 'dakwah_advokasi')>📢 Dakwah & Advokasi</option>
                                <option value="kesehatan_darurat" @selected(request('sub_kategori') === 'kesehatan_darurat')>🩺 Kesehatan</option>
                            </select>
                        </div>
                    @else
                        <div class="col-md-2">
                            <label for="filter_sub_kategori_pdy" class="form-label small fw-bold text-muted mb-1">Kategori Dayaguna</label>
                            <select id="filter_sub_kategori_pdy" name="sub_kategori" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                <option value="ekonomi" @selected(request('sub_kategori') === 'ekonomi')>💼 Ekonomi Produktif</option>
                                <option value="kesehatan_preventif" @selected(request('sub_kategori') === 'kesehatan_preventif')>🩺 Kesehatan</option>
                                <option value="pendidikan" @selected(request('sub_kategori') === 'pendidikan')>🎓 Pendidikan</option>
                            </select>
                        </div>
                    @endif
                    <div class="col-md-2">
                        <label for="filter_status" class="form-label small fw-bold text-muted mb-1">Status</label>
                        <select id="filter_status" name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="masuk" @selected($status === 'masuk')>Masuk</option>
                            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                            <option value="proses" @selected($status === 'proses')>Proses</option>
                            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="filter_bulan" class="form-label small fw-bold text-muted mb-1">Bulan</label>
                        <select id="filter_bulan" name="bulan" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected($bulan == $m)>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="filter_tahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                        <select id="filter_tahun" name="tahun" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Tahun</option>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" @selected($tahun == $y)>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                @else
                    {{-- Filter Dinamis untuk Kolom Pertama Tabel Impor --}}
                    @if(count($columns) > 0 && count($columns) <= 6)
                        @foreach(array_slice($columns, 0, 2) as $k)
                            <div class="col-md-2">
                                <label for="filter_col_{{ md5($k) }}" class="form-label small fw-bold text-muted mb-1 text-truncate d-block" title="{{ $k }}">{{ $k }}</label>
                                <input type="text" id="filter_col_{{ md5($k) }}" name="{{ $k }}" value="{{ request($k) }}" class="form-control" placeholder="Filter {{ $k }}">
                            </div>
                        @endforeach
                    @endif
                @endif

                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('bidang2.data-master.index', ['modul' => $modul, 'table_id' => $activeTableId]) }}" class="btn btn-light border" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL UTAMA (STRUKTUR KOLOM MENYESUAIKAN SUMBER DATA / FILE IMPOR) -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background-color: #14532D;">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-table text-warning fs-5"></i>
                    <h5 class="fw-bold mb-0 text-white">
                        Tabel: <span style="font-family: monospace; letter-spacing: 0.5px;">{{ $tableTitle }}</span>
                    </h5>
                    @if($activeCustomTable)
                        <span class="badge bg-warning text-dark fw-normal ms-2" style="font-size: 0.75rem;">
                            {{ count($columns) }} Kolom Asli
                        </span>
                    @endif
                </div>
                @if($activeCustomTable && !empty($activeCustomTable->deskripsi))
                    <div class="text-white-50 small mt-1 ps-4">
                        <i class="bi bi-card-text me-1 text-warning"></i>{{ $activeCustomTable->deskripsi }}
                    </div>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-warning text-dark fw-bold px-3 py-1">
                    {{ $rows->total() }} Baris Data
                </span>
                @if($totalAnggaran > 0)
                    <span class="badge bg-light text-dark fw-bold px-3 py-1">
                        Total: Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                    </span>
                @endif
                @if($activeCustomTable)
                    @if($canManage)
                        <button type="button" class="btn btn-sm btn-outline-warning text-white btn-edit-nama-tabel"
                                data-id="{{ $activeCustomTable->id }}"
                                data-nama="{{ $activeCustomTable->nama_tabel }}"
                                data-deskripsi="{{ $activeCustomTable->deskripsi }}"
                                data-action="{{ route('bidang2.data-master.update', $activeCustomTable) }}"
                                title="Ubah Nama &amp; Deskripsi Tabel Ini">
                            <i class="bi bi-pencil-square me-1"></i> Edit Nama Tabel
                        </button>
                    @endif
                    <a href="{{ route('bidang2.data-master.show', $activeCustomTable) }}" class="btn btn-sm btn-outline-light ms-1" title="Buka Tampilan Penuh / Detail">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Halaman Penuh
                    </a>
                @endif
            </div>
        </div>

        <div class="card-body p-0">
            @if(count($columns) === 0)
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    Belum ada definisi kolom pada tabel ini.
                </div>
            @else
            <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table table-hover table-striped align-middle mb-0" style="min-width: 100%;">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-3 py-3 text-white text-center" style="width: 50px;">No</th>
                            
                            {{-- HEADER KOLOM DINAMIS (100% MENYESUAIKAN FILE IMPOR ATAU DATA FORM) --}}
                            @foreach($columns as $colKey => $colLabel)
                                <th class="py-3 text-white text-nowrap">
                                    {{ is_string($colKey) && !is_numeric($colKey) ? $colLabel : $colLabel }}
                                </th>
                            @endforeach

                            <th class="text-center pe-3 py-3 text-white text-nowrap" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $item)
                        <tr>
                            <td class="ps-3 py-3 text-center text-muted small">{{ $rows->firstItem() + $i }}</td>

                            {{-- ISI KOLOM DINAMIS --}}
                            @if($activeCustomTable)
                                {{-- Rendering data tabel impor kustom: 100% data asli dari Excel tanpa format paksa --}}
                                @foreach($columns as $colKey)
                                    @php
                                        $val = $item->data[$colKey] ?? null;
                                    @endphp
                                    <td class="py-3 text-nowrap text-dark">
                                        {{ $val !== null && $val !== '' ? $val : '-' }}
                                    </td>
                                @endforeach
                                <td class="text-center pe-3 py-3 text-nowrap">
                                    <div class="btn-group btn-group-sm">
                                        {{-- Tombol Lihat Detail Seluruh Kolom --}}
                                        <button type="button" class="btn btn-light border text-info btn-detail-baris" 
                                                title="Lihat Detail Semua Kolom Baris Ini"
                                                data-urutan="{{ $item->urutan }}"
                                                data-row="{{ json_encode($item->data) }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @if($canManage)
                                            <a href="{{ route('bidang2.data-master.baris.edit', [$activeCustomTable, $item]) }}" 
                                               class="btn btn-light border text-primary" title="Edit Baris">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('bidang2.data-master.baris.destroy', [$activeCustomTable, $item]) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus baris data #{{ $item->urutan }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-light border text-danger" title="Hapus Baris">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @else
                                {{-- Rendering data Form Input Distribusi / Dayaguna --}}
                                @if($isPendistribusian)
                                    <td class="py-3 fw-bold text-dark font-monospace text-nowrap">{{ $item->nomor_arsip }}</td>
                                    <td class="py-3 text-nowrap">
                                        @if($item->sub_kategori === 'kemanusiaan_bencana')
                                            <span class="badge bg-danger px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Bantuan Bencana</span>
                                            @if($item->nama_bencana)
                                                <div class="small text-danger fw-semibold mt-0.5">{{ $item->nama_bencana }}</div>
                                            @endif
                                        @elseif($item->sub_kategori === 'paket_logistik')
                                            <span class="badge bg-success px-2 py-1"><i class="bi bi-box2-fill me-1"></i>Paket Logistik</span>
                                            @if($item->program_manual)
                                                <div class="small text-success fw-semibold mt-0.5">{{ Str::limit($item->program_manual, 24) }}</div>
                                            @endif
                                        @elseif($item->sub_kategori === 'rlhb')
                                            <span class="badge bg-primary px-2 py-1"><i class="bi bi-house-heart-fill me-1"></i>RLHB</span>
                                        @elseif($item->sub_kategori === 'dakwah_advokasi')
                                            <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-megaphone-fill me-1"></i>Dakwah & Advokasi</span>
                                        @elseif($item->sub_kategori === 'kesehatan_darurat')
                                            <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-heart-pulse-fill me-1"></i>Kesehatan</span>
                                        @else
                                            <span class="badge bg-secondary px-2 py-1">{{ ucwords(str_replace('_', ' ', $item->sub_kategori ?? 'Umum')) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-muted small text-nowrap">{{ $item->tanggal_kegiatan?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="py-3 text-nowrap">
                                        <span class="badge bg-{{ $item->status_proposal === 'selesai' ? 'success' : 'warning text-dark' }} px-2 py-1">
                                            {{ strtoupper($item->status_proposal) }}
                                        </span>
                                    </td>
                                    <td class="py-3 fw-semibold text-dark text-nowrap">{{ $item->nama_kegiatan }}</td>
                                    <td class="py-3 text-nowrap"><span class="badge bg-light text-dark border">{{ ucfirst($item->program_rkat) }}</span></td>
                                    <td class="py-3 text-nowrap"><span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($item->asnaf) }}</span></td>
                                    <td class="py-3 text-dark text-nowrap">{{ $item->nama_penerima_kelompok }}</td>
                                    <td class="py-3 text-center text-nowrap">{{ number_format($item->jumlah_kk_jiwa) }}</td>
                                    <td class="py-3 small text-muted text-nowrap">{{ $item->lokasi_kegiatan ?: '-' }}</td>
                                    <td class="py-3 text-end fw-bold text-nowrap" style="color: var(--baznas-dark-green);">
                                        Rp {{ number_format($item->total_anggaran, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center pe-3 py-3 text-nowrap">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang2.pendistribusian.show', $item) }}" class="btn btn-light border text-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($canManage)
                                                <a href="{{ route('bidang2.pendistribusian.edit', $item) }}" class="btn btn-light border text-success" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('bidang2.pendistribusian.destroy', $item) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Hapus arsip penyaluran {{ $item->nomor_arsip }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @else
                                    <td class="py-3 fw-bold text-dark font-monospace text-nowrap">{{ $item->nomor_arsip }}</td>
                                    <td class="py-3 text-nowrap">
                                        @if($item->sub_kategori === 'ekonomi')
                                            <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-shop me-1"></i>Ekonomi</span>
                                        @elseif($item->sub_kategori === 'kesehatan_preventif')
                                            <span class="badge bg-danger px-2 py-1"><i class="bi bi-heart-pulse-fill me-1"></i>Kesehatan</span>
                                        @elseif($item->sub_kategori === 'pendidikan')
                                            <span class="badge bg-primary px-2 py-1"><i class="bi bi-mortarboard-fill me-1"></i>Pendidikan</span>
                                        @else
                                            <span class="badge bg-secondary px-2 py-1">{{ ucfirst($item->sub_kategori ?? 'Umum') }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-muted small text-nowrap">{{ $item->tanggal_kegiatan?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="py-3 text-nowrap">
                                        <span class="badge bg-{{ $item->status_proposal === 'selesai' ? 'success' : 'warning text-dark' }} px-2 py-1">
                                            {{ strtoupper($item->status_proposal) }}
                                        </span>
                                    </td>
                                    <td class="py-3 fw-semibold text-dark text-nowrap">{{ $item->nama_program }}</td>
                                    <td class="py-3 text-nowrap"><span class="badge bg-light text-dark border">{{ ucfirst($item->program_rkat) }}</span></td>
                                    <td class="py-3 text-nowrap"><span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($item->asnaf) }}</span></td>
                                    <td class="py-3 text-dark text-nowrap">{{ $item->nama_mustahik_lembaga }}</td>
                                    <td class="py-3 font-monospace small text-nowrap">{{ $item->nik ?: '-' }}</td>
                                    <td class="py-3 small text-muted text-nowrap">{{ $item->lokasi ?: '-' }}</td>
                                    <td class="py-3 text-end fw-bold text-nowrap" style="color: var(--baznas-dark-green);">
                                        Rp {{ number_format($item->nominal_bantuan, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center pe-3 py-3 text-nowrap">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang2.pendayagunaan.show', $item) }}" class="btn btn-light border text-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($canManage)
                                                <a href="{{ route('bidang2.pendayagunaan.edit', $item) }}" class="btn btn-light border text-success" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('bidang2.pendayagunaan.destroy', $item) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Hapus arsip pendayagunaan {{ $item->nomor_arsip }}?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ count($columns) + 2 }}" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data pada tabel ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        @if($rows->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">
            {{ $rows->links() }}
        </div>
        @endif
    </div>

</div>

<!-- MODAL IMPOR EXCEL FLEKSIBEL (FORMAT MENYESUAIKAN BERKAS ASLI) -->
@if($canManage)
<div class="modal fade" id="modalImportFleksibel" tabindex="-1" aria-labelledby="modalImportFleksibelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalImportFleksibelLabel">
                    <i class="bi bi-file-earmark-excel-fill me-2"></i>Impor Tabel Excel (Format Fleksibel)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('bidang2.data-master.import-flexible') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="modul" value="{{ $modul }}">

                <div class="modal-body p-4">
                    <div class="alert alert-success border-0 small mb-3 bg-success-subtle text-success-emphasis">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        <strong>Fleksibel & Dinamis:</strong> Berkas Excel tidak terikat template apapun. Seluruh nama kolom, jumlah kolom, dan susunan data akan otomatis dibuat sesuai isi file yang Anda unggah.
                    </div>

                    <div class="mb-3">
                        <label for="nama_tabel_modal" class="form-label fw-semibold">
                            Nama / Identitas Tabel <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <input type="text" id="nama_tabel_modal" name="nama_tabel" class="form-control" 
                               placeholder="Contoh: IZN, KDZ, MUSTAHIK_2024 (Kosongkan jika mengikuti nama berkas)"
                               style="text-transform: uppercase; font-family: monospace;"
                               oninput="this.value = this.value.toUpperCase()">
                        <div class="form-text small text-muted">Bisa dikosongkan. Jika kosong, sistem otomatis memakai nama file asli.</div>
                    </div>

                    <div class="mb-3">
                        <label for="file_excel_modal" class="form-label fw-semibold">
                            Berkas File Excel / CSV <span class="text-danger">*</span>
                        </label>
                        <input type="file" id="file_excel_modal" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                        <div class="form-text small text-muted">Format berkas: <strong>.xlsx</strong>, <strong>.xls</strong>, atau <strong>.csv</strong> (Maks. 15 MB).</div>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas px-4">
                        <i class="bi bi-upload me-1"></i> Mulai Impor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- MODAL DETAIL BARIS (MENAMPILKAN SELURUH KOLOM VERTIKAL SECARA RESPONSIF) -->
<div class="modal fade" id="modalDetailBaris" tabindex="-1" aria-labelledby="modalDetailBarisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalDetailBarisLabel">
                    <i class="bi bi-card-text me-2"></i>Detail Data Baris #<span id="detailBarisUrutan"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <tbody id="detailBarisTbody">
                            <!-- Diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT NAMA TABEL FLEKSIBEL -->
<div class="modal fade" id="modalEditNamaTabel" tabindex="-1" aria-labelledby="modalEditNamaTabelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalEditNamaTabelLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Nama Tabel Fleksibel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditNamaTabel" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="inputEditNamaTabel" class="form-label fw-semibold small text-muted text-uppercase">
                            <i class="bi bi-tag-fill text-success me-1"></i>Nama Tabel / Identitas Arsip <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="inputEditNamaTabel" name="nama_tabel" class="form-control fw-bold"
                               style="text-transform: uppercase; font-family: monospace;" required
                               placeholder="Contoh: DATA MUSTAHIK DAYAGUNA 2026"
                               oninput="this.value = this.value.toUpperCase()">
                        <div class="form-text small">Nama tabel dapat diubah sesuai kebutuhan tanpa merusak struktur kolom & data yang ada.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="inputEditDeskripsiTabel" class="form-label fw-semibold small text-muted text-uppercase">
                            <i class="bi bi-card-text me-1"></i>Deskripsi / Keterangan Tabel (Opsional)
                        </label>
                        <textarea id="inputEditDeskripsiTabel" name="deskripsi" class="form-control" rows="3"
                                  placeholder="Keterangan singkat mengenai berkas atau tujuan tabel arsip ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas px-4 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Nama Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const detailButtons = document.querySelectorAll('.btn-detail-baris');
    detailButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const urutan = this.dataset.urutan;
            let rowData = {};
            try {
                rowData = JSON.parse(this.dataset.row);
            } catch (e) {
                console.error('Gagal parse row data', e);
            }

            document.getElementById('detailBarisUrutan').textContent = urutan;
            const tbody = document.getElementById('detailBarisTbody');
            tbody.innerHTML = '';

            for (const [key, val] of Object.entries(rowData)) {
                if (key.startsWith('_')) continue;
                const tr = document.createElement('tr');
                const th = document.createElement('th');
                th.className = 'text-muted small py-2 px-3 align-middle bg-light';
                th.style.width = '35%';
                th.textContent = key;

                const td = document.createElement('td');
                td.className = 'fw-semibold text-dark py-2 px-3 align-middle';
                td.textContent = (val !== null && val !== '') ? val : '-';

                tr.appendChild(th);
                tr.appendChild(td);
                tbody.appendChild(tr);
            }

            new bootstrap.Modal(document.getElementById('modalDetailBaris')).show();
        });
    });

    // Edit Nama Tabel Modal
    const editTabelModalEl = document.getElementById('modalEditNamaTabel');
    if (editTabelModalEl) {
        const editTabelModal = new bootstrap.Modal(editTabelModalEl);
        document.querySelectorAll('.btn-edit-nama-tabel').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = document.getElementById('formEditNamaTabel');
                form.action = this.dataset.action;
                document.getElementById('inputEditNamaTabel').value = this.dataset.nama || '';
                document.getElementById('inputEditDeskripsiTabel').value = this.dataset.deskripsi || '';
                editTabelModal.show();
            });
        });
    }
});
</script>

@endsection
