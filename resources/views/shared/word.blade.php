@extends('layouts.app')

@section('title', 'Lampiran Dokumen Word - SIMBAZ')
@section('page_title', 'Lampiran Dokumen Word: ' . ucfirst($resource))

@section('content')
<div class="container-fluid px-0">
    <!-- Header Title (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-3 text-white">
        <div class="card-body p-4 text-white">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <div class="badge bg-warning text-dark mb-2 px-3 py-1 fw-bold" style="font-size: 0.82rem;">
                        <i class="bi bi-file-earmark-word-fill me-1"></i> Format Naskah Dokumen
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Lampiran Dokumen Word (ID: #{{ $record->id }})</h3>
                    <p class="mb-0 text-white-50 small">Kelola dan unduh naskah narasi, kuitansi, atau telaah staf dalam format Microsoft Word (.doc / .docx).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Box) -->
    <div class="hint-box mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark">Petunjuk Dokumen Word:</strong>
            <span>Halaman ini digunakan untuk mengunggah naskah ketikan dalam format Word yang dapat disunting kembali bila ada perbaikan redaksi atau kebutuhan penyusunan laporan tertulis.</span>
        </div>
    </div>

    <div class="card card-custom p-4">
        <h5 class="fw-bold mb-3" style="color: var(--baznas-dark-green);">
            <i class="bi bi-files me-1"></i> Daftar Berkas Naskah Word
        </h5>

        @if(auth()->user()->canEditBidang(in_array($resource, ['pendistribusian', 'pendayagunaan']) ? '2' : (in_array($resource, ['amil', 'akun-amil', 'rkat', 'report-asnaf', 'report-program', 'report-infak', 'report-laporan']) ? '3' : '1')))
            <form method="POST" action="{{ route('word.upload', [$resource, $record->id]) }}" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 mb-4 p-3 bg-light rounded border">
                @csrf
                <div class="flex-grow-1" style="max-width: 420px;">
                    <label class="form-label small fw-bold text-muted mb-1" for="word">Pilih Dokumen Word (.doc / .docx)</label>
                    <input id="word" type="file" name="word" class="form-control" accept=".doc,.docx" required>
                </div>
                <div class="d-flex align-items-end">
                    <button class="btn btn-baznas">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Dokumen Word
                    </button>
                </div>
            </form>
            @error('word')<div class="alert alert-danger py-2 small mb-3"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
        @endif

        <div class="list-group">
            @forelse($files as $file)
                <div class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-file-earmark-word-fill text-primary fs-3"></i>
                        <div>
                            <div class="fw-bold text-dark">{{ $file->file_name }}</div>
                            <small class="text-muted">Diunggah: {{ $file->created_at->format('d/m/Y H:i') }} WITA</small>
                        </div>
                    </div>
                    <a href="{{ route('word.download', [$resource, $record->id, $file->id]) }}" class="btn btn-sm btn-outline-primary px-3 py-1 fw-semibold">
                        <i class="bi bi-download me-1"></i> Unduh Berkas
                    </a>
                </div>
            @empty
                <div class="list-group-item text-center py-4 text-muted">
                    <i class="bi bi-file-earmark-x fs-2 d-block mb-2 text-muted"></i>
                    Belum ada dokumen Word yang diunggah untuk data ini.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
