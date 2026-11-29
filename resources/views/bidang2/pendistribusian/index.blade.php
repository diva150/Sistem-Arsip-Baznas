@extends('layouts.app')

@section('title', 'Arsip Pendistribusian - SIAPZ')
@section('page_title', 'Bidang 2: Proposal dan Arsip Penyaluran')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-box2-heart-fill me-1"></i> Penyaluran Bantuan Konsumtif
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Proposal dan Arsip Pendistribusian</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi penyerahan bantuan kemanusiaan, paket logistik, dakwah, dan kesehatan yang telah selesai dilaksanakan.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('2'))
                        <a href="{{ route('bidang2.pendistribusian.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-plus-circle-fill me-1"></i> Input Arsip Penyaluran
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
            <strong class="d-block mb-1 text-dark">Petunjuk Arsip Pendistribusian:</strong>
            <span>Modul ini mendokumentasikan kegiatan bantuan darurat/konsumtif yang telah selesai direalisasikan kepada mustahik. Pastikan Berita Acara Serah Terima (BAST), dokumentasi foto serah terima, dan data asnaf telah diunggah sebagai bukti pertanggungjawaban fisik dan digital.</span>
        </div>
    </div>

    @include('shared.excel-tools', ['resource' => 'pendistribusian', 'bidang' => '2'])

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang2.pendistribusian.index') }}" class="row g-2 align-items-center">
                @include('bidang2.status-filter')
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Kegiatan / Penerima</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nomor arsip, kegiatan, penerima..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Sub-Kategori Penyaluran</label>
                    <select name="sub_kategori" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <option value="kemanusiaan_bencana" {{ $subKategori == 'kemanusiaan_bencana' ? 'selected' : '' }}>1. Kemanusiaan (Bencana)</option>
                        <option value="paket_logistik" {{ $subKategori == 'paket_logistik' ? 'selected' : '' }}>2. Bantuan Paket Logistik</option>
                        <option value="dakwah_advokasi" {{ $subKategori == 'dakwah_advokasi' ? 'selected' : '' }}>3. Dakwah dan Advokasi</option>
                        <option value="kesehatan_darurat" {{ $subKategori == 'kesehatan_darurat' ? 'selected' : '' }}>4. Kesehatan Darurat</option>
                        <option value="rlhb" {{ $subKategori == 'rlhb' ? 'selected' : '' }}>5. RLHB (Rumah Layak Huni BAZNAS)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Golongan Asnaf</label>
                    <select name="asnaf" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Asnaf</option>
                        <option value="fakir" {{ $asnaf == 'fakir' ? 'selected' : '' }}>Fakir</option>
                        <option value="miskin" {{ $asnaf == 'miskin' ? 'selected' : '' }}>Miskin</option>
                        <option value="muallaf" {{ $asnaf == 'muallaf' ? 'selected' : '' }}>Muallaf</option>
                        <option value="riqab" {{ $asnaf == 'riqab' ? 'selected' : '' }}>Riqab</option>
                        <option value="gharimin" {{ $asnaf == 'gharimin' ? 'selected' : '' }}>Gharimin</option>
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
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid #DC3545 !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted d-block fw-bold text-uppercase">Total Anggaran Penyaluran Terealisasi</small>
                        <h4 class="fw-bold mb-0 text-danger mt-1" style="font-size: 1.45rem;">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h4>
                    </div>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #FDF2F2; color: #DC3545; width: 44px; height: 44px;">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom p-3 border-0 shadow-sm" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted d-block fw-bold text-uppercase">Total Penerima Manfaat Terlayani</small>
                        <h4 class="fw-bold mb-0 text-success mt-1" style="font-size: 1.45rem;">{{ number_format($totalPenerima, 0, ',', '.') }} Mustahik (KK / Jiwa)</h4>
                    </div>
                    <span class="rounded-circle p-2 d-flex align-items-center justify-content-center" style="background-color: #EAF5F0; color: var(--baznas-dark-green); width: 44px; height: 44px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'pendistribusian',
        'label' => 'Arsip Penyaluran Pendistribusian',
        'filterTahun' => $tahun
    ])

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-box2-heart text-success me-2"></i>Daftar Arsip Penyaluran Pendistribusian ({{ $arsips->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Tahun {{ $tahun }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="pendistribusian">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">No. Arsip & Tanggal</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="py-3 text-white">Program & Nama Kegiatan</th>
                            <th class="py-3 text-white">Asnaf</th>
                            <th class="py-3 text-white">Desil</th>
                            <th class="py-3 text-white">Penerima / Lokasi</th>
                            <th class="text-center py-3 text-white">Jumlah</th>
                            <th class="text-end py-3 text-white">Anggaran (Rp)</th>
                            <th class="py-3 text-white">Sumber</th>
                            <th class="text-center py-3 text-white">BAST</th>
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
                                        {{ strtoupper(str_replace('_', ' ', $row->sub_kategori)) }}
                                    </span>
                                    <div class="fw-bold text-dark fs-6">{{ $row->nama_kegiatan }}</div>
                                    @if($row->jenisBencana)
                                        <small class="text-danger d-block"><i class="bi bi-exclamation-diamond me-1"></i>{{ $row->jenisBencana->name }}</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                                        {{ ucfirst($row->asnaf) }}
                                    </span>
                                </td>
                                <td class="py-3"><span class="badge bg-light text-dark border">{{ $row->desil ? 'DESIL '.$row->desil : '—' }}</span></td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->nama_penerima_kelompok }}</div>
                                    <small class="text-muted">{{ $row->lokasi_kegiatan ?: '-' }}</small>
                                </td>
                                <td class="text-center py-3 fw-bold">{{ $row->jumlah_kk_jiwa }}</td>
                                <td class="text-end py-3 fw-bold text-danger">
                                    <small class="d-block text-muted" style="font-size: 0.72rem;">{{ $row->status_proposal === 'selesai' ? 'Realisasi' : 'Estimasi' }}</small>
                                    Rp {{ number_format($row->total_anggaran, 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-secondary border">{{ strtoupper($row->sumber_dana) }}</span>
                                </td>
                                <td class="text-center py-3">
                                    @if($row->file_bast)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_bast]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-sm" title="Lihat BAST">
                                            <i class="bi bi-file-earmark-check"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('bidang2.pendistribusian.show', $row) }}" class="btn btn-light border text-primary" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(auth()->user()->canEditBidang('2'))
                                            <a href="{{ route('bidang2.pendistribusian.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang2.pendistribusian.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus arsip kegiatan penyaluran ini?');" class="d-inline">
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
                                <td colspan="13" class="text-center py-5 text-muted">
                                    <i class="bi bi-box2-heart fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada arsip kegiatan penyaluran pendistribusian pada filter ini.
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
