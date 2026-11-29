@php
    $flexiCanEdit = $canEditFlexi ?? Auth::user()->canEditBidang($flexiBidang ?? '3');
    $flexiRedirect = url()->full();
@endphp

<div class="mt-4 pt-2" id="flexi-section-{{ $flexiScope }}">
    <div class="card card-custom border-0 shadow-sm mb-3">
        <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-table text-success me-2"></i>{{ $flexiTitle ?? 'Tabel Fleksibel Tambahan' }}
                </h5>
                <small class="text-muted">Tambahkan tabel kustom atau impor langsung dari Excel/CSV (.xlsx, .xls, .csv) dengan kolom fleksibel dan aksi CRUD lengkap.</small>
            </div>
            @if($flexiCanEdit)
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-baznas fw-semibold" data-bs-toggle="modal" data-bs-target="#modalCreateManualFlexi_{{ $flexiScope }}">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Tabel Fleksibel
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalImportFlexi_{{ $flexiScope }}">
                        <i class="bi bi-file-earmark-excel me-1"></i> Impor Excel Fleksibel
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalImportWordFlexi_{{ $flexiScope }}">
                        <i class="bi bi-file-earmark-word me-1"></i> Impor Word (.docx)
                    </button>
                </div>
            @endif
        </div>
    </div>

    @forelse($flexiTables as $tabel)
        @php
            $kolomList = $tabel->kolom ?? [];
            $rowsList = $tabel->baris()->orderBy('urutan')->paginate(25, ['*'], 'flexi_page_' . $tabel->id)->withQueryString();
            $filterCols = [];
            foreach (array_slice($kolomList, 0, 3) as $cIdx => $cName) {
                $uniq = $rowsList->getCollection()->map(fn($b) => trim((string)($b->data[$cName] ?? '')))
                    ->filter(fn($v) => $v !== '')
                    ->unique()->sort()->values();
                if ($uniq->count() >= 2 && $uniq->count() <= 30) {
                    $filterCols[$cIdx] = ['name' => $cName, 'options' => $uniq->all()];
                }
            }
        @endphp
        <div class="card card-custom border-0 shadow-sm mb-4 flexi-table-card" data-flexi-id="{{ $tabel->id }}">
            <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h6 class="fw-bold mb-0 text-dark">{{ $tabel->nama_tabel }}</h6>
                        <span class="badge bg-info-subtle text-info border border-info-subtle">Tabel Fleksibel</span>
                        <span class="badge bg-light text-muted border">{{ count($kolomList) }} Kolom &bull; {{ $rowsList->total() }} Baris</span>
                    </div>
                    @if($tabel->deskripsi)
                        <small class="text-muted d-block mt-1">{{ $tabel->deskripsi }}</small>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-1 align-items-center">
                    @if($flexiCanEdit)
                        <button type="button"
                                class="btn btn-sm btn-baznas py-1 px-2 btn-flexi-add-row"
                                data-action="{{ route('bidang2.data-master.baris.store', $tabel) }}"
                                data-title="{{ $tabel->nama_tabel }}"
                                data-kolom='@json($kolomList)'>
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-info py-1 px-2 btn-flexi-import-word-rows"
                                data-action="{{ route('bidang2.data-master.import-word-rows', $tabel) }}"
                                data-title="{{ $tabel->nama_tabel }}"
                                title="Impor Baris dari File Word (.docx)">
                            <i class="bi bi-file-earmark-arrow-up me-1"></i> Impor Word
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-primary py-1 px-2 btn-flexi-edit-meta"
                                data-action="{{ route('bidang2.data-master.update', $tabel) }}"
                                data-nama="{{ $tabel->nama_tabel }}"
                                data-deskripsi="{{ $tabel->deskripsi }}">
                            <i class="bi bi-pencil-square me-1"></i> Edit Nama Tabel
                        </button>
                    @endif
                    <a href="{{ route('bidang2.data-master.export', ['table_id' => $tabel->id, 'modul' => $flexiScope]) }}"
                       class="btn btn-sm btn-outline-success py-1 px-2">
                        <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
                    </a>
                    <a href="{{ route('bidang2.data-master.export-word', $tabel) }}"
                       class="btn btn-sm btn-outline-primary py-1 px-2">
                        <i class="bi bi-file-earmark-word me-1"></i> Unduh Word
                    </a>
                    @if($flexiCanEdit)
                        <form action="{{ route('bidang2.data-master.destroy', $tabel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus seluruh tabel fleksibel {{ $tabel->nama_tabel }}?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="redirect_to" value="{{ $flexiRedirect }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Hapus Tabel">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Search & Filter Toolbar -->
            <div class="card-body bg-light border-bottom py-2 px-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control flexi-search-input" placeholder="Cari data di tabel {{ $tabel->nama_tabel }}...">
                        </div>
                    </div>
                    @foreach($filterCols as $cIdx => $fCol)
                        <div class="col-md-2">
                            <select class="form-select form-select-sm flexi-col-filter" data-col-idx="{{ $cIdx }}">
                                <option value="">Semua {{ Str::limit($fCol['name'], 18) }}</option>
                                @foreach($fCol['options'] as $opt)
                                    <option value="{{ mb_strtolower($opt) }}">{{ Str::limit($opt, 28) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm btn-outline-secondary flexi-reset-filter">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                        </button>
                    </div>
                    <div class="col-auto ms-auto">
                        <small class="text-muted flexi-row-count">Menampilkan {{ $rowsList->count() }} dari {{ $rowsList->total() }} baris</small>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 flexi-data-table">
                        <thead>
                            <tr>
                                <th class="ps-3" style="width: 55px;">No</th>
                                @foreach($kolomList as $kol)
                                    <th>{{ $kol }}</th>
                                @endforeach
                                <th class="text-center pe-3" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rowsList as $rIdx => $row)
                                @php $rowData = $row->data ?? []; @endphp
                                <tr class="flexi-data-row">
                                    <td class="ps-3 text-muted small">{{ ($rowsList->firstItem() ?? 1) + $rIdx }}</td>
                                    @foreach($kolomList as $cIdx => $kol)
                                        @php
                                            $cellVal = trim((string) ($rowData[$kol] ?? ''));
                                            $isUrl = $cellVal !== '' && preg_match('#^(https?://|drive\.google\.com|docs\.google\.com)#i', $cellVal);
                                            $cellHref = $isUrl ? (preg_match('#^https?://#i', $cellVal) ? $cellVal : 'https://' . $cellVal) : '';
                                        @endphp
                                        <td class="small" data-col-idx="{{ $cIdx }}">
                                            @if($isUrl)
                                                <a href="{{ $cellHref }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2">
                                                    <i class="bi bi-google me-1"></i>Buka Link
                                                </a>
                                            @else
                                                {{ $cellVal !== '' ? $cellVal : '-' }}
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="text-center pe-3 text-nowrap">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-info py-0 px-2 btn-flexi-detail"
                                                title="Buka Rincian"
                                                data-title="{{ $tabel->nama_tabel }} - Baris #{{ $row->urutan }}"
                                                data-word-url="{{ route('bidang2.data-master.baris.export-word', [$tabel, $row]) }}"
                                                data-kolom='@json($kolomList)'
                                                data-row='@json($rowData)'>
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('bidang2.data-master.baris.export-word', [$tabel, $row]) }}"
                                           class="btn btn-sm btn-outline-primary py-0 px-2" title="Unduh Format Word (.docx)">
                                            <i class="bi bi-file-earmark-word"></i>
                                        </a>
                                        @if($flexiCanEdit)
                                            <a href="{{ route('bidang2.data-master.baris.edit', [$tabel, $row, 'redirect_to' => $flexiRedirect]) }}"
                                               class="btn btn-sm btn-outline-warning py-0 px-2" title="Edit Baris">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('bidang2.data-master.baris.destroy', [$tabel, $row]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus baris #{{ $row->urutan }} ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="redirect_to" value="{{ $flexiRedirect }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus Baris">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($kolomList) + 2 }}" class="text-center py-4 text-muted">
                                        Belum ada baris data pada tabel ini. Klik <strong>Tambah Baris</strong> untuk mengisi data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($rowsList->hasPages())
                <div class="card-footer bg-white py-2.5 px-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Halaman {{ $rowsList->currentPage() }} dari {{ $rowsList->lastPage() }} ({{ $rowsList->total() }} baris)</small>
                    {{ $rowsList->links() }}
                </div>
            @endif
        </div>
    @empty
        <div class="alert alert-light border text-muted small mb-4">
            <i class="bi bi-info-circle me-1"></i> Belum ada tabel fleksibel tambahan pada modul ini.
        </div>
    @endforelse
</div>

@if($flexiCanEdit)
<!-- Modal Tambah Tabel Fleksibel Manual -->
<div class="modal fade" id="modalCreateManualFlexi_{{ $flexiScope }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Tabel Fleksibel Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang2.data-master.store-manual') }}" method="POST">
                @csrf
                <input type="hidden" name="modul" value="{{ $flexiScope }}">
                <input type="hidden" name="bidang" value="{{ $flexiBidang ?? '3' }}">
                <input type="hidden" name="redirect_to" value="{{ $flexiRedirect }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tabel <span class="text-danger">*</span></label>
                        <input type="text" name="nama_tabel" class="form-control" required placeholder="Contoh: Rincian Target Program Tambahan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Daftar Kolom (pisahkan dengan koma) <span class="text-danger">*</span></label>
                        <input type="text" name="kolom_raw" class="form-control" required placeholder="Contoh: No, Program, Sumber Dana, Target, Realisasi, Keterangan">
                        <small class="text-muted">Setiap nama kolom yang dipisahkan tanda koma akan menjadi kolom tabel yang fleksibel.</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Catatan singkat mengenai tabel ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm px-4">Simpan Tabel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Impor Excel ke Tabel Fleksibel -->
<div class="modal fade" id="modalImportFlexi_{{ $flexiScope }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-excel me-2"></i>Impor Excel ke Tabel Fleksibel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang2.data-master.import-flexible') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="modul" value="{{ $flexiScope }}">
                <input type="hidden" name="bidang" value="{{ $flexiBidang ?? '3' }}">
                <input type="hidden" name="redirect_to" value="{{ $flexiRedirect }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tabel (Opsional)</label>
                        <input type="text" name="nama_tabel" class="form-control" placeholder="Otomatis dari nama file jika dikosongkan">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Berkas Excel / CSV <span class="text-danger">*</span></label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Baris pertama file otomatis menjadi header kolom tabel fleksibel.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm px-4">Impor Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Impor Word (.docx) menjadi Tabel Fleksibel Baru -->
<div class="modal fade" id="modalImportWordFlexi_{{ $flexiScope }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-word me-2"></i>Impor Word (.docx) ke Tabel Fleksibel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('bidang2.data-master.import-word') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="modul" value="{{ $flexiScope }}">
                <input type="hidden" name="bidang" value="{{ $flexiBidang ?? '3' }}">
                <input type="hidden" name="redirect_to" value="{{ $flexiRedirect }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tabel (Opsional)</label>
                        <input type="text" name="nama_tabel" class="form-control" placeholder="Otomatis dari nama file Word jika dikosongkan">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Berkas Word (.docx) <span class="text-danger">*</span></label>
                        <input type="file" name="file_word" class="form-control" accept=".docx" required>
                        <small class="text-muted">Tabel pada berkas Word otomatis dibaca menjadi kolom dan baris tabel fleksibel.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-upload me-1"></i>Impor Word</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@once
<!-- Modal Impor Baris Word ke Tabel Fleksibel yang Sudah Ada -->
<div class="modal fade" id="modalFlexiImportWordRows" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalFlexiImportWordRowsTitle"><i class="bi bi-file-earmark-word me-2"></i>Impor Baris dari Word (.docx)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFlexiImportWordRows" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                <div class="modal-body">
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Pilih Berkas Word (.docx) <span class="text-danger">*</span></label>
                        <input type="file" name="file_word" class="form-control" accept=".docx" required>
                        <small class="text-muted">Baris tabel di dalam file Word akan ditambahkan ke tabel fleksibel ini.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Tambahkan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Tambah Baris Fleksibel -->
<div class="modal fade" id="modalFlexiAddRow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalFlexiAddRowTitle">Tambah Baris Data</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFlexiAddRow" action="" method="POST">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                <div class="modal-body" id="modalFlexiAddRowBody"></div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-baznas btn-sm px-4">Simpan Baris</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Nama Tabel Fleksibel -->
<div class="modal fade" id="modalFlexiEditMeta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Nama Tabel Fleksibel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFlexiEditMeta" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="redirect_to" value="{{ url()->full() }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tabel <span class="text-danger">*</span></label>
                        <input type="text" name="nama_tabel" id="inputFlexiEditNama" class="form-control" required maxlength="150">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" id="inputFlexiEditDeskripsi" class="form-control" rows="2"></textarea>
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

<!-- Modal Detail Baris Fleksibel -->
<div class="modal fade" id="modalFlexiDetailRow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #14532D;">
                <h5 class="modal-title fw-bold" id="modalFlexiDetailRowTitle">Detail Baris</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalFlexiDetailRowBody"></div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <a href="#" id="btnFlexiDetailDownloadWord" class="btn btn-primary btn-sm">
                    <i class="bi bi-file-earmark-word me-1"></i> Unduh Format Word (.docx)
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Live Search & Filter untuk setiap Tabel Fleksibel
    document.querySelectorAll('.flexi-table-card').forEach(card => {
        const searchInput = card.querySelector('.flexi-search-input');
        const colFilters = card.querySelectorAll('.flexi-col-filter');
        const resetBtn = card.querySelector('.flexi-reset-filter');
        const rows = card.querySelectorAll('.flexi-data-row');
        const countLabel = card.querySelector('.flexi-row-count');

        function applyFlexiFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            rows.forEach(row => {
                let show = true;
                if (q && !row.textContent.toLowerCase().includes(q)) {
                    show = false;
                }
                if (show) {
                    colFilters.forEach(sel => {
                        const val = sel.value;
                        if (val) {
                            const idx = sel.dataset.colIdx;
                            const cell = row.querySelector(`td[data-col-idx="${idx}"]`);
                            const cellText = (cell?.textContent || '').trim().toLowerCase();
                            if (cellText !== val) {
                                show = false;
                            }
                        }
                    });
                }
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (countLabel) {
                countLabel.textContent = `Menampilkan ${visible} dari ${rows.length} baris`;
            }
        }

        searchInput?.addEventListener('input', applyFlexiFilter);
        colFilters.forEach(sel => sel.addEventListener('change', applyFlexiFilter));
        resetBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            colFilters.forEach(sel => sel.value = '');
            applyFlexiFilter();
        });
    });

    // 2. Modal Tambah Baris
    const addRowModalEl = document.getElementById('modalFlexiAddRow');
    if (addRowModalEl) {
        const addRowModal = new bootstrap.Modal(addRowModalEl);
        document.querySelectorAll('.btn-flexi-add-row').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('formFlexiAddRow').action = this.dataset.action;
                document.getElementById('modalFlexiAddRowTitle').textContent = 'Tambah Baris: ' + (this.dataset.title || '');
                const kolom = JSON.parse(this.dataset.kolom || '[]');
                const body = document.getElementById('modalFlexiAddRowBody');
                body.replaceChildren();
                kolom.forEach((k, idx) => {
                    const colName = String(k ?? '');
                    const div = document.createElement('div');
                    div.className = 'mb-3';
                    const label = document.createElement('label');
                    label.className = 'form-label fw-semibold small';
                    label.textContent = colName;
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.name = `values[${idx}]`;
                    input.className = 'form-control form-control-sm';
                    input.placeholder = `Isi ${colName}...`;
                    div.append(label, input);
                    body.appendChild(div);
                });
                addRowModal.show();
            });
        });
    }

    // 3. Modal Edit Nama Tabel
    const editMetaEl = document.getElementById('modalFlexiEditMeta');
    if (editMetaEl) {
        const editMetaModal = new bootstrap.Modal(editMetaEl);
        document.querySelectorAll('.btn-flexi-edit-meta').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('formFlexiEditMeta').action = this.dataset.action;
                document.getElementById('inputFlexiEditNama').value = this.dataset.nama || '';
                document.getElementById('inputFlexiEditDeskripsi').value = this.dataset.deskripsi || '';
                editMetaModal.show();
            });
        });
    }

    // 4. Modal Detail Baris (auto-detect link Google Drive / URL + tombol Unduh Word)
    const detailRowEl = document.getElementById('modalFlexiDetailRow');
    if (detailRowEl) {
        const detailRowModal = new bootstrap.Modal(detailRowEl);
        document.querySelectorAll('.btn-flexi-detail').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('modalFlexiDetailRowTitle').textContent = this.dataset.title || 'Rincian Baris';
                const wordBtn = document.getElementById('btnFlexiDetailDownloadWord');
                if (wordBtn && this.dataset.wordUrl) {
                    wordBtn.href = this.dataset.wordUrl;
                    wordBtn.style.display = '';
                } else if (wordBtn) {
                    wordBtn.style.display = 'none';
                }
                const kolom = JSON.parse(this.dataset.kolom || '[]');
                const row = JSON.parse(this.dataset.row || '{}');
                const body = document.getElementById('modalFlexiDetailRowBody');
                const wrapper = document.createElement('div');
                wrapper.className = 'table-responsive';
                const table = document.createElement('table');
                table.className = 'table table-bordered table-sm mb-0';
                const tbody = document.createElement('tbody');

                kolom.forEach(k => {
                    const tr = document.createElement('tr');
                    const th = document.createElement('th');
                    th.className = 'bg-light';
                    th.style.width = '35%';
                    th.textContent = String(k ?? '');

                    const td = document.createElement('td');
                    const rawVal = String(row[k] ?? '').trim();
                    let linkHref = null;
                    if (/^(https?:\/\/|drive\.google\.com|docs\.google\.com)/i.test(rawVal)) {
                        try {
                            const parsedUrl = new URL(/^https?:\/\//i.test(rawVal) ? rawVal : ('https://' + rawVal));
                            if (parsedUrl.protocol === 'http:' || parsedUrl.protocol === 'https:') {
                                linkHref = parsedUrl.href;
                            }
                        } catch (e) {
                            linkHref = null;
                        }
                    }

                    if (linkHref) {
                        const a = document.createElement('a');
                        a.href = linkHref;
                        a.target = '_blank';
                        a.rel = 'noopener noreferrer';
                        a.className = 'btn btn-sm btn-outline-primary py-0 px-2';
                        const icon = document.createElement('i');
                        icon.className = 'bi bi-google me-1';
                        a.append(icon, document.createTextNode('Buka Tautan'));

                        const small = document.createElement('small');
                        small.className = 'text-muted ms-1 text-break';
                        small.textContent = rawVal;
                        td.append(a, document.createTextNode(' '), small);
                    } else {
                        td.textContent = rawVal !== '' ? rawVal : '-';
                    }

                    tr.append(th, td);
                    tbody.appendChild(tr);
                });

                table.appendChild(tbody);
                wrapper.appendChild(table);
                body.replaceChildren(wrapper);
                detailRowModal.show();
            });
        });
    }

    // 5. Modal Impor Baris Word ke Tabel Fleksibel
    const importWordRowsEl = document.getElementById('modalFlexiImportWordRows');
    if (importWordRowsEl) {
        const importWordRowsModal = new bootstrap.Modal(importWordRowsEl);
        document.querySelectorAll('.btn-flexi-import-word-rows').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('formFlexiImportWordRows').action = this.dataset.action;
                const titleEl = document.getElementById('modalFlexiImportWordRowsTitle');
                const icon = document.createElement('i');
                icon.className = 'bi bi-file-earmark-word me-2';
                titleEl.replaceChildren(icon, document.createTextNode('Impor Baris Word: ' + (this.dataset.title || '')));
                importWordRowsModal.show();
            });
        });
    }
});
</script>
@endpush
@endonce
