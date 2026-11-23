@php
    $canDelete = isset($canEdit) ? $canEdit : (
        match($resource) {
            'penerimaan', 'fitrah', 'opd', 'muzaki', 'konfirmasi', 'perencanaan' => auth()->user()->canEditBidang('1'),
            'pendistribusian', 'pendayagunaan', 'mustahik', 'data-master' => auth()->user()->canEditBidang('2'),
            'amil', 'akun', 'rkat' => auth()->user()->canEditBidang('3'),
            'surat-masuk', 'surat-keluar', 'disposisi', 'dokumen' => auth()->user()->canEditBidang('4') || ($resource === 'disposisi' && auth()->user()->hasRole('waka_2')),
            'users', 'categories' => auth()->user()->role?->name === 'admin',
            default => false,
        }
    );
@endphp

@if($canDelete)
<div class="bulk-action-bar bg-white border rounded px-3 py-2 mb-3 shadow-xs d-flex align-items-center justify-content-between flex-wrap gap-2"
     data-resource="{{ $resource }}"
     data-label="{{ $label ?? Str::headline($resource) }}">
    
    <div class="d-flex align-items-center gap-3">
        <div class="form-check mb-0">
            <input type="checkbox" class="form-check-input bulk-check-all cursor-pointer" id="bulk-check-{{ $resource }}">
            <label class="form-check-label small fw-bold text-dark cursor-pointer" for="bulk-check-{{ $resource }}">
                Pilih Semua
            </label>
        </div>
        <span class="badge bg-secondary text-white bulk-count-badge py-1 px-2 small">0 dipilih</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-danger fw-semibold btn-bulk-delete-selected shadow-xs" disabled>
            <i class="bi bi-trash-fill me-1"></i> Hapus Terpilih (0)
        </button>

        <button type="button" class="btn btn-sm btn-outline-danger fw-semibold btn-bulk-delete-all shadow-xs" title="Hapus seluruh data pada tabel ini">
            <i class="bi bi-trash3 me-1"></i> Hapus Semua Data
        </button>
    </div>

    <form method="POST" action="{{ route('batch-delete.destroy', $resource) }}" class="bulk-form d-none">
        @csrf
        <input type="hidden" name="action" value="selected">
        @if(isset($filterTahun))
            <input type="hidden" name="filter_tahun" value="{{ $filterTahun }}">
        @elseif(request('tahun'))
            <input type="hidden" name="filter_tahun" value="{{ request('tahun') }}">
        @endif
        @if(isset($filterJenisSumber))
            <input type="hidden" name="filter_jenis_sumber" value="{{ $filterJenisSumber }}">
        @elseif(request('jenis_sumber'))
            <input type="hidden" name="filter_jenis_sumber" value="{{ request('jenis_sumber') }}">
        @endif
    </form>
</div>
@endif
