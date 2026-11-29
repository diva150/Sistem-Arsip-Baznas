@extends('layouts.app')

@section('title', 'Edit Setoran Infak - SIAPZ')
@section('page_title', 'Bidang 1: Edit Arsip Infak')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4 shadow-sm border-0">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">
                        <i class="bi bi-pencil-square me-2"></i>Edit Catatan Infak
                    </h5>
                    <p class="text-muted small mb-0">Perbarui data transaksi infak No. Bukti: {{ $infak->nomor_bukti }}</p>
                </div>
                <a href="{{ route('bidang1.infak.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bidang1.infak.update', $infak) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Tanggal Penerimaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_penerimaan" class="form-control" value="{{ old('tanggal_penerimaan', $infak->tanggal_penerimaan?->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nomor Bukti Setor / Kuitansi <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_bukti" class="form-control" value="{{ old('nomor_bukti', $infak->nomor_bukti) }}" required>
                    </div>

                    @php
                        $currentJenis = $infak->jumlah_infak_terikat > 0 ? 'terikat' : 'tidak_terikat';
                        $currentNominal = $infak->jumlah_infak_terikat > 0 ? $infak->jumlah_infak_terikat : $infak->jumlah_infak;
                    @endphp

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kategori / Jenis Infak <span class="text-danger">*</span></label>
                        <select name="jenis_infak" class="form-select" required>
                            <option value="tidak_terikat" {{ old('jenis_infak', $currentJenis) == 'tidak_terikat' ? 'selected' : '' }}>Infak Tidak Terikat (Umum / Sedekah Bebas)</option>
                            <option value="terikat" {{ old('jenis_infak', $currentJenis) == 'terikat' ? 'selected' : '' }}>Infak Terikat (Peruntukan Spesifik / DSAR)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nominal Infak (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white fw-bold">Rp</span>
                            <input type="text" inputmode="numeric" name="nominal" class="form-control fw-bold input-rupiah-format" value="{{ old('nominal', number_format((float)$currentNominal, 0, ',', '.')) }}" required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-dark">Uraian / Keterangan / Donatur <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan', $infak->keterangan) }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-dark">Berkas Bukti Transfer / Slip / Kuitansi</label>
                        @if($infak->file_bukti)
                            <div class="mb-2">
                                <a href="{{ route('arsip.file', ['path' => $infak->file_bukti]) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-file-earmark-check me-1"></i>Lihat Berkas Saat Ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="file_bukti" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti berkas.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.infak.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas px-4 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Perbarui Catatan Infak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.input-rupiah-format').forEach(function(el) {
    el.addEventListener('input', function() {
        const digits = String(this.value).replace(/[^0-9]/g, '');
        this.value = digits ? parseInt(digits, 10).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    });
});
</script>
@endsection
