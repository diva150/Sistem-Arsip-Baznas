@extends('layouts.app')

@section('title', 'Dokumen SK & SOP Administrasi - SIAPZ')
@section('page_title', 'Bidang 4: Dokumen SK, SOP & Peraturan')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-folder2-open me-1"></i> Regulasi, SK & SOP
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Bank Dokumen Administrasi & SK BAZNAS</h3>
                    <p class="mb-0 text-white-50 small">Repositori Surat Keputusan (SK Pimpinan), Standar Operasional Prosedur (SOP), Peraturan, Perjanjian MoU, dan Berkas Resmi.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang4.dokumen.export-excel', ['tahun' => $tahun]) }}" class="btn btn-outline-light btn-sm shadow-sm">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                    </a>
                    <a href="{{ route('bidang4.dokumen.export-word', ['tahun' => $tahun]) }}" class="btn btn-outline-light btn-sm shadow-sm">
                        <i class="bi bi-file-earmark-word me-1"></i> Unduh Word
                    </a>
                    @if(Auth::user()->canEditBidang('4'))
                        <button type="button" class="btn btn-light btn-sm shadow-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalImportWordDokumen">
                            <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Word
                        </button>
                        <a href="{{ route('bidang4.dokumen.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Arsipkan Dokumen Baru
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
            <strong class="d-block mb-1 text-dark">Petunjuk Bank Dokumen Administrasi:</strong>
            <span>Halaman ini berfungsi sebagai bank berkas digital resmi BAZNAS Kota Gorontalo. Anda dapat mencari dan mengunduh berkas SK Pimpinan, SOP Tata Kelola, MoU/Kerjasama, maupun peraturan perundang-undangan zakat. Gunakan filter kategori dokumen atau kata kunci judul untuk mempermudah pencarian berkas.</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang4.dokumen.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Dokumen</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Judul, nomor dokumen, ringkasan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Kategori Dokumen</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori Dokumen</option>
                        @foreach($kategoriList as $kKey => $kVal)
                            <option value="{{ $kKey }}" {{ $kategori === $kKey ? 'selected' : '' }}>{{ $kVal }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @for($y = date('Y') + 1; $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-1 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'kategori', 'tahun']))
                        <a href="{{ route('bidang4.dokumen.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'dokumen',
        'label' => 'Dokumen Administrasi Umum',
        'filterTahun' => request('tahun')
    ])

    <!-- Table Dokumen -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-files text-success me-2"></i>Daftar Berkas Dokumen Terarsip ({{ $dokumenList->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Semua Berkas</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="dokumen">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white">Kategori & Judul Dokumen</th>
                            <th class="py-3 text-white">No. Dokumen</th>
                            <th class="py-3 text-white">Tanggal & Tahun</th>
                            <th class="py-3 text-white">Deskripsi Ringkas</th>
                            <th class="text-center py-3 text-white">Berkas &amp; Drive</th>
                            <th class="text-center pe-4 py-3 text-white" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumenList as $dok)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $dok->id }}">
                                </td>
                                <td class="ps-2 py-3">
                                    @php
                                        $badgeClass = match($dok->kategori_dokumen) {
                                            'sk' => 'bg-danger-subtle text-danger border-danger-subtle',
                                            'sop' => 'bg-success-subtle text-success border-success-subtle',
                                            'peraturan' => 'bg-primary-subtle text-primary border-primary-subtle',
                                            'template_surat' => 'bg-warning-subtle text-dark border-warning-subtle',
                                            'proposal_selesai' => 'bg-info-subtle text-info border-info-subtle',
                                            default => 'bg-secondary-subtle text-secondary border-secondary-subtle',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} border mb-1 text-uppercase fw-semibold" style="font-size: 0.72rem;">
                                        {{ $kategoriList[$dok->kategori_dokumen] ?? $dok->kategori_dokumen }}
                                    </span>
                                    <div class="fw-bold text-dark fs-6">{{ $dok->judul_dokumen }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="font-monospace fw-bold text-dark">{{ $dok->nomor_dokumen ?? '-' }}</span>
                                </td>
                                <td class="py-3 text-nowrap">
                                    <div><i class="bi bi-calendar3 me-1 text-muted"></i>{{ \Carbon\Carbon::parse($dok->tanggal_dokumen)->isoFormat('D MMM Y') }}</div>
                                    <small class="text-muted">Tahun {{ $dok->tahun }}</small>
                                </td>
                                <td class="py-3">
                                    <div class="text-dark small" style="max-width: 280px; line-height: 1.4;">{{ $dok->deskripsi ?? '-' }}</div>
                                </td>
                                <td class="text-center py-3 text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        @if($dok->file_dokumen)
                                            @php
                                                $ext = strtolower(pathinfo($dok->file_dokumen, PATHINFO_EXTENSION));
                                                $icon = match($ext) {
                                                    'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                                                    'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                                                    'xls', 'xlsx' => 'bi-file-earmark-excel-fill text-success',
                                                    default => 'bi-file-earmark-fill text-muted',
                                                };
                                            @endphp
                                            <a href="{{ route('arsip.file', ['path' => $dok->file_dokumen]) }}" target="_blank" class="btn btn-sm btn-outline-dark px-2 py-0 shadow-sm fw-semibold" title="Unduh Berkas (.{{ $ext }})">
                                                <i class="bi {{ $icon }} me-1"></i> {{ strtoupper($ext) }}
                                            </a>
                                        @endif
                                        @if($dok->link_google_drive)
                                            <a href="{{ $dok->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary px-2 py-0 shadow-sm fw-semibold" title="Buka Google Drive">
                                                <i class="bi bi-google me-1"></i> Drive
                                            </a>
                                        @endif
                                        @if(!$dok->file_dokumen && !$dok->link_google_drive)
                                            <span class="badge bg-secondary-subtle text-secondary">Tidak ada</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center pe-4 py-3 text-nowrap">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bidang4.dokumen.show', $dok->id) }}" class="btn btn-light border text-info" title="Buka Rincian Dokumen">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('bidang4.dokumen.item-word', $dok->id) }}" class="btn btn-light border text-primary" title="Unduh Format Word (.docx)">
                                            <i class="bi bi-file-earmark-word"></i>
                                        </a>
                                        @if(Auth::user()->canEditBidang('4'))
                                            <a href="{{ route('bidang4.dokumen.edit', $dok->id) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang4.dokumen.destroy', $dok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas dokumen ini?')" class="d-inline">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada berkas dokumen yang sesuai dengan kriteria filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($dokumenList->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $dokumenList->links() }}
            </div>
        @endif
    </div>

    <!-- Tabel Fleksibel Format Excel & Word -->
    @include('shared.flexi-tables-section', [
        'flexiTables' => $flexiTables ?? collect(),
        'flexiScope'  => 'bidang4_dokumen',
        'flexiBidang' => '4',
        'flexiTitle'  => 'Tabel Fleksibel Dokumen Administrasi (Excel & Word)',
    ])
</div>

@if(Auth::user()->canEditBidang('4'))
<div class="modal fade" id="modalImportWordDokumen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #164D3A;">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-word me-2"></i>Import Dokumen Administrasi dari Word (.docx)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang4.dokumen.import-word') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <label class="form-label fw-semibold">Pilih Berkas Word (.docx) <span class="text-danger">*</span></label>
                    <input type="file" name="file_word" class="form-control" accept=".docx" required>
                    <div class="form-text small">Data tabel di dalam file Word akan otomatis dibaca dan dimasukkan ke daftar Dokumen Administrasi.</div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Impor Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
