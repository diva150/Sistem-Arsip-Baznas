@extends('layouts.app')

@section('title', 'Arsip Lembar Disposisi Fisik - SIAPZ')
@section('page_title', 'Bidang 4: Arsip Lembar Disposisi')

@section('content')
@php $disposisiRoute = Auth::user()->hasRole('waka_2') ? 'waka2.disposisi' : 'bidang4.disposisi'; @endphp
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-check-fill me-1"></i> Digitalisasi Lembar Disposisi
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Lembar Disposisi Pimpinan Selesai</h3>
                    <p class="mb-0 text-white-50 small">Digitalisasi lembar disposisi fisik bertanda tangan pimpinan (Ketua / Wakil Ketua) untuk audit trail.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-warning btn-sm shadow-sm text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalImportWordDisposisi">
                        <i class="bi bi-file-earmark-word-fill me-1"></i> Impor Word (.docx)
                    </button>
                    <a href="{{ route($disposisiRoute . '.export-excel', request()->all()) }}" class="btn btn-outline-light btn-sm shadow-sm fw-semibold">
                        <i class="bi bi-file-earmark-excel-fill me-1 text-success bg-white rounded p-0 px-1"></i> Ekspor Excel
                    </a>
                    @if(!Auth::user()->hasRole('waka_2'))
                        <a href="{{ route('bidang4.disposisi.export-word', request()->all()) }}" class="btn btn-outline-light btn-sm shadow-sm fw-semibold">
                            <i class="bi bi-file-earmark-word-fill me-1"></i> Unduh Word
                        </a>
                    @endif
                    @if(Auth::user()->canEditBidang('4') || Auth::user()->hasRole('waka_2'))
                        <a href="{{ route('bidang4.disposisi.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Arsipkan Lembar Disposisi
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
            <strong class="d-block mb-1 text-dark">Petunjuk Modul Lembar Disposisi:</strong>
            <span>Modul ini khusus mendokumentasikan lembar disposisi fisik pimpinan (Ketua / Wakil Ketua) yang telah selesai ditindaklanjuti. Sistem ini murni arsip dokumentasi, bukan sistem persuratan berjenjang dinamis. Unggah pindaian (scan) lembar disposisi asli yang memuat tanda tangan atau paraf pimpinan beserta catatan instruksinya.</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route($disposisiRoute . '.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Disposisi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nomor rujukan, tujuan, instruksi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Pemberi Disposisi</label>
                    <select name="pemberi_disposisi" class="form-select">
                        <option value="">Semua Pemberi Disposisi</option>
                        <option value="Ketua BAZNAS" {{ $pemberi === 'Ketua BAZNAS' ? 'selected' : '' }}>Ketua BAZNAS</option>
                        <option value="Wakil Ketua I" {{ $pemberi === 'Wakil Ketua I' ? 'selected' : '' }}>Wakil Ketua I (Pengumpulan)</option>
                        <option value="Wakil Ketua II" {{ $pemberi === 'Wakil Ketua II' ? 'selected' : '' }}>Wakil Ketua II (Pendistribusian)</option>
                        <option value="Wakil Ketua III" {{ $pemberi === 'Wakil Ketua III' ? 'selected' : '' }}>Wakil Ketua III (Keuangan)</option>
                        <option value="Wakil Ketua IV" {{ $pemberi === 'Wakil Ketua IV' ? 'selected' : '' }}>Wakil Ketua IV (Administrasi)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <select name="tahun" class="form-select">
                        @for($y = date('Y') + 1; $y >= 2022; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'pemberi_disposisi']))
                        <a href="{{ route($disposisiRoute . '.index', ['tahun' => $tahun]) }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table Lembar Disposisi -->
    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'disposisi',
        'label' => 'Arsip Lembar Disposisi',
        'filterTahun' => $tahun
    ])

    <!-- Table Disposisi -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-journal-check text-success me-2"></i>Daftar Arsip Lembar Disposisi Selesai ({{ $disposisiList->total() }})
                </h5>
                <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-warning btn-sm text-dark fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportWordDisposisi">
                    <i class="bi bi-file-earmark-word-fill me-1"></i> Impor Word
                </button>
                <a href="{{ route($disposisiRoute . '.export-excel', request()->all()) }}" class="btn btn-outline-success btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="disposisi">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white">No. Surat Rujukan</th>
                            <th class="py-3 text-white">Tanggal Disposisi</th>
                            <th class="py-3 text-white">Pemberi Disposisi</th>
                            <th class="py-3 text-white">Diteruskan Kepada</th>
                            <th class="py-3 text-white">Perihal & Catatan Instruksi</th>
                            <th class="text-center py-3 text-white">Scan Berkas</th>
                            <th class="text-center pe-4 py-3 text-white" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($disposisiList as $d)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $d->id }}">
                                </td>
                                <td class="ps-2 py-3">
                                    <div class="fw-bold font-monospace text-dark">{{ $d->nomor_surat_rujukan }}</div>
                                    @if($d->suratMasuk && Auth::user()->canAccessBidang('4'))
                                        <a href="{{ route('bidang4.surat-masuk.show', $d->suratMasuk->id) }}" class="small text-decoration-none fw-semibold" style="color: var(--baznas-dark-green);">
                                            <i class="bi bi-link-45deg"></i> Lihat Surat Masuk
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3 text-nowrap">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>{{ \Carbon\Carbon::parse($d->tanggal_disposisi)->isoFormat('D MMM Y') }}
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                                        <i class="bi bi-person-fill me-1"></i>{{ $d->pemberi_disposisi }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark small">{{ $d->tujuan_disposisi }}</div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark small mb-1">{{ $d->perihal }}</div>
                                    <div class="text-muted small fst-italic" style="max-width: 280px; line-height: 1.4;">"{{ Str::limit($d->catatan_instruksi, 65) }}"</div>
                                </td>
                                <td class="text-center py-3 text-nowrap">
                                    <div class="d-flex flex-column align-items-center gap-1">
                                        @if($d->file_lembar_disposisi)
                                            @php
                                                $ext = strtolower(pathinfo($d->file_lembar_disposisi, PATHINFO_EXTENSION));
                                                $isDocx = in_array($ext, ['doc', 'docx']);
                                                $isPdf = $ext === 'pdf';
                                            @endphp
                                            <a href="{{ route('arsip.file', ['path' => $d->file_lembar_disposisi]) }}" target="_blank" class="btn btn-sm {{ $isDocx ? 'btn-outline-primary' : ($isPdf ? 'btn-outline-danger' : 'btn-outline-success') }} px-2 py-0 shadow-sm fw-semibold text-dark" title="Unduh / Buka Berkas Disposisi">
                                                @if($isDocx)
                                                    <i class="bi bi-file-earmark-word-fill me-1 text-primary"></i> Word
                                                @elseif($isPdf)
                                                    <i class="bi bi-file-earmark-pdf-fill me-1 text-danger"></i> PDF
                                                @else
                                                    <i class="bi bi-file-earmark-image-fill me-1 text-success"></i> Berkas
                                                @endif
                                            </a>
                                        @endif
                                        @if($d->link_google_drive)
                                            <a href="{{ $d->link_google_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary px-2 py-0 shadow-sm fw-semibold" title="Buka Google Drive">
                                                <i class="bi bi-google me-1"></i> Drive
                                            </a>
                                        @endif
                                        @if(!$d->file_lembar_disposisi && !$d->link_google_drive)
                                            <span class="badge bg-secondary-subtle text-secondary">Tidak ada</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center pe-4 py-3 text-nowrap">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route($disposisiRoute . '.show', $d->id) }}" class="btn btn-light border text-info" title="Buka Rincian Disposisi">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!Auth::user()->hasRole('waka_2'))
                                            <a href="{{ route('bidang4.disposisi.item-word', $d->id) }}" class="btn btn-light border text-primary" title="Unduh Format Word (.docx)">
                                                <i class="bi bi-file-earmark-word"></i>
                                            </a>
                                        @endif
                                        @if(Auth::user()->canEditBidang('4'))
                                            <a href="{{ route('bidang4.disposisi.edit', $d->id) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endif
                                        @if(Auth::user()->canEditBidang('4') || Auth::user()->hasRole('waka_2'))
                                            <form action="{{ route($disposisiRoute . '.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip lembar disposisi ini?')" class="d-inline">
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
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada arsip lembar disposisi fisik yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($disposisiList->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $disposisiList->links() }}
            </div>
        @endif
    </div>

    <!-- Tabel Fleksibel Format Excel & Word -->
    @include('shared.flexi-tables-section', [
        'flexiTables' => $flexiTables ?? collect(),
        'flexiScope'  => 'bidang4_disposisi',
        'flexiBidang' => '4',
        'flexiTitle'  => 'Tabel Fleksibel Arsip Disposisi (Excel & Word)',
    ])
</div>

<!-- Modal Impor Dokumen Word Disposisi -->
<div class="modal fade" id="modalImportWordDisposisi" tabindex="-1" aria-labelledby="modalImportWordDisposisiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color: #164D3A;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-word-fill fs-4 text-warning"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="modalImportWordDisposisiLabel">Impor Lembar Disposisi dari Dokumen Word (.docx)</h5>
                        <small class="text-white-50">Ekstrak otomatis nomor surat, tanggal, tujuan, perihal & catatan disposisi langsung ke tabel</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route($disposisiRoute . '.import-word') }}" method="POST" enctype="multipart/form-data" id="formImportWordDisposisi">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-success d-flex align-items-start gap-2 py-2 px-3 mb-3 border-0" style="background-color: #E8F5E9; color: #1B5E20; font-size: 0.88rem;">
                        <i class="bi bi-info-circle-fill fs-5 mt-0"></i>
                        <div>
                            <strong>Otomatis Masuk ke Tabel Arsip:</strong>
                            <div class="text-muted" style="color: #2E7D32 !important;">Unggah berkas Microsoft Word (<code>.docx</code> atau <code>.doc</code>). Sistem akan membaca isi lembar disposisi, mengekstrak rincian secara otomatis, menyimpannya ke arsip data, dan langsung menampilkannya di tabel disposisi.</div>
                        </div>
                    </div>

                    <!-- Input Berkas Word -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small">Pilih Berkas Dokumen Word (.docx / .doc) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-primary"><i class="bi bi-file-earmark-word-fill"></i></span>
                            <input type="file" name="word_file" id="word_file" class="form-control" accept=".docx,.doc" required>
                        </div>
                        <div class="form-text small text-muted">Format yang didukung: <code>.docx</code> (disarankan) atau <code>.doc</code>. Ukuran maksimum: 20 MB.</div>
                    </div>

                    <!-- Parameter Cadangan / Default jika dokumen tidak memiliki metadata lengkap -->
                    <div class="card bg-light border-0 rounded-3 mb-2">
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark small mb-2 d-flex align-items-center">
                                <i class="bi bi-sliders me-2 text-success"></i>Opsi Nilai Default (Digunakan jika dokumen Word tidak memuat atribut tertentu)
                            </h6>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Pemberi Disposisi Default</label>
                                    <select name="default_pemberi" class="form-select form-select-sm">
                                        <option value="Wakil Ketua II" {{ Auth::user()->hasRole('waka_2') ? 'selected' : '' }}>Wakil Ketua II (Pendistribusian & Pendayagunaan)</option>
                                        <option value="Ketua BAZNAS">Ketua BAZNAS</option>
                                        <option value="Wakil Ketua I">Wakil Ketua I (Pengumpulan)</option>
                                        <option value="Wakil Ketua III">Wakil Ketua III (Keuangan)</option>
                                        <option value="Wakil Ketua IV">Wakil Ketua IV (Administrasi)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Tanggal Disposisi Default</label>
                                    <input type="date" name="default_tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-12 mt-2">
                                    <label class="form-label small text-muted mb-1">Diteruskan Kepada (Tujuan) Default</label>
                                    <input type="text" name="default_tujuan" class="form-control form-control-sm" value="Pelaksana Pendistribusian & Pendayagunaan" placeholder="Contoh: Pelaksana Pendistribusian & Pendayagunaan">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-light border px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 fw-semibold" id="btnSubmitImportWord" style="background-color: #164D3A; border-color: #164D3A;">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Impor & Simpan ke Tabel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
