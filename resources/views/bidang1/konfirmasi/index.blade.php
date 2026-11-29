@extends('layouts.app')

@section('title', 'Konfirmasi Kuitansi Muzaki - SIAPZ')
@section('page_title', 'Bidang 1: Konfirmasi Kuitansi & Bukti Setor Muzaki')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title & Action (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-send-check-fill me-1"></i> Layanan Muzaki
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Konfirmasi Kuitansi & Bukti Setor Muzaki</h3>
                    <p class="mb-0 text-white-50 small">Dokumentasi pengiriman kuitansi resmi, tanggal konfirmasi, media yang digunakan (WhatsApp/Email/Surat), dan status penerimaan.</p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.konfirmasi.create') }}" class="btn btn-gold btn-sm shadow-sm">
                            <i class="bi bi-send-plus-fill me-1"></i> Catat Konfirmasi Baru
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
            <strong class="d-block mb-1 text-dark">Petunjuk Konfirmasi Kuitansi Muzaki:</strong>
            <span>Modul ini berfungsi mencatat konfirmasi pengiriman bukti setor atau kuitansi zakat/infak kepada para donatur dan muzaki. Anda dapat merekam kanal komunikasi yang digunakan (WhatsApp, Surat Fisik, atau Email) serta status pengiriman sebagai bukti layanan prima BAZNAS.</span>
        </div>
    </div>

    @include('shared.excel-tools', ['resource' => 'konfirmasi', 'bidang' => '1'])

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('bidang1.konfirmasi.index') }}" class="row g-2 align-items-center">
                <div class="col-md-7">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Konfirmasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Nama muzaki, NPWZ, no. kuitansi, catatan..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Status Pengiriman</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status Pengiriman</option>
                        <option value="terkirim" {{ request('status') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                        <option value="tertunda" {{ request('status') == 'tertunda' ? 'selected' : '' }}>Tertunda</option>
                        <option value="gagal" {{ request('status') == 'gagal' ? 'selected' : '' }}>Gagal</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1 align-items-end pt-3 pt-md-0">
                    <button type="submit" class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('bidang1.konfirmasi.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Toolbar (Hapus Terpilih / Hapus Semua) -->
    @include('shared.bulk-delete-bar', [
        'resource' => 'konfirmasi',
        'label' => 'Konfirmasi Kuitansi Muzaki'
    ])

    <!-- Table -->
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-send-check text-success me-2"></i>Riwayat Konfirmasi Kuitansi ({{ $konfirmasis->total() }})
            </h5>
            <span class="badge bg-light text-dark border px-3 py-1">Semua Riwayat</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" data-bulk-resource="konfirmasi">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="text-center py-3 text-white" style="width: 40px;">
                                <input type="checkbox" class="form-check-input check-all" title="Pilih Semua">
                            </th>
                            <th class="ps-2 py-3 text-white" style="width: 40px;">No</th>
                            <th class="py-3 text-white">Tanggal Konfirmasi</th>
                            <th class="py-3 text-white">Nama Muzaki</th>
                            <th class="py-3 text-white">No. Bukti / Kuitansi</th>
                            <th class="py-3 text-white">Media Kanal</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="py-3 text-white">Catatan Tindak Lanjut</th>
                            <th class="text-center py-3 text-white">Berkas Kuitansi</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($konfirmasis as $index => $row)
                            <tr>
                                <td class="text-center py-3">
                                    <input type="checkbox" class="form-check-input check-item" value="{{ $row->id }}">
                                </td>
                                <td class="ps-2 py-3 text-muted fw-bold">{{ $konfirmasis->firstItem() + $index }}</td>
                                <td class="py-3 text-nowrap">{{ $row->tanggal_konfirmasi->format('d/m/Y') }}</td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark">{{ $row->muzaki?->name ?? 'Muzaki' }}</div>
                                    <small class="text-muted">{{ $row->muzaki?->phone ?: $row->muzaki?->email }}</small>
                                </td>
                                <td class="py-3">
                                    <code class="text-dark font-monospace fw-bold">{{ $row->nomor_bukti }}</code>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="bi {{ $row->media_konfirmasi == 'whatsapp' ? 'bi-whatsapp text-success' : ($row->media_konfirmasi == 'email' ? 'bi-envelope text-primary' : 'bi-file-text text-secondary') }} me-1"></i>
                                        {{ ucfirst($row->media_konfirmasi) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $row->status == 'terkirim' ? 'bg-success-subtle text-success border-success-subtle' : ($row->status == 'tertunda' ? 'bg-warning-subtle text-dark border-warning-subtle' : 'bg-danger-subtle text-danger border-danger-subtle') }} border px-2 py-1">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td class="py-3 text-muted small" style="max-width: 220px;">{{ $row->catatan ?: '-' }}</td>
                                <td class="text-center py-3">
                                    @if($row->file_kuitansi)
                                        <a href="{{ route('arsip.file', ['path' => $row->file_kuitansi]) }}" target="_blank" class="btn btn-sm btn-outline-success px-2 py-1 shadow-sm" title="Unduh Kuitansi">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if(auth()->user()->canEditBidang('1'))
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('bidang1.konfirmasi.edit', $row) }}" class="btn btn-light border text-warning" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bidang1.konfirmasi.destroy', $row) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan konfirmasi ini?');" class="d-inline">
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
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-send-x fs-2 d-block mb-2 text-muted"></i>
                                    Belum ada riwayat konfirmasi kuitansi pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($konfirmasis->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $konfirmasis->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
