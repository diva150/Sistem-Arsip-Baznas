@extends('layouts.app')

@section('title', 'Realisasi 5 Program BAZNAS - SIMBAZ')
@section('page_title', 'Bidang 3: Rekapitulasi Realisasi 5 Program')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Filter (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Program Tematik BAZNAS
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Realisasi 5 Program BAZNAS Kota Gorontalo</h3>
                    <p class="mb-0 text-white-50 small">Data realisasi diintegrasikan langsung dari catatan arsip kegiatan selesai Bidang 2.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2 align-items-center">
                    <form method="GET" action="{{ route('bidang3.program.index') }}" class="d-flex align-items-center gap-2">
                        <select name="bulan" class="form-select form-select-sm shadow-sm" style="min-height: 38px;" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-select form-select-sm shadow-sm" style="min-height: 38px;" onchange="this.form.submit()">
                            @for($y = date('Y') + 1; $y >= 2022; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                    <a href="{{ route('excel.report', ['report' => 'program'] + request()->query()) }}" class="btn btn-gold btn-sm shadow-sm" style="min-height: 38px; display: inline-flex; align-items: center;">
                        <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk 5 Program BAZNAS:</strong>
            <span>Setiap penyaluran zakat dikelompokkan ke dalam 5 pilar program utama: Gorontalo Peduli (Kemanusiaan), Gorontalo Sehat (Kesehatan), Gorontalo Cerdas (Pendidikan), Gorontalo Makmur (Ekonomi Produktif), dan Gorontalo Taqwa (Dakwah). Klik tombol <strong>Detail</strong> pada kartu program untuk melihat daftar kegiatannya.</span>
        </div>
    </div>

    <!-- 5 Program Cards Row -->
    <div class="row g-3 mb-4">
        @foreach($rekapProgram as $key => $p)
            <div class="col-md-6 col-lg" style="min-width: 210px;">
                <div class="card card-custom border-0 shadow-sm h-100 p-3 {{ $selectedProg === $key ? 'border-2 border-warning' : '' }}" 
                     style="border-top: 4px solid {{ $p['color'] }} !important;">
                    <div class="d-flex flex-column justify-content-between h-100">
                        <div>
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge text-white" style="background-color: {{ $p['color'] }}; font-size: 0.76rem;">
                                    <i class="bi {{ $p['icon'] }} me-1"></i> {{ $p['nama'] }}
                                </span>
                                <span class="badge bg-light text-dark fw-bold border">{{ $p['persentase'] }}%</span>
                            </div>
                            <div class="text-muted mb-1" style="font-size: 0.8rem;">{{ $p['bidang_utama'] }}</div>
                            <h5 class="fw-bold text-dark mb-0">Rp {{ number_format($p['realisasi'], 0, ',', '.') }}</h5>
                            <div class="text-muted mt-1 small">
                                Target: Rp {{ number_format($p['target'], 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-top">
                            <div class="progress mb-2" style="height: 6px;">
                                <div class="progress-bar" style="background-color: {{ $p['color'] }}; width: {{ min(100, $p['persentase']) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small">
                                <span class="text-muted fw-semibold">{{ $p['penerima'] }} Penerima</span>
                                <a href="{{ route('bidang3.program.index', array_merge(request()->query(), ['program' => $key])) }}" 
                                   class="text-decoration-none fw-bold" style="color: {{ $p['color'] }};">
                                    Detail &raquo;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tabel Rekapitulasi 5 Program -->
    <div class="card card-custom border-0 shadow-sm mb-4 prog-table-card">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-table text-success me-2"></i>Tabel Capaian Target RKAT per Program
            </h5>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('excel.report', ['report' => 'program'] + request()->query()) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-download me-1"></i> Ekspor Excel
                </a>
                <span class="badge bg-light text-muted border">Tahun {{ $tahun }}</span>
            </div>
        </div>
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control prog-search-input" placeholder="Cari program BAZNAS atau fokus penyaluran...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm prog-status-filter">
                        <option value="">Semua Status Capaian</option>
                        <option value="tercapai">Tercapai (&ge; 100%)</option>
                        <option value="belum">Belum Tercapai (&lt; 100%)</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary prog-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Program BAZNAS</th>
                            <th>Fokus Penyaluran</th>
                            <th class="text-end">Target RKAT (Rp)</th>
                            <th class="text-end">Realisasi (Rp)</th>
                            <th class="text-center" style="width: 170px;">Capaian (%)</th>
                            <th class="text-center">Total Penerima</th>
                            <th class="text-end">Sisa Pagu (Rp)</th>
                            <th class="text-center pe-4" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekapProgram as $key => $p)
                            @php
                                $sisa = $p['target'] - $p['realisasi'];
                                $statusKey = $p['persentase'] >= 100 ? 'tercapai' : 'belum';
                            @endphp
                            <tr class="prog-filter-row {{ $selectedProg === $key ? 'table-warning' : '' }}" data-status="{{ $statusKey }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark fs-6">{{ $p['nama'] }}</div>
                                    <small class="text-muted">{{ $p['kegiatan_count'] }} arsip kegiatan</small>
                                </td>
                                <td class="small text-muted">{{ $p['bidang_utama'] }}</td>
                                <td class="text-end">Rp {{ number_format($p['target'], 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success fs-6">Rp {{ number_format($p['realisasi'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <div class="progress flex-grow-1" style="height: 6px; max-width: 90px;">
                                            <div class="progress-bar" style="background-color: {{ $p['color'] }}; width: {{ min(100, $p['persentase']) }}%"></div>
                                        </div>
                                        <span class="small fw-bold" style="width: 45px;">{{ $p['persentase'] }}%</span>
                                    </div>
                                </td>
                                <td class="text-center fw-semibold">{{ number_format($p['penerima'], 0, ',', '.') }} Jiwa</td>
                                <td class="text-end {{ $sisa >= 0 ? 'text-muted' : 'text-danger fw-bold' }}">
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-4 text-nowrap">
                                    <a href="{{ route('bidang3.program.index', array_merge(request()->query(), ['program' => $key])) }}"
                                       class="btn btn-sm btn-outline-info py-0 px-2" title="Lihat Rincian">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(Auth::user()->canEditBidang('3'))
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning py-0 px-2 btn-edit-prog-target"
                                                title="Edit Target RKAT"
                                                data-field="{{ $p['rkat_field'] }}"
                                                data-label="{{ $p['nama'] }}"
                                                data-nilai="{{ (float) $p['target'] }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('bidang3.rkat.update-item', $tahun) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset target RKAT {{ $p['nama'] }} menjadi Rp 0?')">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="field" value="{{ $p['rkat_field'] }}">
                                            <input type="hidden" name="nilai" value="0">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Reset Target ke 0">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-green-light);">
                        <tr>
                            <td class="ps-4 text-dark" colspan="2">TOTAL KESELURUHAN 5 PROGRAM</td>
                            <td class="text-end">Rp {{ number_format($grandTotalTarget, 0, ',', '.') }}</td>
                            <td class="text-end text-success fs-6">Rp {{ number_format($grandTotalRealisasi, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge bg-success fs-6">{{ $grandPersen }}%</span>
                            </td>
                            <td class="text-center">{{ number_format($grandTotalPenerima, 0, ',', '.') }} Jiwa</td>
                            <td class="text-end">
                                Rp {{ number_format($grandTotalTarget - $grandTotalRealisasi, 0, ',', '.') }}
                            </td>
                            <td class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Rekapitulasi Khusus Data RLHB (Rumah Layak Huni BAZNAS) -->
    <div class="card card-custom border-0 shadow-sm mb-4" style="border-top: 4px solid #0D6EFD !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-house-heart-fill text-primary me-2"></i>Data Penyaluran RLHB (Rumah Layak Huni BAZNAS) — Tahun {{ $tahun }}
                </h5>
                <small class="text-muted">Seluruh data RLHB dari Bidang 2 Pendistribusian otomatis terhimpun di Bidang 3 (termasuk dalam realisasi Gorontalo Peduli / Kemanusiaan).</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5">{{ $rlhbItems->count() }} Data RLHB</span>
                <span class="badge bg-success px-3 py-1.5">Total: Rp {{ number_format($rlhbTotalAnggaran, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($rlhbItems->isEmpty())
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-house-heart fs-3 d-block mb-1 text-secondary opacity-50"></i>
                    Belum ada data RLHB pada periode {{ $tahun }}.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Arsip</th>
                                <th>Tanggal</th>
                                <th>Nama Kegiatan</th>
                                <th>Penerima / Mustahik</th>
                                <th>Asnaf</th>
                                <th>Lokasi</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Total Anggaran</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rlhbItems as $rlhb)
                                <tr>
                                    <td class="ps-4 font-monospace small fw-bold">{{ $rlhb->nomor_arsip }}</td>
                                    <td class="small text-muted text-nowrap">{{ ($rlhb->tanggal_penyaluran ?? $rlhb->tanggal_kegiatan)?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="fw-semibold text-dark">{{ $rlhb->nama_kegiatan }}</td>
                                    <td>{{ $rlhb->nama_penerima_kelompok }} <small class="text-muted">({{ $rlhb->jumlah_kk_jiwa }} KK)</small></td>
                                    <td><span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($rlhb->asnaf) }}</span></td>
                                    <td class="small text-muted">{{ $rlhb->lokasi_kegiatan ?: ($rlhb->alamat ?: '-') }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $rlhb->status_proposal === 'selesai' ? 'success' : 'warning text-dark' }}">{{ strtoupper($rlhb->status_proposal) }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-success text-nowrap">Rp {{ number_format($rlhb->total_anggaran, 0, ',', '.') }}</td>
                                    <td class="text-center pe-4 text-nowrap">
                                        <a href="{{ route('bidang2.pendistribusian.show', $rlhb) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Lihat Detail Arsip">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td class="ps-4" colspan="7">TOTAL RLHB ({{ $rlhbItems->count() }} Kegiatan &bull; {{ number_format($rlhbTotalPenerima, 0, ',', '.') }} KK/Jiwa)</td>
                                <td class="text-end text-success">Rp {{ number_format($rlhbTotalAnggaran, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Detail List Jika Program Tertentu Diklik -->
    @if($selectedProg)
    <div class="card card-custom border-0 shadow-sm mb-4 prog-table-card" style="border-top: 4px solid var(--baznas-gold) !important;">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-journal-bookmark-fill text-warning me-2"></i>Daftar Arsip Penyaluran: <span class="text-success">{{ $selectedProg }}</span>
            </h5>
            <a href="{{ route('bidang3.program.index', request()->except('program')) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Tutup Rincian
            </a>
        </div>
        @if($kegiatanList->isNotEmpty())
        <div class="card-body bg-light border-bottom py-2 px-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control prog-search-input" placeholder="Cari no. arsip, nama kegiatan, penerima...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm prog-status-filter">
                        <option value="">Semua Tipe Modul</option>
                        <option value="Pendistribusian">Pendistribusian</option>
                        <option value="Pendayagunaan">Pendayagunaan</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-outline-secondary prog-reset-btn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        @endif
        <div class="card-body p-0">
            @if($kegiatanList->isEmpty())
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                    Belum ada arsip kegiatan pada program {{ $selectedProg }} untuk periode ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tipe</th>
                                <th>No. Arsip</th>
                                <th>Tanggal</th>
                                <th>Nama Kegiatan</th>
                                <th>Asnaf</th>
                                <th class="text-center">Penerima</th>
                                <th class="text-end pe-4">Total Anggaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kegiatanList as $keg)
                                <tr class="prog-filter-row" data-status="{{ $keg->tipe }}">
                                    <td class="ps-4">
                                        <span class="badge {{ $keg->tipe === 'Pendistribusian' ? 'bg-primary-subtle text-primary border' : 'bg-success-subtle text-success border' }}">
                                            {{ $keg->tipe }}
                                        </span>
                                    </td>
                                    <td><span class="badge bg-light text-dark font-monospace border">{{ $keg->nomor_arsip }}</span></td>
                                    <td class="small">{{ \Carbon\Carbon::parse($keg->tanggal_penyaluran)->isoFormat('D MMM Y') }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $keg->nama_kegiatan }}</div>
                                        <small class="text-muted">{{ $keg->nama_penerima_kelompok ?? $keg->nama_mustahik_lembaga }} &bull; {{ $keg->lokasi_kegiatan ?? $keg->lokasi }}</small>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $keg->asnaf }}</span></td>
                                    <td class="text-center">{{ number_format($keg->penerima_count, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-bold text-success">
                                        Rp {{ number_format($keg->total_anggaran, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    @endif

    @include('shared.flexi-tables-section', [
        'flexiScope' => 'bidang3_program',
        'flexiBidang' => '3',
        'flexiTitle' => 'Tabel Fleksibel Tambahan Program BAZNAS',
        'flexiTables' => $flexiTables,
    ])
</div>

@if(Auth::user()->canEditBidang('3'))
<!-- Modal Edit Target RKAT Program -->
<div class="modal fade" id="modalEditProgTarget" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Target Program RKAT</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang3.rkat.update-item', $tahun) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="field" id="editProgField">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Program BAZNAS</label>
                        <input type="text" id="editProgLabel" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Target Anggaran Tahun {{ $tahun }} (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai" id="editProgNilai" class="form-control" min="0" step="1000" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.prog-table-card').forEach(card => {
        const searchInput = card.querySelector('.prog-search-input');
        const statusSel = card.querySelector('.prog-status-filter');
        const resetBtn = card.querySelector('.prog-reset-btn');
        const rows = card.querySelectorAll('.prog-filter-row');

        function applyFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const st = statusSel?.value || '';
            rows.forEach(r => {
                const textMatch = !q || r.textContent.toLowerCase().includes(q);
                const statusMatch = !st || r.dataset.status === st;
                r.style.display = (textMatch && statusMatch) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilter);
        statusSel?.addEventListener('change', applyFilter);
        resetBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (statusSel) statusSel.value = '';
            applyFilter();
        });
    });

    const editProgEl = document.getElementById('modalEditProgTarget');
    if (editProgEl) {
        const editProgModal = new bootstrap.Modal(editProgEl);
        document.querySelectorAll('.btn-edit-prog-target').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('editProgField').value = this.dataset.field;
                document.getElementById('editProgLabel').value = this.dataset.label;
                document.getElementById('editProgNilai').value = this.dataset.nilai;
                editProgModal.show();
            });
        });
    }
});
</script>
@endpush
@endsection
