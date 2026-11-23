@extends('layouts.app')

@section('title', 'Detail Arsip Data Mustahik: ' . $arsip->nama_tabel . ' - SIMBAZ')
@section('page_title', 'Detail Arsip Data Mustahik: ' . $arsip->nama_tabel)

@php
    $canManage = auth()->user()->isAdmin() || auth()->user()->canEditBidang('2');
@endphp

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('bidang2.data-master.index', ['modul' => $arsip->scope ?? 'pendistribusian', 'table_id' => $arsip->id]) }}" 
                       class="btn btn-outline-light btn-sm" title="Kembali ke Daftar Tabel">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <div>
                        <div class="badge bg-warning text-dark mb-1 px-3 py-1 fw-bold" style="font-family: monospace; font-size: 1rem;">
                            <i class="bi bi-database-fill me-1"></i> {{ $arsip->nama_tabel }}
                        </div>
                        <h4 class="fw-bold mb-0 text-white">Detail Tabel Arsip Data Mustahik</h4>
                        <p class="mb-0 text-white-50 small">
                            Scope: <strong>{{ ucfirst($arsip->scope ?? 'Umum') }}</strong> &bull;
                            {{ count($kolom) }} kolom asli &bull;
                            {{ number_format($arsip->jumlah_baris) }} baris data &bull;
                            Diimpor {{ $arsip->created_at->format('d/m/Y H:i') }} oleh {{ $arsip->creator?->name ?? 'Amil' }}
                        </p>
                    </div>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2 flex-wrap">
                    <a href="{{ route('bidang2.data-master.export', ['modul' => $arsip->scope ?? 'pendistribusian', 'table_id' => $arsip->id]) }}" 
                       class="btn btn-outline-light btn-sm shadow-sm" title="Unduh Berkas Excel">
                        <i class="bi bi-download me-1"></i> Ekspor Excel
                    </a>
                    @if($canManage)
                        <a href="{{ route('bidang2.data-master.edit', $arsip) }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-pencil-fill me-1"></i> Edit Metadata
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter & Search --}}
    <div class="card card-custom border-0 shadow-sm mb-3">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('bidang2.data-master.show', $arsip) }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="show_search_input" class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-search me-1"></i> Cari di Semua Kolom Tabel Ini
                    </label>
                    <input type="text" id="show_search_input" name="search" value="{{ $search }}" class="form-control" placeholder="Ketik kata kunci...">
                </div>
                @if(count($kolom) > 0 && count($kolom) <= 6)
                    @foreach(array_slice($kolom, 0, 3) as $kol)
                    <div class="col-md-2">
                        <label for="show_filter_{{ md5($kol) }}" class="form-label small fw-semibold text-muted mb-1 text-truncate d-block" title="{{ $kol }}">{{ $kol }}</label>
                        <input type="text" id="show_filter_{{ md5($kol) }}" name="{{ $kol }}" value="{{ $filter[$kol] ?? '' }}" class="form-control" placeholder="Filter {{ $kol }}">
                    </div>
                    @endforeach
                @endif
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-baznas px-3">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    <a href="{{ route('bidang2.data-master.show', $arsip) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data Dinamis --}}
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #14532D;">
            <span class="fw-bold text-white">
                <i class="bi bi-table me-2"></i>
                Tabel: <span style="font-family: monospace; font-size: 1.1rem;">{{ $arsip->nama_tabel }}</span>
            </span>
            <span class="badge bg-warning text-dark fw-bold px-3 py-1">{{ $baris->total() }} baris data</span>
        </div>
        <div class="card-body p-0">
            @if(count($kolom) === 0)
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-exclamation-triangle-fill fs-2 d-block mb-2 text-warning"></i>
                    Arsip ini tidak memiliki definisi kolom.
                </div>
            @else
            <div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table table-hover table-striped align-middle mb-0" style="min-width: 100%;">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-3 py-3 text-white text-center" style="width: 50px;">No</th>
                            @foreach($kolom as $kol)
                                <th class="py-3 text-white text-nowrap">{{ $kol }}</th>
                            @endforeach
                            <th class="text-center pe-3 py-3 text-white text-nowrap" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($baris as $i => $row)
                        <tr>
                            <td class="ps-3 py-3 text-center text-muted small">{{ $baris->firstItem() + $i }}</td>
                            @foreach($kolom as $kol)
                                @php $val = $row->data[$kol] ?? null; @endphp
                                <td class="py-3 text-nowrap text-dark">
                                    {{ $val !== null && $val !== '' ? $val : '-' }}
                                </td>
                            @endforeach
                            <td class="text-center pe-3 py-3 text-nowrap">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-light border text-info btn-detail-baris" 
                                            title="Lihat Detail Semua Kolom"
                                            data-urutan="{{ $row->urutan }}"
                                            data-row="{{ json_encode($row->data) }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if($canManage)
                                        <a href="{{ route('bidang2.data-master.baris.edit', [$arsip, $row]) }}"
                                           class="btn btn-light border text-primary" title="Edit Baris">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('bidang2.data-master.baris.destroy', [$arsip, $row]) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus baris #{{ $row->urutan }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light border text-danger" title="Hapus Baris">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ count($kolom) + 2 }}" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada data yang cocok dengan filter yang diterapkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif
        </div>
        @if($baris->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">
            {{ $baris->links() }}
        </div>
        @endif
    </div>

</div>

<!-- MODAL DETAIL BARIS -->
<div class="modal fade" id="modalDetailBaris" tabindex="-1" aria-labelledby="modalDetailBarisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalDetailBarisLabel">
                    <i class="bi bi-card-text me-2"></i>Detail Data Baris #<span id="detailBarisUrutan"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <tbody id="detailBarisTbody">
                            <!-- Diisi via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const detailButtons = document.querySelectorAll('.btn-detail-baris');
    detailButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const urutan = this.dataset.urutan;
            let rowData = {};
            try {
                rowData = JSON.parse(this.dataset.row);
            } catch (e) {
                console.error('Gagal parse row data', e);
            }

            document.getElementById('detailBarisUrutan').textContent = urutan;
            const tbody = document.getElementById('detailBarisTbody');
            tbody.innerHTML = '';

            for (const [key, val] of Object.entries(rowData)) {
                const tr = document.createElement('tr');
                const th = document.createElement('th');
                th.className = 'text-muted small py-2 px-3 align-middle bg-light';
                th.style.width = '35%';
                th.textContent = key;

                const td = document.createElement('td');
                td.className = 'fw-semibold text-dark py-2 px-3 align-middle';
                td.textContent = (val !== null && val !== '') ? val : '-';

                tr.appendChild(th);
                tr.appendChild(td);
                tbody.appendChild(tr);
            }

            new bootstrap.Modal(document.getElementById('modalDetailBaris')).show();
        });
    });
});
</script>

@endsection
