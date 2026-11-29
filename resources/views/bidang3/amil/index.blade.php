@extends('layouts.app')

@section('title', 'Buku Kas & Bank Amil - SIAPZ')
@section('page_title', 'Bidang 3: Buku Kas & Bank Amil')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-bank2 me-1"></i> Operasional & Hak Amil
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Buku Kas & Bank Amil BAZNAS Kota Gorontalo</h3>
                    <p class="mb-0 text-white-50 small">Pencatatan mutasi kas masuk (hak amil 1/8) dan kas keluar operasional pengelola zakat.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(Auth::user()->canEditBidang('3'))
                        <button type="button" class="btn btn-outline-light btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
                            <i class="bi bi-plus-circle me-1"></i> Rekening Baru
                        </button>
                        <a href="{{ route('bidang3.amil.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-pencil-plus me-1"></i> Catat Transaksi Amil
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
            <strong class="d-block mb-1 text-dark">Petunjuk Pengelolaan Kas Amil:</strong>
            <span>Buku kas ini mencatat saldo dan mutasi dana amil (maksimal 1/8 atau 12,5% dari perolehan zakat) yang digunakan untuk biaya operasional kantor, honor amil, dan sosialisasi. Transaksi <strong>Debit</strong> adalah penambahan kas amil, dan <strong>Kredit</strong> adalah pengeluaran operasional.</span>
        </div>
    </div>

    <!-- Saldo per Akun Rekening Row -->
    <div class="row g-3 mb-4">
        @foreach($akunBalances as $acc)
            <div class="col-md-4">
                <div class="card card-custom border-0 shadow-sm h-100 p-3" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="badge bg-light text-dark font-monospace border">{{ $acc->kode_akun }}</span>
                        <span class="badge bg-success-subtle text-success small">Aktif</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1 mt-1">{{ $acc->nama_akun }}</h6>
                    <div class="small text-muted mb-2">{{ $acc->nomor_rekening ?? 'Kas Tunai Kantor' }}</div>
                    <div class="d-flex justify-content-between align-items-baseline pt-2 border-top">
                        <span class="text-muted small">Saldo Tersedia:</span>
                        <h5 class="fw-bold text-success mb-0">Rp {{ number_format($acc->saldo_sekarang, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Integrasi Excel Transaksi Amil (Format Fleksibel) -->
    @include('shared.excel-tools', ['resource' => 'amil', 'bidang' => '3'])

    <!-- Filter Bar -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang3.amil.index') }}" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" style="min-height: 38px;" placeholder="Cari uraian atau kode RKAT..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="akun_id" class="form-select form-select-sm" style="min-height: 38px;">
                        <option value="">Semua Akun / Rekening</option>
                        @foreach($akuns as $a)
                            <option value="{{ $a->id }}" {{ $akunId == $a->id ? 'selected' : '' }}>{{ $a->nama_akun }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="bulan" class="form-select form-select-sm" style="min-height: 38px;">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="tahun" class="form-select form-select-sm" style="min-height: 38px;">
                        @for($y = date('Y') + 1; $y >= 2022; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-baznas w-100" style="min-height: 38px;">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'akun_id', 'bulan']))
                        <a href="{{ route('bidang3.amil.index', ['tahun' => $tahun]) }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center" style="min-height: 38px;" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'amil',
        'label' => 'Mutasi Transaksi Amil',
        'filterTahun' => $tahun
    ])

    <!-- Table Transaksi Amil -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-receipt text-success me-2"></i>Daftar Mutasi Transaksi Amil ({{ $transaksis->total() }})
            </h5>
            <div class="d-flex gap-3 text-end small fw-semibold">
                <div>Penerimaan (Debit): <span class="text-success fw-bold">Rp {{ number_format($totalDebit, 0, ',', '.') }}</span></div>
                <div>Pengeluaran (Kredit): <span class="text-danger fw-bold">Rp {{ number_format($totalKredit, 0, ',', '.') }}</span></div>
                <div>Net Kas: <span class="{{ $saldoPeriode >= 0 ? 'text-primary' : 'text-danger' }} fw-bold">Rp {{ number_format($saldoPeriode, 0, ',', '.') }}</span></div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="amil">
                    <thead>
                        <tr>
                            <th class="text-center py-3" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2">Tanggal</th>
                            <th>Akun Kas / Bank</th>
                            <th>Uraian / Deskripsi</th>
                            <th>Kode RKAT</th>
                            <th class="text-end">Penerimaan (Debit)</th>
                            <th class="text-end">Pengeluaran (Kredit)</th>
                            <th class="text-center">Bukti</th>
                            @if(Auth::user()->canEditBidang('3'))
                                <th class="text-center pe-4" style="width: 130px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $t)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $t->id }}">
                                </td>
                                <td class="ps-2 small">{{ $t->tanggal ? \Carbon\Carbon::parse($t->tanggal)->isoFormat('D MMM Y') : '-' }}</td>
                                <td>
                                    <div class="fw-semibold text-dark small">{{ $t->akunAmil?->nama_akun ?? '-' }}</div>
                                    <small class="text-muted font-monospace">{{ $t->akunAmil?->kode_akun ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="text-dark">{{ $t->deskripsi }}</div>
                                    <small class="text-muted">Dicatat oleh: {{ $t->creator?->name ?? 'Amil' }}</small>
                                </td>
                                <td>
                                    @if($t->kode_rkat)
                                        <span class="badge bg-light text-dark font-monospace border">{{ $t->kode_rkat }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $t->jenis_transaksi === 'debit' ? 'text-success' : 'text-muted' }}">
                                    {{ $t->jenis_transaksi === 'debit' ? 'Rp ' . number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end fw-bold {{ $t->jenis_transaksi === 'kredit' ? 'text-danger' : 'text-muted' }}">
                                    {{ $t->jenis_transaksi === 'kredit' ? 'Rp ' . number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-center">
                                    @if($t->file_bukti)
                                        <a href="{{ route('arsip.file', ['path' => $t->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" title="Lihat Bukti Kuitansi">
                                            <i class="bi bi-file-earmark-text"></i> Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                @if(Auth::user()->canEditBidang('3'))
                                    <td class="text-center pe-4">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang3.amil.edit', $t->id) }}" class="btn btn-outline-warning" title="Edit Transaksi">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('bidang3.amil.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi amil ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus Transaksi">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">
                                    Belum ada transaksi amil yang tercatat pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light fw-bold" style="background-color: var(--baznas-green-light);">
                        <tr>
                            <td colspan="4" class="ps-4 text-dark">TOTAL MUTASI PERIODE INI</td>
                            <td class="text-end text-success">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                            <td class="text-end text-danger">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                            <td colspan="2" class="pe-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if($transaksis->hasPages())
            <div class="card-footer bg-white py-2">
                {{ $transaksis->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Akun Amil -->
<div class="modal fade" id="modalTambahAkun" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--baznas-dark-green);">
                <h6 class="modal-title fw-bold"><i class="bi bi-bank2 me-2"></i>Tambah Rekening / Akun Kas Amil</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('bidang3.amil.store-akun') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Kode Akun <span class="text-danger">*</span></label>
                        <input type="text" name="kode_akun" class="form-control" placeholder="Misal: 1101-BSI-AMIL" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Rekening / Akun <span class="text-danger">*</span></label>
                        <input type="text" name="nama_akun" class="form-control" placeholder="Misal: BSI - Rekening Operasional Amil" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Rekening Bank</label>
                        <input type="text" name="nomor_rekening" class="form-control" placeholder="Misal: 7123456789">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Saldo Awal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="1000" name="saldo_awal" class="form-control" value="0" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm fw-bold">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
