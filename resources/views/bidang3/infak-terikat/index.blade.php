@extends('layouts.app')

@section('title', 'Buku Pembantu Infak Terikat - SIAPZ')
@section('page_title', 'Bidang 3: Buku Pembantu Infak & Infak Terikat')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Filter (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-safe2-fill me-1"></i> Dana Terikat (Restricted Funds)
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Buku Pembantu Infak Terikat</h3>
                    <p class="mb-0 text-white-50 small">Monitoring penerimaan dan penyaluran dana infak dengan amanah peruntukan khusus (bencana, Palestina, wakaf, dll).</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2 align-items-center">
                    <form method="GET" action="{{ route('bidang3.infak-terikat.index') }}" class="d-flex align-items-center gap-2">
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
                    <a href="{{ route('excel.report', ['report' => 'infak-terikat'] + request()->query()) }}" class="btn btn-gold btn-sm shadow-sm" style="min-height: 38px; display: inline-flex; align-items: center;">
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
            <strong class="d-block mb-1 text-dark">Petunjuk Buku Pembantu Infak Terikat:</strong>
            <span>Dana infak terikat adalah titipan muzaki yang memiliki amanah khusus (misalnya donasi kemanusiaan Palestina, bantuan banjir, atau wakaf). Dana ini dipantau secara ketat agar saldo yang tersisa wajib disalurkan tepat sasaran sesuai niat penghimpunan.</span>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold">Penerimaan Infak Terikat</span>
                        <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</h4>
                        <small class="text-muted">Total mutasi masuk terhimpun (B1)</small>
                    </div>
                    <div class="rounded-3 p-3 text-white" style="background-color: var(--baznas-dark-green);">
                        <i class="bi bi-box-arrow-in-down fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid var(--baznas-gold) !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold">Penyaluran Dana Terikat</span>
                        <h4 class="fw-bold text-warning mb-0 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</h4>
                        <small class="text-muted">Telah disalurkan sesuai amanah (B2)</small>
                    </div>
                    <div class="rounded-3 p-3 text-white" style="background-color: var(--baznas-gold);">
                        <i class="bi bi-box-arrow-up fs-4 text-dark"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom border-0 shadow-sm p-3 h-100" style="border-left: 4px solid #0D6EFD !important;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold">Sisa Saldo Terikat</span>
                        <h4 class="fw-bold text-primary mb-0 mt-1">Rp {{ number_format($saldoTerikat, 0, ',', '.') }}</h4>
                        <small class="text-muted">Wajib disalurkan untuk peruntukan sama</small>
                    </div>
                    <div class="rounded-3 p-3 text-white" style="background-color: #0D6EFD;">
                        <i class="bi bi-safe fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs Mutasi Masuk & Keluar -->
    <ul class="nav nav-pills mb-3" id="infakTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold text-dark border px-4 py-2 me-2" id="masuk-tab" data-bs-toggle="pill" data-bs-target="#masuk" type="button" role="tab" style="border-radius: 8px;">
                <i class="bi bi-arrow-down-circle-fill text-success me-2"></i>Mutasi Penerimaan Masuk ({{ $mutasiMasuk->total() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold text-dark border px-4 py-2" id="keluar-tab" data-bs-toggle="pill" data-bs-target="#keluar" type="button" role="tab" style="border-radius: 8px;">
                <i class="bi bi-arrow-up-circle-fill text-warning me-2"></i>Mutasi Penyaluran Selesai ({{ $mutasiKeluar->total() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="infakTabContent">
        <!-- Tab 1: Penerimaan Masuk -->
        <div class="tab-pane fade show active" id="masuk" role="tabpanel">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-journal-arrow-down text-success me-2"></i>Daftar Penerimaan Infak Terikat (Bidang 1)
                    </h6>
                    <span class="badge bg-success-subtle text-success border">Total Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                </div>
                <div class="card-body bg-light border-bottom py-2 px-3">
                    <form method="GET" action="{{ route('bidang3.infak-terikat.index') }}" class="row g-2 align-items-center">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Cari no. bukti atau keterangan..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="peruntukan" class="form-select form-select-sm">
                                <option value="">Semua Peruntukan Khusus</option>
                                @foreach($peruntukanOptions as $opt)
                                    <option value="{{ $opt }}" {{ request('peruntukan') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-auto d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-baznas">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('bidang3.infak-terikat.index', ['tahun' => $tahun, 'bulan' => $bulan]) }}" class="btn btn-sm btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">No. Bukti</th>
                                    <th>Tanggal</th>
                                    <th>Peruntukan Khusus</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Nominal (Rp)</th>
                                    <th class="text-center pe-4" style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mutasiMasuk as $m)
                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-dark">{{ $m->nomor_bukti }}</td>
                                        <td class="small">{{ \Carbon\Carbon::parse($m->tanggal_penerimaan)->isoFormat('D MMM Y') }}</td>
                                        <td>
                                            <span class="badge bg-warning text-dark fw-semibold">
                                                <i class="bi bi-tag-fill me-1"></i>{{ $m->keterangan ?: 'Infak Terikat Khusus' }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">{{ $m->keterangan ?? '-' }}</td>
                                        <td class="text-end fw-bold text-success fs-6">
                                            Rp {{ number_format($m->jumlah_infak_terikat, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center pe-4 text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-infak"
                                                    title="Detail Penerimaan"
                                                    data-judul="Detail Penerimaan Infak Terikat"
                                                    data-nomor="{{ $m->nomor_bukti }}"
                                                    data-tanggal="{{ \Carbon\Carbon::parse($m->tanggal_penerimaan)->isoFormat('D MMMM Y') }}"
                                                    data-kategori="{{ $m->keterangan ?: 'Infak Terikat Khusus' }}"
                                                    data-keterangan="{{ $m->keterangan ?? '-' }}"
                                                    data-nominal="Rp {{ number_format($m->jumlah_infak_terikat, 0, ',', '.') }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="{{ route('bidang1.penerimaan.index', ['search' => $m->nomor_bukti]) }}"
                                               class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Arsip di Bidang 1">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Belum ada arsip penerimaan infak terikat pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($mutasiMasuk->hasPages())
                    <div class="card-footer bg-white py-2">
                        {{ $mutasiMasuk->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Tab 2: Penyaluran Keluar -->
        <div class="tab-pane fade" id="keluar" role="tabpanel">
            <div class="card card-custom border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-journal-arrow-up text-warning me-2"></i>Daftar Penyaluran Amanah Dana Terikat (Bidang 2)
                    </h6>
                    <span class="badge bg-warning-subtle text-warning border">Total Penyaluran: Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                </div>
                <div class="card-body bg-light border-bottom py-2 px-3">
                    <form method="GET" action="{{ route('bidang3.infak-terikat.index') }}" class="row g-2 align-items-center">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search_keluar" class="form-control" placeholder="Cari no. arsip, nama kegiatan, penerima..." value="{{ request('search_keluar') }}">
                            </div>
                        </div>
                        <div class="col-auto d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-baznas">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('bidang3.infak-terikat.index', ['tahun' => $tahun, 'bulan' => $bulan]) }}" class="btn btn-sm btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">No. Arsip</th>
                                    <th>Tanggal Penyaluran</th>
                                    <th>Nama Kegiatan / Penyaluran</th>
                                    <th>Penerima Manfaat</th>
                                    <th class="text-end">Nominal (Rp)</th>
                                    <th class="text-center pe-4" style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mutasiKeluar as $k)
                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-dark">{{ $k->nomor_arsip }}</td>
                                        <td class="small">{{ \Carbon\Carbon::parse($k->tanggal_penyaluran)->isoFormat('D MMM Y') }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $k->nama_kegiatan }}</div>
                                            <small class="text-muted">{{ $k->lokasi_kegiatan }}</small>
                                        </td>
                                        <td class="small">{{ $k->nama_penerima_kelompok }} ({{ $k->jumlah_kk_jiwa }} Jiwa)</td>
                                        <td class="text-end fw-bold text-warning fs-6">
                                            Rp {{ number_format($k->total_anggaran, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center pe-4 text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-info py-0 px-2 btn-detail-infak"
                                                    title="Detail Penyaluran"
                                                    data-judul="Detail Penyaluran Dana Terikat"
                                                    data-nomor="{{ $k->nomor_arsip }}"
                                                    data-tanggal="{{ \Carbon\Carbon::parse($k->tanggal_penyaluran)->isoFormat('D MMMM Y') }}"
                                                    data-kategori="{{ $k->nama_kegiatan }}"
                                                    data-keterangan="{{ $k->nama_penerima_kelompok }} ({{ $k->jumlah_kk_jiwa }} Jiwa) - {{ $k->lokasi_kegiatan }}"
                                                    data-nominal="Rp {{ number_format($k->total_anggaran, 0, ',', '.') }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="{{ ($k->source ?? 'pendistribusian') === 'pendayagunaan' ? route('bidang2.pendayagunaan.show', $k->id) : route('bidang2.pendistribusian.show', $k->id) }}"
                                               class="btn btn-sm btn-outline-success py-0 px-2" title="Buka Arsip di Bidang 2">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Belum ada arsip penyaluran infak terikat pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($mutasiKeluar->hasPages())
                    <div class="card-footer bg-white py-2">
                        {{ $mutasiKeluar->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('shared.flexi-tables-section', [
        'flexiScope' => 'bidang3_infak_terikat',
        'flexiBidang' => '3',
        'flexiTitle' => 'Tabel Fleksibel Tambahan Infak Terikat',
        'flexiTables' => $flexiTables,
    ])
</div>

<!-- Modal Detail Mutasi Infak Terikat -->
<div class="modal fade" id="modalDetailInfakTerikat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="detailInfakJudul">Detail Mutasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-sm mb-0">
                    <tr><th class="bg-light w-35">Nomor</th><td id="detailInfakNomor" class="font-monospace fw-bold"></td></tr>
                    <tr><th class="bg-light">Tanggal</th><td id="detailInfakTanggal"></td></tr>
                    <tr><th class="bg-light">Peruntukan / Kegiatan</th><td id="detailInfakKategori"></td></tr>
                    <tr><th class="bg-light">Keterangan</th><td id="detailInfakKeterangan"></td></tr>
                    <tr><th class="bg-light">Nominal</th><td id="detailInfakNominal" class="fw-bold text-success"></td></tr>
                </table>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalEl = document.getElementById('modalDetailInfakTerikat');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        document.querySelectorAll('.btn-detail-infak').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('detailInfakJudul').textContent = this.dataset.judul;
                document.getElementById('detailInfakNomor').textContent = this.dataset.nomor;
                document.getElementById('detailInfakTanggal').textContent = this.dataset.tanggal;
                document.getElementById('detailInfakKategori').textContent = this.dataset.kategori;
                document.getElementById('detailInfakKeterangan').textContent = this.dataset.keterangan;
                document.getElementById('detailInfakNominal').textContent = this.dataset.nominal;
                modal.show();
            });
        });
    }

    @if(request()->filled('search_keluar') || request()->has('page_keluar'))
        const keluarTab = document.getElementById('keluar-tab');
        if (keluarTab) new bootstrap.Tab(keluarTab).show();
    @endif
});
</script>
@endpush
@endsection
