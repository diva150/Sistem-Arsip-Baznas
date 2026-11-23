<div class="card card-custom p-3 mb-4 border bg-white shadow-xs">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Data {{ Str::headline($resource) }}
            </span>
            <small class="text-muted">Dukungan format bebas: lewati baris judul/kop, otomatis deteksi nama kolom cerdas (.xlsx, .xls, .csv).</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a class="btn btn-sm btn-outline-success fw-semibold px-3 py-1" href="{{ route('excel.export', $resource) }}">
                <i class="bi bi-download me-1"></i> Ekspor Excel
            </a>
            @if(auth()->user()->canEditBidang($bidang))
                <form method="POST" action="{{ route('excel.import', $resource) }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
                    @csrf
                    <input id="excel-{{ $resource }}" type="file" name="excel" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required style="max-width: 250px; min-width: 160px;">
                    <button class="btn btn-sm btn-baznas text-nowrap fw-semibold px-3 py-1">
                        <i class="bi bi-upload me-1"></i> Impor Fleksibel
                    </button>
                </form>
            @endif
        </div>
    </div>
    @error('excel')
        <div class="alert alert-danger py-2 px-3 small mt-2 mb-0 border-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-danger flex-shrink-0"></i>
            <div><strong>Gagal Mengimpor:</strong> {{ $message }}</div>
        </div>
    @enderror
</div>
