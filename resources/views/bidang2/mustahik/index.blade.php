@extends('layouts.app')

@section('title', 'Data Master Mustahik - SIAPZ')
@section('page_title', 'Data Master Mustahik & Penerima Manfaat')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-people-fill me-1"></i> Basis Data Mustahik
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Data Penerima Manfaat (Mustahik)</h3>
                    <p class="mb-0 text-white-50 small">
                        Menghimpun seluruh data mustahik dari Form Input Distribusi/Dayaguna dan tabel impor fleksibel.
                        Setiap tabel impor ditampilkan dengan kolom aslinya sesuai file Excel yang diunggah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card card-custom mb-4">
        <div class="card-body p-3">
            <form class="row g-2 align-items-center" method="GET">
                <div class="col-lg-3">
                    <label for="mustahik_search" class="form-label small fw-bold text-muted mb-1">Cari Data</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="mustahik_search" class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIK / program...">
                    </div>
                </div>
                <div class="col-lg-2">
                    <label for="mustahik_modul" class="form-label small fw-bold text-muted mb-1">Program Utama</label>
                    <select id="mustahik_modul" class="form-select" name="modul">
                        <option value="">Semua Program</option>
                        <option value="Pendayagunaan" @selected(request('modul')==='Pendayagunaan')>Pendayagunaan (Produktif)</option>
                        <option value="Pendistribusian" @selected(request('modul')==='Pendistribusian')>Pendistribusian (Konsumtif)</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label for="mustahik_asnaf" class="form-label small fw-bold text-muted mb-1">Golongan Asnaf</label>
                    <select id="mustahik_asnaf" class="form-select" name="asnaf">
                        <option value="">Semua Asnaf</option>
                        @foreach(['fakir','miskin','muallaf','riqab','gharimin','fisabilillah','ibnu_sabil','amil'] as $item)
                            <option value="{{ $item }}" @selected(request('asnaf')===$item)>{{ ucfirst(str_replace('_',' ',$item)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2">
                    <label for="mustahik_bulan" class="form-label small fw-bold text-muted mb-1">Bulan</label>
                    <select id="mustahik_bulan" class="form-select" name="bulan">
                        <option value="">Semua Bulan</option>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" @selected(request('bulan')==$m)>{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-lg-2">
                    <label for="mustahik_tahun" class="form-label small fw-bold text-muted mb-1">Tahun</label>
                    <select id="mustahik_tahun" class="form-select" name="tahun">
                        <option value="">Semua Tahun</option>
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" @selected(request('tahun') == $y)>Tahun {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-lg-1 d-flex gap-1 align-items-end pt-3 pt-lg-0">
                    <button class="btn btn-baznas w-100" title="Terapkan Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    @if(request()->hasAny(['search', 'modul', 'asnaf', 'bulan', 'tahun']))
                        <a href="{{ route('bidang2.mustahik.index') }}" class="btn btn-light border" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================
         BAGIAN 1: Data dari Form Input (Distribusi & Dayaguna) — TABEL TETAP
         ================================================================ --}}
    <div class="card card-custom border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-person-lines-fill text-success me-2"></i>Data Penerima dari Form Input Distribusi & Dayaguna
            </h5>
            <span class="badge bg-success px-3 py-1">{{ $rows->total() }} Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr style="background-color: #164D3A; color: #FFFFFF;">
                            <th class="ps-3 py-3 text-white">Nama & NIK / KK</th>
                            <th class="py-3 text-white">Asnaf</th>
                            <th class="py-3 text-white">Desil</th>
                            <th class="py-3 text-white">Program</th>
                            <th class="py-3 text-white">Sub-Program</th>
                            <th class="text-end py-3 text-white">Total Bantuan</th>
                            <th class="py-3 text-white">Alamat</th>
                            <th class="py-3 text-white">Status</th>
                            <th class="text-center pe-3 py-3 text-white" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td class="ps-3 py-3">
                                    <div class="fw-bold text-dark fs-6">{{ $r['name'] }}</div>
                                    <small class="text-muted d-block">{{ $r['category'] }}</small>
                                    <small class="text-muted font-monospace">NIK: {{ $r['id'] ?: '—' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold">
                                        {{ ucfirst($r['asnaf'] ?: '—') }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-secondary px-2 py-1">
                                        {{ !empty($r['desil']) ? 'Desil '.$r['desil'] : '—' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $r['module']==='Pendayagunaan' ? 'bg-success' : 'bg-primary' }} px-2 py-1">
                                        {{ strtoupper($r['module']) }}
                                    </span>
                                </td>
                                <td class="py-3 fw-semibold text-dark">{{ $r['program'] }}</td>
                                <td class="text-end py-3 fw-bold" style="color: var(--baznas-dark-green); font-size: 0.95rem;">
                                    Rp {{ number_format($r['amount'], 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    <div class="text-dark small">{{ $r['address'] ?: '—' }}</div>
                                    <small class="text-muted d-block" style="max-width: 200px;">{{ Str::limit($r['note'], 40) ?: '' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-{{ $r['status']==='selesai' ? 'success' : 'warning text-dark' }} px-2 py-1">
                                        {{ strtoupper($r['status']) }}
                                    </span>
                                </td>
                                <td class="text-center pe-3 py-3">
                                    @if($r['route'] !== null && $r['key'] !== null)
                                        <div class="btn-group btn-group-sm">
                                            <a class="btn btn-light border text-primary" title="Detail"
                                               href="{{ route($r['route'].'.show', $r['key']) }}">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if(auth()->user()->canEditBidang('2'))
                                                <a class="btn btn-light border text-warning" title="Edit"
                                                   href="{{ route($r['route'].'.edit', $r['key']) }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form class="d-inline" method="POST"
                                                      action="{{ route($r['route'].'.destroy', $r['key']) }}"
                                                      onsubmit="return confirm('Hapus data penerima ini?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-light border text-danger" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2 text-muted"></i>
                                    Tidak ada data mustahik dari form input yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($rows->hasPages())
            <div class="card-footer bg-white py-2.5 px-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Menampilkan {{ $rows->firstItem() }}–{{ $rows->lastItem() }} dari {{ $rows->total() }} data</small>
                {{ $rows->links() }}
            </div>
        @endif
    </div>

    {{-- ================================================================
         BAGIAN 2: Data dari Tabel Impor Fleksibel
         Setiap tabel ditampilkan TERPISAH dengan kolom ASLI dari file Excel
         ================================================================ --}}
    @if(isset($flexiTables) && $flexiTables->count() > 0)
        @foreach($flexiTables as $ft)
            <div class="card card-custom border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-file-earmark-spreadsheet text-info me-2"></i>
                            {{ $ft['nama_tabel'] }}
                            <span class="badge bg-info text-dark ms-2 fw-normal" style="font-size: 0.75rem;">
                                Impor Fleksibel
                            </span>
                        </h5>
                        @if(!empty($ft['deskripsi']))
                            <div class="text-secondary small mt-1 mb-1">
                                <i class="bi bi-card-text me-1 text-success"></i>{{ $ft['deskripsi'] }}
                            </div>
                        @endif
                        <small class="text-muted">
                            Scope: <strong>{{ ucfirst($ft['scope'] ?? 'Umum') }}</strong> &nbsp;|&nbsp;
                            {{ count($ft['kolom']) }} kolom &nbsp;|&nbsp; {{ $ft['jumlah'] }} baris
                        </small>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-success px-3 py-1.5">{{ $ft['jumlah'] }} Data</span>
                        @if(auth()->user()->isAdmin() || auth()->user()->canEditBidang('2'))
                            <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold btn-edit-nama-tabel"
                                    data-id="{{ $ft['id'] }}"
                                    data-nama="{{ $ft['nama_tabel'] }}"
                                    data-deskripsi="{{ $ft['deskripsi'] ?? '' }}"
                                    data-action="{{ route('bidang2.data-master.update', $ft['id']) }}"
                                    title="Ubah Nama &amp; Deskripsi Tabel Ini">
                                <i class="bi bi-pencil-square me-1 text-warning-emphasis"></i> Edit Nama Tabel
                            </button>
                        @endif
                        <a href="{{ route('bidang2.data-master.index', ['modul' => $ft['scope'] ?? 'pendayagunaan', 'table_id' => $ft['id']]) }}"
                           class="btn btn-sm btn-outline-success fw-semibold" title="Buka &amp; Kelola di Menu Data Master">
                            <i class="bi bi-database-gear me-1"></i> Buka Tabel
                        </a>
                        <a href="{{ route('bidang2.data-master.export', ['modul' => $ft['scope'] ?? 'pendayagunaan', 'table_id' => $ft['id']]) }}"
                           class="btn btn-sm btn-outline-primary fw-semibold" title="Ekspor Berkas Excel">
                            <i class="bi bi-download me-1"></i> Ekspor Excel
                        </a>
                        @if(auth()->user()->isAdmin() || auth()->user()->canEditBidang('2'))
                            <form action="{{ route('bidang2.data-master.destroy', $ft['id']) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus seluruh tabel arsip [{{ $ft['nama_tabel'] }}] beserta datanya?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="Hapus Tabel">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(count($ft['kolom']) > 0 && $ft['baris']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead>
                                    <tr style="background-color: #164D3A; color: #FFFFFF;">
                                        <th class="ps-3 py-3 text-white text-center" style="width: 50px;">No</th>
                                        @foreach($ft['kolom'] as $col)
                                            <th class="py-3 text-white text-nowrap">{{ $col }}</th>
                                        @endforeach
                                        <th class="text-center pe-3 py-3 text-white text-nowrap" style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ft['baris'] as $i => $baris)
                                        @php $data = $baris->data ?? []; @endphp
                                        <tr>
                                            <td class="ps-3 py-2 text-center text-muted small">{{ ($ft['baris']->firstItem() ?? 1) + $i }}</td>
                                            @foreach($ft['kolom'] as $col)
                                                <td class="py-2 text-dark text-nowrap">
                                                    {{ $data[$col] ?? '—' }}
                                                </td>
                                            @endforeach
                                            <td class="text-center pe-3 py-2 text-nowrap">
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-light border text-info btn-detail-baris" 
                                                            title="Lihat Detail Semua Kolom Baris Ini"
                                                            data-urutan="{{ $baris->urutan ?? ($i + 1) }}"
                                                            data-row="{{ json_encode($data) }}">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    @if(auth()->user()->isAdmin() || auth()->user()->canEditBidang('2'))
                                                        <a href="{{ route('bidang2.data-master.baris.edit', [$ft['id'], $baris->id]) }}?redirect_to={{ urlencode(url()->full()) }}" 
                                                           class="btn btn-light border text-primary" title="Edit Baris Data">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('bidang2.data-master.baris.destroy', [$ft['id'], $baris->id]) }}" 
                                                              method="POST" class="d-inline"
                                                              onsubmit="return confirm('Hapus baris data #{{ $baris->urutan ?? ($i + 1) }}?')">
                                                            @csrf @method('DELETE')
                                                            <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                                                            <button type="submit" class="btn btn-light border text-danger" title="Hapus Baris Ini">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data pada tabel ini.
                        </div>
                    @endif
                </div>
                @if($ft['baris']->hasPages())
                    <div class="card-footer bg-white py-2.5 px-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <small class="text-muted">Menampilkan {{ $ft['baris']->firstItem() }}–{{ $ft['baris']->lastItem() }} dari {{ $ft['baris']->total() }} baris</small>
                        {{ $ft['baris']->links() }}
                    </div>
                @endif
            </div>
        @endforeach
    @endif

</div>

<!-- MODAL DETAIL BARIS FLEKSIBEL -->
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

<!-- MODAL EDIT NAMA TABEL FLEKSIBEL -->
<div class="modal fade" id="modalEditNamaTabel" tabindex="-1" aria-labelledby="modalEditNamaTabelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalEditNamaTabelLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Nama Tabel Fleksibel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditNamaTabel" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="inputEditNamaTabel" class="form-label fw-semibold small text-muted text-uppercase">
                            <i class="bi bi-tag-fill text-success me-1"></i>Nama Tabel / Identitas Arsip <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="inputEditNamaTabel" name="nama_tabel" class="form-control fw-bold"
                               style="text-transform: uppercase; font-family: monospace;" required
                               placeholder="Contoh: DATA MUSTAHIK DAYAGUNA 2026"
                               oninput="this.value = this.value.toUpperCase()">
                        <div class="form-text small">Nama tabel dapat diubah sesuai kebutuhan tanpa merusak struktur kolom & data yang ada.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="inputEditDeskripsiTabel" class="form-label fw-semibold small text-muted text-uppercase">
                            <i class="bi bi-card-text me-1"></i>Deskripsi / Keterangan Tabel (Opsional)
                        </label>
                        <textarea id="inputEditDeskripsiTabel" name="deskripsi" class="form-control" rows="3"
                                  placeholder="Keterangan singkat mengenai berkas atau tujuan tabel arsip ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas px-4 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Nama Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Detail Baris Modal
    const detailButtons = document.querySelectorAll('.btn-detail-baris');
    const modalDetailEl = document.getElementById('modalDetailBaris');
    const modalDetail = modalDetailEl ? new bootstrap.Modal(modalDetailEl) : null;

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
                if (key.startsWith('_')) continue;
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

            if (modalDetail) modalDetail.show();
        });
    });

    // Edit Nama Tabel Modal
    const editTabelModalEl = document.getElementById('modalEditNamaTabel');
    if (editTabelModalEl) {
        const editTabelModal = new bootstrap.Modal(editTabelModalEl);
        document.querySelectorAll('.btn-edit-nama-tabel').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = document.getElementById('formEditNamaTabel');
                form.action = this.dataset.action;
                document.getElementById('inputEditNamaTabel').value = this.dataset.nama || '';
                document.getElementById('inputEditDeskripsiTabel').value = this.dataset.deskripsi || '';
                editTabelModal.show();
            });
        });
    }
});
</script>
@endpush
