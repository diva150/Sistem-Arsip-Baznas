@extends('layouts.app')

@section('title', 'Perencanaan & Laporan Pengumpulan - SIAPZ')
@section('page_title', 'Bidang 1: Perencanaan & Laporan Pengumpulan ZIS')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-ruled-fill me-1"></i> Rencana & Evaluasi
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Perencanaan & Laporan Pengumpulan</h3>
                    <p class="mb-0 text-white-50 small">Dokumen rencana target pengumpulan ZIS tahunan serta laporan evaluasi dan strategi Bidang 1.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.perencanaan.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-file-earmark-plus-fill me-1"></i> Arsipkan Dokumen Baru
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
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Perencanaan & Target Pengumpulan:</strong>
            <span>Modul ini menyimpan naskah rencana kerja, target penghimpunan ZIS tahunan Bidang 1, serta dokumen evaluasi capaian pengumpulan. Anda dapat mengunduh berkas SK atau lampiran perencanaan dalam format PDF atau Word kapan pun dibutuhkan.</span>
        </div>
    </div>

    @include('shared.excel-tools', ['resource' => 'perencanaan', 'bidang' => '1'])

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.perencanaan.index') }}" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Dokumen</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Judul dokumen, catatan, uraian target..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Dokumen</label>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Tahun Anggaran</option>
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'tahun']))
                        <a href="{{ route('bidang1.perencanaan.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'perencanaan',
        'label' => 'Rencana Strategis Pengumpulan',
        'filterTahun' => request('tahun')
    ])

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-journal-text text-success me-2"></i>Daftar Berkas Perencanaan & Evaluasi ({{ $perencanaans->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Semua Berkas</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="perencanaan">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">Tahun</th>
                            <th class="py-3 text-white">Judul Dokumen Perencanaan / Laporan</th>
                            <th class="text-end py-3 text-white">Target Pengumpulan</th>
                            <th class="py-3 text-white">Keterangan</th>
                            <th class="py-3 text-white">Diunggah Oleh</th>
                            <th class="text-center py-3 text-white">Berkas</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($perencanaans as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $perencanaans->firstItem() + $index }}</td>
                                <td class="py-3"><span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ $row->tahun }}</span></td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark fs-6">{{ $row->judul_dokumen }}</div>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $row->created_at->format('d/m/Y H:i') }} WITA</small>
                                </td>
                                <td class="text-end py-3 fw-bold text-success fs-6">
                                    {{ $row->target_pengumpulan > 0 ? 'Rp ' . number_format($row->target_pengumpulan, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 text-muted small" style="max-width: 250px;">{{ Str::limit($row->keterangan, 40) ?: '-' }}</td>
                                <td class="py-3 small fw-semibold text-dark">{{ $row->creator?->name ?? 'Amil' }}</td>
                                <td class="text-center py-3">
                                    @if($row->file_dokumen)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_dokumen]) }}" target="_blank" class="btn btn-sm btn-outline-success px-3 py-1 shadow-sm fw-semibold" title="Unduh Berkas">
                                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if(auth()->user()->canEditBidang('1'))
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang1.perencanaan.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.perencanaan.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip dokumen ini?');" class="d-inline">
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
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada arsip dokumen perencanaan pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($perencanaans->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $perencanaans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
