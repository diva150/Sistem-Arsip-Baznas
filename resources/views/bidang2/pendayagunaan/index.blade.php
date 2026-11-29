@extends('layouts.app')

@section('title', 'Arsip Pendayagunaan - SIAPZ')
@section('page_title', 'Bidang 2: Arsip Program Pendayagunaan')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-graph-up-arrow me-1"></i> Bantuan Produktif & Pemberdayaan
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Proposal dan Arsip Pendayagunaan</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi penyerahan bantuan modal usaha UMKM, ternak, beasiswa pendidikan, dan program kesehatan preventif.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('2'))
                        <a href="{{ route('bidang2.pendayagunaan.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Input Arsip Dayaguna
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
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Pendayagunaan:</strong>
            <span>Modul ini mendokumentasikan program bantuan produktif jangka panjang (seperti Z-Mart, Z-Chicken, bantuan alat bengkel/usaha, dan beasiswa). Data mencakup rincian penerima, nominal aset bantuan yang diserahkan, serta foto dokumentasi usaha fisik mustahik sebagai bahan monitoring keberlanjutan.</span>
        </div>
    </div>

    @include('shared.excel-tools', ['resource' => 'pendayagunaan', 'bidang' => '2'])

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang2.pendayagunaan.index') }}" class="row g-2 align-items-center">
                @include('bidang2.status-filter')
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Kegiatan / Mustahik</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nomor arsip, mustahik, program..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Sub-Kategori</label>
                    <select name="sub_kategori" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Sub-Kategori</option>
                        <option value="ekonomi" {{ $subKategori == 'ekonomi' ? 'selected' : '' }}>1. Program Ekonomi (Z-Mart/Z-Chicken/Ternak)</option>
                        <option value="kesehatan_preventif" {{ $subKategori == 'kesehatan_preventif' ? 'selected' : '' }}>2. Program Kesehatan (Stunting/Faskes)</option>
                        <option value="pendidikan" {{ $subKategori == 'pendidikan' ? 'selected' : '' }}>3. Program Pendidikan (Beasiswa/Sarana)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Golongan Asnaf</label>
                    <select name="asnaf" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Asnaf</option>
                        <option value="fakir" {{ $asnaf == 'fakir' ? 'selected' : '' }}>Fakir</option>
                        <option value="miskin" {{ $asnaf == 'miskin' ? 'selected' : '' }}>Miskin</option>
                        <option value="muallaf" {{ $asnaf == 'muallaf' ? 'selected' : '' }}>Muallaf</option>
                        <option value="fisabilillah" {{ $asnaf == 'fisabilillah' ? 'selected' : '' }}>Fisabilillah</option>
                        <option value="ibnu_sabil" {{ $asnaf == 'ibnu_sabil' ? 'selected' : '' }}>Ibnu Sabil</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Tahun Anggaran</label>
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted d-block fw-bold text-uppercase">Total Bantuan / Aset Diserahkan</small>
                        <h4 class="fw-bold mb-0 text-success mt-1" style="font-size: 1.45rem;">Rp {{ number_format($totalNominal, 0, ',', '.') }}</h4>
                    </div>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #EAF5F0; color: var(--baznas-dark-green); width: 44px; height: 44px;">
                        <i class="bi bi-graph-up-arrow fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #0D6EFD !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted d-block fw-bold text-uppercase">Total Mustahik Penerima Pemberdayaan</small>
                        <h4 class="fw-bold mb-0 text-primary mt-1" style="font-size: 1.45rem;">{{ number_format($totalMustahik, 0, ',', '.') }} Mustahik / Lembaga</h4>
                    </div>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #EBF3FE; color: #0D6EFD; width: 44px; height: 44px;">
                        <i class="bi bi-shop fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'pendayagunaan',
        'label' => 'Arsip Bantuan Pendayagunaan',
        'filterTahun' => $tahun
    ])

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-shop text-success me-2"></i>Daftar Arsip Bantuan Pendayagunaan ({{ $arsips->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="pendayagunaan">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">No. Arsip & Tanggal</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="py-3 text-white">Program & Kategori</th>
                            <th class="py-3 text-white">Nama Mustahik / Lembaga</th>
                            <th class="py-3 text-white">Bentuk Bantuan</th>
                            <th class="py-3 text-white">Asnaf</th>
                            <th class="text-end py-3 text-white">Nominal (Rp)</th>
                            <th class="text-center py-3 text-white">Mustahik</th>
                            <th class="text-center py-3 text-white">Foto Usaha</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($arsips as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $arsips->firstItem() + $index }}</td>
                                <td class="py-3 text-nowrap">
                                    <div class="fw-bold text-dark">{{ $row->tanggal_kegiatan->format('d/m/Y') }}</div>
                                    <small class="text-muted font-monospace"><code>{{ $row->nomor_arsip }}</code></small>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-{{ $row->status_proposal === 'selesai' ? 'success' : 'warning text-dark' }} px-2 py-1">
                                        {{ ucfirst($row->status_proposal) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border mb-1 fw-bold" style="font-size: 0.72rem;">
                                        {{ $row->jenisProgram?->name ?? ucfirst($row->sub_kategori) }}
                                    </span>
                                    <div class="fw-bold text-dark fs-6">{{ $row->nama_program }}</div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->nama_mustahik_lembaga }}</div>
                                    <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $row->telepon ?: '-' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">{{ $row->jenis_bantuan }}</span>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                                        {{ ucfirst($row->asnaf) }}
                                    </span>
                                </td>
                                <td class="text-end py-3 fw-bold text-success">
                                    <small class="d-block text-muted" style="font-size: 0.72rem;">{{ $row->status_proposal === 'selesai' ? 'Realisasi' : 'Estimasi' }}</small>
                                    Rp {{ number_format($row->nominal_bantuan, 0, ',', '.') }}
                                </td>
                                <td class="text-center py-3 fw-bold">{{ $row->jumlah_penerima }}</td>
                                <td class="text-center py-3">
                                    @if($row->file_foto_usaha)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_foto_usaha]) }}" target="_blank" class="btn btn-sm btn-outline-info px-2 py-1 shadow-sm" title="Lihat Foto Usaha / Ternak">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bidang2.pendayagunaan.show', $row) }}" class="btn btn-light border text-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->canEditBidang('2'))
                                            <a href="{{ route('bidang2.pendayagunaan.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang2.pendayagunaan.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip pendayagunaan ini?');" class="d-inline">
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
                                <td colspan="12" class="text-center py-5 text-muted">
                                    <i class="bi bi-shop fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada arsip pendayagunaan pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($arsips->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $arsips->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
