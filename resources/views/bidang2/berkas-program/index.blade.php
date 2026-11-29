@extends('layouts.app')

@php
    $canManage = auth()->user()->isAdmin() || auth()->user()->canEditBidang('2');
    $isDistribusiProg = \App\Http\Controllers\Bidang2\BerkasProgramDayagunaController::isDistribusiProgram($activeProgramKey);
@endphp

@section('title', $activeProgram['name'] . ' - File Pendukung Program')
@section('page_title', 'Bidang 2: File Pendukung Program')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Utama Program Pendayagunaan -->
    <div class="card page-header-card border-0 mb-3 text-white" style="overflow: hidden; border-radius: 12px;">
        <div class="card-body p-3 p-md-4 text-white">
            <div class="row align-items-center g-3">
                <div class="col-xl-6 col-lg-5 col-12">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                            <i class="bi {{ $activeBidang['icon'] }} me-1"></i> {{ $activeBidang['full_label'] }}
                        </span>
                        <span class="badge bg-light text-dark px-2.5 py-1 fw-bold" style="font-size: 0.8rem;">
                            Program #{{ $activeProgram['number'] }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-white" style="font-size: 1.55rem; letter-spacing: -0.3px;">
                        {{ $activeProgram['name'] }}
                    </h3>
                    <p class="mb-0 text-white-50 small" style="line-height: 1.45;">
                        {{ $activeProgram['description'] }}
                    </p>
                </div>

                @if($activeTable)
                <div class="col-xl-6 col-lg-7 col-12">
                    <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-lg-end align-items-center">
                        @if($canManage)
                            <button type="button" class="btn btn-gold btn-sm fw-bold shadow-sm px-3 py-1.5" data-bs-toggle="modal" data-bs-target="#modalSyncMustahik" title="Ambil / Sinkronkan Nama Lengkap Mustahik dari Tabel Arsip Data Mustahik">
                                <i class="bi bi-arrow-repeat me-1 text-success"></i> Tarik Nama Mustahik
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm fw-semibold shadow-sm px-2.5 py-1.5" data-bs-toggle="modal" data-bs-target="#modalImportWordTabel">
                                <i class="bi bi-file-earmark-word-fill me-1 text-warning"></i> Impor Word
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm fw-semibold shadow-sm px-2.5 py-1.5" data-bs-toggle="modal" data-bs-target="#modalImportExcelProgram">
                                <i class="bi bi-file-earmark-spreadsheet-fill me-1 text-warning"></i> Impor Excel
                            </button>
                        @endif
                        <a href="{{ route('bidang2.berkas-program.table.export', array_merge(request()->query(), ['table' => $activeTable->id, 'format' => 'word'])) }}"
                           class="btn btn-light btn-sm fw-bold text-primary shadow-sm px-3 py-1.5" title="Ekspor Word (.docx) Lengkap Seluruh Nama Mustahik Beserta Rincian Harga Bahan & Dana Anggaran">
                            <i class="bi bi-file-earmark-word-fill me-1 text-primary"></i> Ekspor Word Lengkap (.docx)
                        </a>
                        <a href="{{ route('bidang2.berkas-program.table.export', array_merge(request()->query(), ['table' => $activeTable->id, 'format' => 'excel'])) }}"
                           class="btn btn-outline-light btn-sm fw-semibold shadow-sm px-2.5 py-1.5" title="Ekspor Excel (.xlsx) Lengkap Seluruh Nama Mustahik">
                            <i class="bi bi-file-earmark-excel me-1 text-warning"></i> Ekspor Excel
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Mustahik & Rincian Anggaran Bahan pada Tabel Aktif -->
    @if($activeTable)
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border shadow-xs p-3 h-100 mb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success-subtle text-success flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Nama Mustahik</div>
                        <div class="fw-bold fs-5 text-dark">{{ number_format($summaryStats['total_mustahik'], 0, ',', '.') }} Orang</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Dari Arsip Data Mustahik {{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border shadow-xs p-3 h-100 mb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-card-checklist fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Sudah Diisi Rincian Bahan</div>
                        <div class="fw-bold fs-5 text-primary">{{ $summaryStats['sudah_diisi'] }} / {{ $summaryStats['total_mustahik'] }} Mustahik</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Klik "Daftar Rincian Harga Bahan" di baris</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border shadow-xs p-3 h-100 mb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-warning-subtle text-dark flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-wallet2 fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Dana yang Dianggarkan</div>
                        <div class="fw-bold fs-5 text-dark">Rp {{ number_format($summaryStats['total_dana_anggaran'], 0, ',', '.') }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Akumulasi anggaran seluruh mustahik</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card card-custom border shadow-xs p-3 h-100 mb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success text-white flex-shrink-0" style="width: 44px; height: 44px;">
                        <i class="bi bi-calculator-fill fs-5 text-warning"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Harga Bahan (Otomatis)</div>
                        <div class="fw-bold fs-5 text-success">Rp {{ number_format($summaryStats['total_harga_bahan_all'], 0, ',', '.') }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Akumulasi total bahan semua mustahik</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Navigasi 3 Bidang & 11 Program Pendayagunaan -->
    <div class="card card-custom border shadow-sm mb-3">
        <div class="card-header bg-white py-2.5 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-grid-1x2-fill text-success"></i>
                <span class="fw-bold text-dark small text-uppercase" style="letter-spacing: 0.4px;">Pilih Program:</span>
            </div>

            <!-- Tab Pemilih 3 Bidang Utama -->
            <div class="d-flex flex-wrap gap-1.5">
                @foreach($catalog as $bKey => $bItem)
                    @php
                        $firstProgKey = array_key_first($bItem['programs']);
                        $isBidangActive = ($activeBidangKey === $bKey);
                    @endphp
                    <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $bKey, 'program' => $firstProgKey]) }}"
                       class="btn btn-sm {{ $isBidangActive ? 'btn-baznas fw-bold shadow-xs' : 'btn-outline-secondary' }} px-3 py-1">
                        <i class="bi {{ $bItem['icon'] }} me-1"></i>
                        {{ $bItem['label'] }}
                        <span class="badge {{ $isBidangActive ? 'bg-warning text-dark' : 'bg-light text-dark border' }} ms-1">
                            {{ count($bItem['programs']) }} Program
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Daftar Program dalam Bidang Aktif -->
        <div class="card-body p-3 bg-light bg-opacity-50">
            <div class="row g-2">
                @foreach($activeBidang['programs'] as $pKey => $prog)
                    @php
                        $isProgActive = ($activeProgramKey === $pKey);
                        $pStat = $programStats[$pKey] ?? ['tables_count' => 2, 'words_count' => 0];
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $activeBidangKey, 'program' => $pKey]) }}"
                           class="text-decoration-none d-block h-100">
                            <div class="p-2.5 rounded-3 border h-100 d-flex align-items-center justify-content-between gap-2 transition-all {{ $isProgActive ? 'bg-white border-success shadow-sm' : 'bg-white bg-opacity-75 border-light-subtle' }}"
                                 style="{{ $isProgActive ? 'border: 2px solid #164D3A !important; background-color: #F2F9F5 !important;' : '' }}">
                                <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                          style="width: 34px; height: 34px; font-size: 0.85rem; {{ $isProgActive ? 'background-color: #164D3A; color: #D9A441;' : 'background-color: #E2E8F0; color: #334155;' }}">
                                        {{ $prog['number'] }}
                                    </span>
                                    <div class="text-truncate">
                                        <div class="fw-bold text-truncate {{ $isProgActive ? 'text-success' : 'text-dark' }}" style="font-size: 0.88rem;" title="{{ $prog['name'] }}">
                                            {{ $prog['name'] }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.74rem;">
                                            <i class="bi bi-table me-1"></i>{{ $pStat['tables_count'] }} Tabel Pendukung
                                            @if($pStat['words_count'] > 0)
                                                &bull; <i class="bi bi-file-earmark-word-fill text-primary ms-1"></i>{{ $pStat['words_count'] }} File Word
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if($isProgActive)
                                    <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Pemilih Tabel Fleksibel Pendukung dalam Program Ini -->
    <div class="card card-custom border shadow-sm mb-3">
        <div class="card-body p-2.5 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-bold text-muted ps-1">
                    <i class="bi bi-layers-fill text-success me-1"></i>Tabel Pendukung Program:
                </span>

                @foreach($programTables as $pt)
                    @php
                        $isTabActive = ($activeTable && $activeTable->id === $pt->id);
                    @endphp
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $activeBidangKey, 'program' => $activeProgramKey, 'table_id' => $pt->id]) }}"
                           class="btn {{ $isTabActive ? 'btn-baznas fw-bold shadow-xs' : 'btn-outline-secondary' }}">
                            <i class="bi {{ str_contains(mb_strtolower($pt->nama_tabel), 'persyaratan') ? 'bi-card-checklist' : 'bi-calculator-fill' }} me-1"></i>
                            {{ $pt->nama_tabel }}
                            <span class="badge {{ $isTabActive ? 'bg-warning text-dark' : 'bg-light text-dark border' }} ms-1">
                                {{ $pt->jumlah_baris }} Mustahik
                            </span>
                        </a>
                        @if($canManage && $programTables->count() > 1)
                            <form action="{{ route('bidang2.berkas-program.table.destroy', $pt) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus tabel [{{ $pt->nama_tabel }}] beserta seluruh datanya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn {{ $isTabActive ? 'btn-baznas text-warning' : 'btn-outline-secondary text-danger' }} px-1.5"
                                        title="Hapus Tabel Ini">
                                    <i class="bi bi-x-lg" style="font-size: 0.72rem;"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach

                @if($canManage)
                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalBuatTabelBaru">
                        <i class="bi bi-plus-circle me-1"></i> Buat Tabel Baru
                    </button>
                @endif
            </div>

            @if($activeTable && $canManage)
                <div class="d-flex align-items-center gap-1.5">
                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalSyncMustahik">
                        <i class="bi bi-arrow-repeat me-1"></i> Sinkronkan dari Arsip Data Mustahik
                    </button>
                </div>
            @endif
        </div>
    </div>

    @if($activeTable)
        <!-- Panel Dokumen Word (.doc / .docx) Pendukung & Ekspor Word Lengkap Seluruh Nama -->
        <div class="card card-custom border shadow-sm mb-3" style="border-left: 4px solid #1E429F !important;">
            <div class="card-body p-3">
                <div class="d-md-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-file-earmark-word-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                Dokumen Word (.docx) & Ekspor Lengkap Semua Mustahik — <span class="text-primary">{{ $activeTable->nama_tabel }}</span>
                            </h6>
                            <small class="text-muted">
                                Ekspor hasil pengisian <strong>Daftar Rincian Harga Bahan</strong> dan <strong>Rincian Dana yang Dianggarkan</strong> ke 1 file Word (`.docx`) lengkap untuk seluruh nama mustahik pada tabel ini.
                            </small>
                        </div>
                    </div>
                    <div class="mt-2 mt-md-0 d-flex flex-wrap gap-2 flex-shrink-0">
                        <a href="{{ route('bidang2.berkas-program.table.export', array_merge(request()->query(), ['table' => $activeTable->id, 'format' => 'word'])) }}"
                           class="btn btn-sm btn-primary fw-bold px-3 shadow-xs" title="Ekspor seluruh nama mustahik beserta rincian bahan 1, 2, dst., harga, total otomatis, dan dana yang dianggarkan ke 1 file Word (.docx)">
                            <i class="bi bi-file-earmark-word-fill me-1 text-warning"></i> Ekspor Word Lengkap Semua Nama (.docx)
                        </a>
                        @if($canManage)
                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalImportWordTabel">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Impor Word (.doc/.docx)
                            </button>
                        @endif
                    </div>
                </div>

                @if($tableWordFiles->isNotEmpty())
                    <div class="row g-2 mt-2 pt-2 border-top">
                        @foreach($tableWordFiles as $wf)
                            <div class="col-md-6 col-xl-4">
                                <div class="p-2 rounded border bg-light d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <i class="bi bi-file-earmark-word-fill text-primary fs-4 flex-shrink-0"></i>
                                        <div class="text-truncate">
                                            <div class="fw-bold text-dark small text-truncate" title="{{ $wf->file_title ?: $wf->file_name }}">
                                                {{ $wf->file_title ?: $wf->file_name }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ $wf->file_name }} &bull; {{ $wf->file_size ? number_format($wf->file_size / 1024, 1) . ' KB' : '-' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                        <a href="{{ route('bidang2.berkas-program.word.download', $wf->id) }}"
                                           class="btn btn-sm btn-primary py-1 px-2 fw-semibold" title="Unduh File Word Ini">
                                            <i class="bi bi-download me-1"></i> Unduh
                                        </a>
                                        @if($canManage)
                                            <form action="{{ route('bidang2.berkas-program.word.destroy', $wf->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus file Word [{{ $wf->file_title ?: $wf->file_name }}]?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Hapus File Word">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Filter & Pencarian Fleksibel -->
        <div class="card card-custom border shadow-sm mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('bidang2.berkas-program.index') }}">
                    <input type="hidden" name="bidang" value="{{ $activeBidangKey }}">
                    <input type="hidden" name="program" value="{{ $activeProgramKey }}">
                    <input type="hidden" name="table_id" value="{{ $activeTable->id }}">

                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted mb-1">
                                <i class="bi bi-search me-1 text-success"></i>Cari Nama Lengkap Mustahik / Rincian Bahan
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0"
                                       placeholder="Ketik nama mustahik atau nama bahan...">
                            </div>
                        </div>

                        @foreach(array_slice($columns, 0, 3, true) as $colIdx => $colName)
                            @php
                                $paramName = 'f_col_' . $colIdx;
                                $currentVal = request($paramName, '');
                                $opts = $columnFilterOptions[$colName] ?? [];
                            @endphp
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted mb-1 text-truncate d-block" title="Filter: {{ $colName }}">
                                    {{ $colName }}
                                </label>
                                @if(!empty($opts) && count($opts) <= 35)
                                    <select name="{{ $paramName }}" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="">-- Semua --</option>
                                        @foreach($opts as $optVal)
                                            <option value="{{ $optVal }}" @selected($currentVal === (string) $optVal)>
                                                {{ \Illuminate\Support\Str::limit($optVal, 38) }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="{{ $paramName }}" value="{{ $currentVal }}" class="form-control form-control-sm"
                                           placeholder="Filter {{ $colName }}...">
                                @endif
                            </div>
                        @endforeach

                        <div class="col-md-2 d-flex gap-1.5 align-items-end">
                            <button type="submit" class="btn btn-sm btn-baznas flex-grow-1 fw-bold">
                                <i class="bi bi-funnel-fill me-1"></i> Filter
                            </button>
                            <a href="{{ route('bidang2.berkas-program.index', ['bidang' => $activeBidangKey, 'program' => $activeProgramKey, 'table_id' => $activeTable->id]) }}"
                               class="btn btn-sm btn-light border px-2" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Utama: Daftar Nama Lengkap Mustahik & Rincian Harga Bahan -->
        <div class="card card-custom border shadow-sm mb-4" style="overflow: hidden; border-radius: 12px;">
            <div class="card-header py-3 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background-color: #14532D;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill text-warning fs-5"></i>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="fw-bold mb-0 text-white" style="font-size: 1rem;">
                                {{ $activeTable->nama_tabel }}
                            </h5>
                            @if($canManage)
                                <button type="button" class="btn btn-xs btn-outline-warning py-0 px-2 text-warning btn-edit-nama-tabel"
                                        style="font-size: 0.72rem; border-color: rgba(255,193,7,0.5);"
                                        data-id="{{ $activeTable->id }}"
                                        data-nama="{{ $activeTable->nama_tabel }}"
                                        data-deskripsi="{{ $activeTable->deskripsi }}"
                                        data-action="{{ route('bidang2.data-master.update', $activeTable) }}"
                                        title="Ubah Nama Tabel Ini">
                                    <i class="bi bi-pencil-square me-1"></i> Edit Nama
                                </button>
                            @endif
                        </div>
                        @if(!empty($activeTable->deskripsi))
                            <div class="text-white-50 small mt-0.5">
                                <i class="bi bi-card-text me-1 text-warning"></i>{{ $activeTable->deskripsi }}
                            </div>
                        @endif
                        <small class="text-white-50" style="font-size: 0.76rem;">
                            Menampilkan Nama Lengkap Mustahik dari Arsip Data Mustahik — Klik tombol <strong class="text-warning">"DAFTAR RINCIAN HARGA BAHAN"</strong> pada baris nama untuk mengisi bahan & anggaran.
                        </small>
                    </div>
                </div>

                <!-- Tombol Aksi Tabel -->
                <div class="d-flex flex-wrap align-items-center gap-1.5">
                    @if($canManage)
                        <button type="button" class="btn btn-sm btn-gold fw-bold px-2.5 py-1" data-bs-toggle="modal" data-bs-target="#modalTambahMustahik">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Nama Mustahik
                        </button>
                        <button type="button" class="btn btn-sm btn-light fw-semibold px-2.5 py-1 text-primary" data-bs-toggle="modal" data-bs-target="#modalImportWordTabel">
                            <i class="bi bi-file-earmark-word-fill me-1 text-primary"></i> Impor Word
                        </button>
                        <button type="button" class="btn btn-sm btn-light fw-semibold px-2.5 py-1 text-success" data-bs-toggle="modal" data-bs-target="#modalImportExcelProgram">
                            <i class="bi bi-file-earmark-excel-fill me-1 text-success"></i> Impor Excel
                        </button>
                    @endif

                    <a href="{{ route('bidang2.berkas-program.table.export', array_merge(request()->query(), ['table' => $activeTable->id, 'format' => 'word'])) }}"
                       class="btn btn-sm btn-outline-light fw-bold px-2.5 py-1" title="Ekspor Word (.docx) Lengkap Seluruh Nama Mustahik">
                        <i class="bi bi-file-earmark-word-fill me-1 text-warning"></i> Ekspor Word Lengkap
                    </a>
                    <a href="{{ route('bidang2.berkas-program.table.export', array_merge(request()->query(), ['table' => $activeTable->id, 'format' => 'excel'])) }}"
                       class="btn btn-sm btn-outline-light fw-semibold px-2.5 py-1" title="Ekspor Excel (.xlsx) Lengkap Seluruh Nama Mustahik">
                        <i class="bi bi-file-earmark-excel-fill me-1 text-warning"></i> Ekspor Excel Lengkap
                    </a>

                    @if($canManage && $rows->total() > 0)
                        <button type="button" class="btn btn-sm btn-danger fw-semibold px-2.5 py-1 d-none" id="btnHapusBarisTerpilih" onclick="submitBatchDeleteBaris('selected')">
                            <i class="bi bi-trash-fill me-1"></i> Hapus Dipilih (<span id="countBarisTerpilih">0</span>)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-warning fw-semibold px-2.5 py-1" onclick="submitBatchDeleteBaris('all')">
                            <i class="bi bi-trash3 me-1"></i> Hapus Semua
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body p-0">
                <form id="formBatchDeleteBaris" action="{{ route('bidang2.berkas-program.baris.batch-delete', $activeTable->id) }}" method="POST" class="d-none">
                    @csrf
                    <input type="hidden" name="action" id="batchDeleteBarisAction" value="selected">
                    <div id="batchDeleteBarisInputs"></div>
                </form>

                <div class="table-responsive w-100" style="overflow-x: auto;">
                    <table class="table table-hover table-striped align-middle mb-0 w-100" style="min-width: 1020px;">
                        <thead style="background-color: #14532D;">
                            <tr style="background-color: #14532D; color: #FFFFFF;">
                                @if($canManage)
                                    <th class="ps-3 py-3 text-center" style="width: 42px; background-color: #14532D !important;">
                                        <input type="checkbox" class="form-check-input" id="checkAllBarisProgram" title="Pilih Semua Baris">
                                    </th>
                                @endif
                                <th class="py-3 text-white text-center text-nowrap" style="width: 52px; background-color: #14532D !important;">No</th>
                                <th class="py-3 text-white text-nowrap" style="min-width: 210px; background-color: #14532D !important;">Nama Lengkap Mustahik</th>
                                <th class="py-3 text-white text-nowrap" style="width: 175px; background-color: #14532D !important;">Rincian Dana Dianggarkan</th>
                                <th class="py-3 text-white" style="min-width: 270px; background-color: #14532D !important;">Daftar Rincian Bahan & Harga</th>
                                <th class="py-3 text-white text-nowrap" style="width: 170px; background-color: #14532D !important;">Total Harga Bahan (Otomatis)</th>
                                <th class="text-center pe-3 py-3 text-white text-nowrap" style="width: 340px; background-color: #14532D !important;">
                                    Fitur & Aksi Rincian Bahan
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $idx => $item)
                                @php
                                    $rowWords       = $rowWordFilesMap[$item->id] ?? collect();
                                    $latestRowWord  = $rowWords->first();
                                    $namaMustahik   = $item->data['Nama Lengkap Mustahik'] ?? (reset($item->data) ?: ('Mustahik #' . $item->urutan));
                                    $danaAnggaran   = (float) ($item->data['_dana_dianggarkan'] ?? 0);
                                    $totalHarga     = (float) ($item->data['_total_harga'] ?? 0);
                                    $catatanDana    = (string) ($item->data['_catatan_anggaran'] ?? '');
                                    $itemsBahanList = $item->data['_items_bahan'] ?? [];
                                @endphp
                                <tr>
                                    @if($canManage)
                                        <td class="ps-3 py-2.5 text-center">
                                            <input type="checkbox" class="form-check-input check-baris-item" value="{{ $item->id }}">
                                        </td>
                                    @endif
                                    <td class="py-2.5 text-center text-muted fw-bold small">
                                        {{ $rows->firstItem() + $idx }}
                                    </td>

                                    <!-- Nama Lengkap Mustahik -->
                                    <td class="py-2.5">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success-subtle text-success fw-bold flex-shrink-0"
                                                  style="width: 32px; height: 32px; font-size: 0.82rem;">
                                                {{ strtoupper(substr(trim($namaMustahik), 0, 1)) }}
                                            </span>
                                            <div>
                                                <div class="fw-bold text-dark" style="font-size: 0.94rem;">{{ $namaMustahik }}</div>
                                                <div class="d-flex align-items-center gap-1 flex-wrap mt-0.5">
                                                    <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">
                                                        <i class="bi bi-check2-circle text-success me-0.5"></i>Arsip Data Mustahik
                                                    </span>
                                                    @php
                                                        $meta = $item->data['_extra_meta'] ?? [];
                                                    @endphp
                                                    @if(!empty($meta['nama_bencana']))
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem;">
                                                            <i class="bi bi-exclamation-triangle-fill me-0.5"></i>Bencana: {{ $meta['nama_bencana'] }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($meta['program_manual']))
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">
                                                            <i class="bi bi-box2-fill me-0.5"></i>Paket: {{ Str::limit($meta['program_manual'], 25) }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($meta['nama_program']))
                                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle" style="font-size: 0.68rem;">
                                                            <i class="bi bi-briefcase me-0.5"></i>{{ Str::limit($meta['nama_program'], 25) }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($meta['jenis_bantuan']))
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem;">
                                                            <i class="bi bi-tag me-0.5"></i>{{ Str::limit($meta['jenis_bantuan'], 20) }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($meta['asal_proposal']))
                                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size: 0.68rem;" title="Keterangan Proposal: {{ $meta['asal_proposal'] }}">
                                                            <i class="bi bi-file-earmark-text me-0.5"></i>{{ Str::limit($meta['asal_proposal'], 20) }}
                                                        </span>
                                                    @endif
                                                    @if(!empty($meta['tanggal_kegiatan']))
                                                        <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                                                            <i class="bi bi-calendar3 me-0.5"></i>{{ $meta['tanggal_kegiatan'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Rincian Dana yang Dianggarkan -->
                                    <td class="py-2.5 text-nowrap">
                                        @if($danaAnggaran > 0)
                                            <div class="fw-bold text-dark font-monospace">
                                                Rp {{ number_format($danaAnggaran, 0, ',', '.') }}
                                            </div>
                                            @if($catatanDana !== '')
                                                <div class="text-muted text-truncate" style="font-size: 0.73rem; max-width: 170px;" title="{{ $catatanDana }}">
                                                    {{ $catatanDana }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-muted small fst-italic">Belum dianggarkan</span>
                                        @endif
                                    </td>

                                    <!-- Daftar Rincian Bahan & Harga -->
                                    <td class="py-2.5">
                                        @if(!empty($itemsBahanList))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($itemsBahanList as $bIdx => $bItem)
                                                    <span class="badge bg-light text-dark border px-2 py-1 fw-normal" style="font-size: 0.76rem;">
                                                        <strong class="text-success">Bahan {{ $bIdx + 1 }}:</strong>
                                                        {{ $bItem['nama_bahan'] ?? '-' }}
                                                        <strong class="text-dark ms-1">(Rp {{ number_format((float) ($bItem['harga'] ?? 0), 0, ',', '.') }})</strong>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1 fw-normal">
                                                <i class="bi bi-exclamation-circle me-1"></i>Belum ada rincian bahan — Klik tombol di kanan
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Total Harga Bahan Otomatis -->
                                    <td class="py-2.5 text-nowrap">
                                        @if($totalHarga > 0)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold font-monospace" style="font-size: 0.85rem;">
                                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="text-muted font-monospace small">Rp 0</span>
                                        @endif
                                    </td>

                                    <!-- Aksi: DAFTAR RINCIAN HARGA BAHAN, Export Excel, Export Word, Hapus -->
                                    <td class="text-center pe-3 py-2.5 text-nowrap">
                                        <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-center">
                                            <!-- TOMBOL UTAMA: DAFTAR RINCIAN HARGA BAHAN -->
                                            <a href="{{ route('bidang2.berkas-program.baris.rincian', [$activeTable->id, $item->id]) }}"
                                               class="btn btn-sm btn-baznas fw-bold px-2.5 py-1 shadow-xs"
                                               title="Buka Form Daftar Rincian Harga Bahan (Bahan 1, 2, dst. + Harga + Total Otomatis + Rincian Dana yang Dianggarkan) untuk {{ $namaMustahik }}">
                                                <i class="bi bi-calculator-fill text-warning me-1"></i> DAFTAR RINCIAN HARGA BAHAN
                                            </a>

                                            <!-- Export Excel Mustahik Ini -->
                                            <a href="{{ route('bidang2.berkas-program.baris.export-excel', [$activeTable->id, $item->id]) }}"
                                               class="btn btn-sm btn-outline-success px-2 py-1 fw-semibold"
                                               title="Export Excel (.xlsx) Rincian Harga Bahan {{ $namaMustahik }}">
                                                <i class="bi bi-file-earmark-excel-fill"></i>
                                            </a>

                                            <!-- Unduh Word Mustahik Ini -->
                                            <a href="{{ route('bidang2.berkas-program.baris.export-word', [$activeTable->id, $item->id]) }}"
                                               class="btn btn-sm {{ $latestRowWord ? 'btn-primary' : 'btn-outline-primary' }} px-2 py-1 fw-semibold"
                                               title="Unduh Word (.docx) Rincian Harga Bahan {{ $namaMustahik }}">
                                                <i class="bi bi-file-earmark-word-fill"></i>
                                            </a>

                                            @if($canManage)
                                                <!-- Hapus Baris -->
                                                <form action="{{ route('bidang2.berkas-program.baris.destroy', [$activeTable->id, $item->id]) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Hapus nama mustahik [{{ $namaMustahik }}] dari tabel ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light border text-danger px-2 py-1" title="Hapus Baris">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $canManage ? 7 : 6 }}" class="text-center py-5 text-muted">
                                        <i class="bi bi-people fs-2 d-block mb-2 text-muted"></i>
                                        <div class="fw-bold text-dark mb-1">Belum ada Nama Lengkap Mustahik pada tabel ini.</div>
                                        <div class="small mb-3">Klik tombol <strong>"Tarik Nama Mustahik"</strong> untuk mengambil nama lengkap mustahik secara otomatis dari Tabel Arsip Data Mustahik, atau tambahkan nama baru.</div>
                                        @if($canManage)
                                            <div class="d-inline-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-baznas fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalSyncMustahik">
                                                    <i class="bi bi-arrow-repeat me-1 text-warning"></i> Tarik Nama dari Arsip Data Mustahik
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-success fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalTambahMustahik">
                                                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Nama Mustahik
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($rows instanceof \Illuminate\Pagination\LengthAwarePaginator && $rows->hasPages())
                <div class="card-footer bg-white py-2.5 px-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $rows->firstItem() }} – {{ $rows->lastItem() }} dari total {{ $rows->total() }} mustahik
                    </small>
                    {{ $rows->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="card card-custom border-0 shadow-sm mb-3">
            <div class="card-body py-5 text-center">
                <i class="bi bi-table text-muted d-block mb-2" style="font-size: 2.5rem;"></i>
                <h6 class="fw-bold text-dark mb-1">Belum Ada Tabel Pendukung untuk {{ $activeProgram['name'] }}</h6>
                <p class="text-muted small mb-3">
                    Inisialisasi tabel bawaan dan sinkronkan nama mustahik, atau buat tabel pendukung baru secara manual.
                </p>
                @if($canManage)
                    <div class="d-inline-flex flex-wrap justify-content-center gap-2">
                        <form action="{{ route('bidang2.berkas-program.sync-mustahik') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="program" value="{{ $activeProgramKey }}">
                            <button type="submit" class="btn btn-baznas btn-sm px-3 fw-semibold">
                                <i class="bi bi-arrow-repeat me-1"></i> Inisialisasi Tabel &amp; Sinkronkan Mustahik
                            </button>
                        </form>
                        <button type="button" class="btn btn-outline-success btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalBuatTabelBaru">
                            <i class="bi bi-plus-circle me-1"></i> Buat Tabel Baru
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif

</div>

{{-- =====================================================================
     MODAL 1: TARIK / SINKRONKAN NAMA LENGKAP MUSTAHIK DARI ARSIP DATA MUSTAHIK
     ===================================================================== --}}
@if($canManage && $activeTable)
<div class="modal fade" id="modalSyncMustahik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" action="{{ route('bidang2.berkas-program.sync-mustahik') }}" method="POST">
            @csrf
            <input type="hidden" name="program" value="{{ $activeProgramKey }}">
            <input type="hidden" name="table_id" value="{{ $activeTable->id }}">

            <div class="modal-header text-white" style="background-color: #164D3A;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="bi bi-arrow-repeat text-warning me-2"></i>Tarik Nama Lengkap Mustahik
                    </h5>
                    <small class="text-white-50">Ambil daftar Nama Lengkap Mustahik dari Arsip Data Mustahik {{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Pilih Sumber Tabel Arsip Data Mustahik {{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }}</label>
                    <select name="source_table_id" class="form-select">
                        <option value="">-- Otomatis dari Seluruh Data Mustahik {{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }} --</option>
                        @foreach($mustahikSourceTables as $srcTbl)
                            <option value="{{ $srcTbl->id }}">
                                [{{ strtoupper($srcTbl->scope ?: 'Master') }}] {{ $srcTbl->nama_tabel }} ({{ $srcTbl->jumlah_baris }} Baris)
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Sistem hanya akan mengambil kolom <strong>Nama Lengkap Mustahik</strong> dari tabel sumber yang dipilih.</div>
                </div>

                <div class="form-check p-3 rounded border bg-light ms-0">
                    <input class="form-check-input ms-0 me-2" type="checkbox" name="replace_existing" value="1" id="checkReplaceExisting">
                    <label class="form-check-label small fw-semibold text-dark" for="checkReplaceExisting">
                        Ganti / Reset baris lama pada tabel ini (Kosongkan jika hanya ingin menambahkan nama yang belum ada)
                    </label>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-baznas btn-sm px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1 text-warning"></i> Tarik Nama Mustahik Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================================
     MODAL 2: TAMBAH NAMA LENGKAP MUSTAHIK & LANGSUNG ISI RINCIAN BAHAN
     ===================================================================== --}}
<div class="modal fade" id="modalTambahMustahik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" action="{{ route('bidang2.berkas-program.baris.store', $activeTable->id) }}" method="POST">
            @csrf
            <div class="modal-header text-white" style="background-color: #164D3A;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="bi bi-person-plus-fill text-warning me-2"></i>Tambah Nama Mustahik
                    </h5>
                    <small class="text-white-50">{{ $activeProgram['name'] }}</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Nama Lengkap Mustahik <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mustahik" class="form-control fw-bold"
                           placeholder="Masukkan nama lengkap mustahik..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Rincian Dana yang Dianggarkan (Rp) (Opsional)</label>
                    <input type="text" name="dana_dianggarkan" class="form-control"
                           placeholder="Contoh: 5.000.000">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="open_rincian" value="1" id="checkOpenRincianDirect" checked>
                    <label class="form-check-label small fw-semibold text-dark" for="checkOpenRincianDirect">
                        Langsung buka Form <strong>Daftar Rincian Harga Bahan</strong> setelah nama disimpan
                    </label>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-baznas btn-sm px-4 fw-bold">
                    <i class="bi bi-save2-fill me-1 text-warning"></i> Simpan & Lanjutkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================================
     MODAL 3: IMPOR DOKUMEN WORD (.DOC / .DOCX) KE TABEL PROGRAM
     ===================================================================== --}}
<div class="modal fade" id="modalImportWordTabel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" action="{{ route('bidang2.berkas-program.import-word') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="program" value="{{ $activeProgramKey }}">
            <input type="hidden" name="table_id" value="{{ $activeTable->id }}">

            <div class="modal-header text-white" style="background-color: #164D3A;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="bi bi-file-earmark-word-fill text-warning me-2"></i>Impor Dokumen Word (.doc / .docx) — {{ $activeProgram['short_name'] }}
                    </h5>
                    <small class="text-white-50">Unggah file Word pendukung (Formulir Persyaratan, Daftar Rincian Harga Bahan, RAB, SOP) ke tabel ini</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Judul / Nama Dokumen Word Pendukung</label>
                    <input type="text" name="judul_dokumen" class="form-control"
                           placeholder="Contoh: Formulir Persyaratan Penerima Manfaat {{ $activeProgram['short_name'] }} 2026">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Pilih File Microsoft Word (.doc / .docx) <span class="text-danger">*</span></label>
                    <input type="file" name="word_file" class="form-control" accept=".doc,.docx" required>
                </div>

                <div class="p-3 rounded border bg-light">
                    <label class="form-label small fw-bold text-dark mb-2">
                        <i class="bi bi-gear-fill text-success me-1"></i>Mode Pemrosesan File Word (.docx):
                    </label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="extract_mode" id="modeAttachOnly" value="attach_only" checked>
                        <label class="form-check-label small fw-semibold text-dark" for="modeAttachOnly">
                            Simpan sebagai Berkas Word Pendukung pada Tabel Ini (Bisa diunduh kapan saja)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="extract_mode" id="modeAppendRows" value="append_rows">
                        <label class="form-check-label small fw-semibold text-dark" for="modeAppendRows">
                            Simpan File Word & Ekstrak Daftar Nama dari Tabel di Dalam Word (.docx) ke Tabel Ini
                        </label>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-baznas btn-sm px-4 fw-bold">
                    <i class="bi bi-cloud-arrow-up-fill me-1 text-warning"></i> Impor Dokumen Word
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =====================================================================
     MODAL 4: IMPOR EXCEL / CSV KE PROGRAM (OTOMATIS AMBIL NAMA LENGKAP MUSTAHIK)
     ===================================================================== --}}
<div class="modal fade" id="modalImportExcelProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" action="{{ route('bidang2.berkas-program.import-excel') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="program" value="{{ $activeProgramKey }}">
            <input type="hidden" name="table_id" value="{{ $activeTable->id }}">

            <div class="modal-header text-white" style="background-color: #164D3A;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="bi bi-file-earmark-excel-fill text-warning me-2"></i>Impor Excel Mustahik — {{ $activeProgram['short_name'] }}
                    </h5>
                    <small class="text-white-50">Otomatis mengekstrak Nama Lengkap Mustahik dari berkas Excel (.xlsx/.xls/.csv)</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Pilih Mode Impor Excel <span class="text-danger">*</span></label>
                    <select name="target_mode" class="form-select" onchange="document.getElementById('boxNamaTabelExcelBaru').style.display = (this.value === 'new_table' ? 'block' : 'none');">
                        <option value="only_names_active">Ambil Hanya Nama Lengkap Mustahik ke Tabel Aktif ({{ $activeTable->nama_tabel }})</option>
                        <option value="new_table">Buat Sebagai Tabel Baru pada {{ $activeProgram['short_name'] }} (Ambil Nama Lengkap Mustahik)</option>
                    </select>
                </div>

                <div class="mb-3" id="boxNamaTabelExcelBaru" style="display: none;">
                    <label class="form-label small fw-bold text-dark">Nama Tabel Baru (Opsional)</label>
                    <input type="text" name="nama_tabel" class="form-control"
                           placeholder="Contoh: DAFTAR MUSTAHIK TAHAP II - {{ mb_strtoupper($activeProgram['short_name']) }}">
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-bold text-dark">Pilih File Excel / CSV (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                    <div class="form-text">Sistem otomatis mendeteksi kolom Nama Lengkap Mustahik dari file Excel yang diunggah.</div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-baznas btn-sm px-4 fw-bold">
                    <i class="bi bi-file-earmark-arrow-up-fill me-1 text-warning"></i> Proses Impor Excel
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- =====================================================================
     MODAL 5: BUAT TABEL BARU PADA PROGRAM
     ===================================================================== --}}
@if($canManage)
<div class="modal fade" id="modalBuatTabelBaru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg" action="{{ route('bidang2.berkas-program.table.store') }}" method="POST">
            @csrf
            <input type="hidden" name="program" value="{{ $activeProgramKey }}">
            <div class="modal-header text-white" style="background-color: #164D3A;">
                <h5 class="modal-title fw-bold mb-0">
                    <i class="bi bi-table text-warning me-2"></i>Buat Tabel Pendukung Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Nama Tabel / Berkas <span class="text-danger">*</span></label>
                    <input type="text" name="nama_tabel" class="form-control"
                           placeholder="Contoh: DAFTAR RINCIAN HARGA BAHAN TAHAP II - {{ mb_strtoupper($activeProgram['short_name']) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" class="form-control"
                           placeholder="Keterangan singkat fungsi tabel ini...">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-dark">Tarik Nama Lengkap Mustahik Dari ({{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }}):</label>
                    <select name="source_table_id" class="form-select">
                        <option value="">-- Otomatis dari Data Mustahik {{ $isDistribusiProg ? 'Distribusi' : 'Dayaguna' }} --</option>
                        @foreach($mustahikSourceTables as $srcTbl)
                            <option value="{{ $srcTbl->id }}">
                                [{{ strtoupper($srcTbl->scope ?: 'Master') }}] {{ $srcTbl->nama_tabel }} ({{ $srcTbl->jumlah_baris }} Baris)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-baznas btn-sm px-4 fw-bold">
                    <i class="bi bi-plus-circle-fill me-1 text-warning"></i> Buat Tabel
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@if($activeTable)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAllBarisProgram');
        const itemChecks = document.querySelectorAll('.check-baris-item');
        const btnDeleteSelected = document.getElementById('btnHapusBarisTerpilih');
        const countSpan = document.getElementById('countBarisTerpilih');

        function updateBulkButtonState() {
            const checked = document.querySelectorAll('.check-baris-item:checked');
            if (btnDeleteSelected && countSpan) {
                countSpan.textContent = checked.length;
                if (checked.length > 0) {
                    btnDeleteSelected.classList.remove('d-none');
                } else {
                    btnDeleteSelected.classList.add('d-none');
                }
            }
        }

        checkAll?.addEventListener('change', function () {
            itemChecks.forEach(c => { c.checked = checkAll.checked; });
            updateBulkButtonState();
        });

        itemChecks.forEach(c => {
            c.addEventListener('change', updateBulkButtonState);
        });
    });

    function submitBatchDeleteBaris(mode) {
        const form = document.getElementById('formBatchDeleteBaris');
        const actionInput = document.getElementById('batchDeleteBarisAction');
        const inputsContainer = document.getElementById('batchDeleteBarisInputs');
        if (!form || !actionInput || !inputsContainer) return;

        inputsContainer.innerHTML = '';
        actionInput.value = mode;

        if (mode === 'all') {
            if (!confirm('Apakah Anda yakin ingin menghapus SELURUH baris pada tabel ini?')) {
                return;
            }
            form.submit();
            return;
        }

        const checked = document.querySelectorAll('.check-baris-item:checked');
        if (checked.length === 0) {
            alert('Pilih minimal 1 baris data yang ingin dihapus.');
            return;
        }

        if (!confirm('Hapus ' + checked.length + ' baris mustahik yang dipilih dari tabel ini?')) {
            return;
        }

        checked.forEach(c => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'ids[]';
            inp.value = c.value;
            inputsContainer.appendChild(inp);
        });

        form.submit();
    }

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
</script>
@endpush
@endif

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
                               placeholder="Contoh: DAFTAR MUSTAHIK & RINCIAN HARGA BAHAN"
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
@endsection
