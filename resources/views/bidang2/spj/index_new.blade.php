@extends('layouts.app')

@section('title', 'Arsip Surat Pertanggungjawaban (SPJ) - SIMBAZ')
@section('page_title', 'Bidang 2: Arsip Surat Pertanggungjawaban (SPJ)')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-check-fill me-1"></i> Pertanggungjawaban Kegiatan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Arsip Surat Pertanggungjawaban (SPJ / LPJ)</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi berkas SPJ, kuitansi riil, daftar tanda tangan penerima, dan BAST kegiatan penyaluran selesai.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Dokumen SPJ:</strong>
            <span>Halaman ini merekap seluruh berkas Laporan Pertanggungjawaban (LPJ/SPJ) yang dihimpun dari arsip pendistribusian dan pendayagunaan yang telah tuntas. Anda dapat membuka langsung berkas pindaian (PDF/gambar) untuk memeriksa kelengkapan bukti serah terima dan kuitansi pertanggungjawaban amil.</span>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form class="row g-2 align-items-center" method="GET">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Kegiatan / Penerima</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari nama kegiatan atau penerima...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan Kegiatan</label>
                    <select class="form-select" name="bulan">
                        <option value="">Semua Bulan</option>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" @selected(request('bulan')==$m)>{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <input class="form-control" name="tahun" type="number" value="{{ request('tahun', date('Y')) }}">
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'bulan']))
                        <a href="{{ route('bidang2.spj.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-file-earmark-check text-success me-2"></i>Daftar Berkas SPJ Terarsip
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ request('tahun', date('Y')) }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-3 py-3 text-white">Bidang Program</th>
                            <th class="py-3 text-white">No. Registrasi Arsip</th>
                            <th class="py-3 text-white">Nama Kegiatan Penyaluran</th>
                            <th class="py-3 text-white">Penerima Manfaat</th>
                            <th class="py-3 text-white">Tanggal Kegiatan</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 320px;">Aksi Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td class="ps-3 py-3">
                                    <span class="badge {{ strtolower($r['module']) === 'pendayagunaan' ? 'bg-success-subtle text-success border-success-subtle' : 'bg-primary-subtle text-primary border-primary-subtle' }} border px-2 py-1 fw-bold">
                                        {{ ucfirst($r['module']) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <code class="text-dark font-monospace fw-bold">{{ $r['number'] }}</code>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark fs-6">{{ $r['name'] }}</div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $r['recipient'] }}</div>
                                </td>
                                <td class="py-3 text-nowrap">
                                    <i class="bi bi-calendar3 me-1 text-muted"></i>{{ \Carbon\Carbon::parse($r['date'])->format('d/m/Y') }}
                                </td>
                                <td class="text-center pe-3 py-3">
                                    <div class="d-flex flex-wrap gap-1 justify-content-center" style="min-width: 300px;">
                                        <!-- Buka SPJ (PDF/Gambar) -->
                                        <a class="btn btn-sm btn-outline-success px-3 py-1 shadow-sm fw-semibold" href="{{ asset('storage/'.$r['path']) }}" target="_blank" title="Buka berkas SPJ asli (PDF/Gambar)">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> Buka SPJ
                                        </a>

                                        <!-- Export Word -->
                                        <a class="btn btn-sm btn-outline-primary px-3 py-1 shadow-sm fw-semibold" href="{{ route('bidang2.spj.export-word', [$r['module'], $r['id']]) }}" title="Ekspor data SPJ ke format Word (.docx)">
                                            <i class="bi bi-file-earmark-word me-1"></i> Export Word
                                        </a>

                                        <!-- Import/Upload Word -->
                                        @if(auth()->user()->canEditBidang('2'))
                                            <button type="button" class="btn btn-sm btn-outline-info px-3 py-1 shadow-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#uploadWordModal{{ $r['module'] }}{{ $r['id'] }}" title="Unggah dokumen Word (.doc/.docx) untuk SPJ ini">
                                                <i class="bi bi-cloud-arrow-up me-1"></i> Import Word
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada berkas dokumen SPJ yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
</div>

<!-- Bulk Excel Import/Export (di luar tabel) -->
<div class="row mb-4">
    <div class="col-md-6">
        @include('shared.excel-tools', ['resource' => 'pendistribusian', 'bidang' => '2'])
    </div>
    <div class="col-md-6">
        @include('shared.excel-tools', ['resource' => 'pendayagunaan', 'bidang' => '2'])
    </div>
</div>

<!-- Modals Upload Word (di luar tabel, ID unik: module + id) -->
    @foreach($rows as $r)
        @if(auth()->user()->canEditBidang('2'))
        <div class="modal fade" id="uploadWordModal{{ $r['module'] }}{{ $r['id'] }}" tabindex="-1" aria-labelledby="uploadWordModalLabel{{ $r['module'] }}{{ $r['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('bidang2.spj.import-word', [$r['module'], $r['id']]) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="uploadWordModalLabel{{ $r['module'] }}{{ $r['id'] }}">
                                <i class="bi bi-file-earmark-word-fill me-2"></i>Import Dokumen Word SPJ
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">No. Arsip: <code class="text-dark">{{ $r['number'] }}</code></label>
                                <label class="form-label small fw-bold text-muted d-block mt-1">Kegiatan: {{ $r['name'] }}</label>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted" for="word_file{{ $r['module'] }}{{ $r['id'] }}">Pilih File Word (.doc / .docx)</label>
                                <input type="file" class="form-control" id="word_file{{ $r['module'] }}{{ $r['id'] }}" name="word_file" accept=".doc,.docx" required>
                                <div class="form-text">Maksimal 15MB. Format: .doc atau .docx</div>
                            </div>
                            @error('word_file')
                                <div class="alert alert-danger py-2 small mb-0">
                                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-baznas btn-sm">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Dokumen Word
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach
</div>
@endsection


