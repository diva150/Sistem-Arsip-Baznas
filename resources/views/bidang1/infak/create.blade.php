@extends('layouts.app')

@section('title', 'Catat Setoran Infak Baru - SIAPZ')
@section('page_title', 'Bidang 1: Input Arsip Infak')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4 shadow-sm border-0">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">
                        <i class="bi bi-gift-fill me-2"></i>Formulir Setoran Infak Baru
                    </h5>
                    <p class="text-muted small mb-0">Catat penerimaan infak terikat (khusus/DSAR) atau infak tidak terikat (umum).</p>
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

            <form action="{{ route('bidang1.infak.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Tanggal Penerimaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_penerimaan" class="form-control" value="{{ old('tanggal_penerimaan', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nomor Bukti Setor / Kuitansi <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_bukti" class="form-control" value="{{ old('nomor_bukti', 'INF-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4))) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kategori / Jenis Infak <span class="text-danger">*</span></label>
                        <select name="jenis_infak" class="form-select" required>
                            <option value="tidak_terikat" {{ old('jenis_infak') == 'tidak_terikat' ? 'selected' : '' }}>Infak Tidak Terikat (Umum / Sedekah Bebas)</option>
                            <option value="terikat" {{ old('jenis_infak') == 'terikat' ? 'selected' : '' }}>Infak Terikat (Peruntukan Spesifik / DSAR)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Nominal Infak (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white fw-bold">Rp</span>
                            <input type="text" inputmode="numeric" name="nominal" class="form-control fw-bold input-rupiah-format" value="{{ old('nominal') ? number_format((float) preg_replace('/[^0-9]/', '', (string) old('nominal')), 0, ',', '.') : '' }}" placeholder="Contoh: 250.000" required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-dark">Uraian / Keterangan / Donatur <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Infak Terikat Bantuan Bencana Banjir dari H. Ahmad / Infak Kotak Amal Kantor" required>{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-dark">Berkas Bukti Transfer / Slip / Kuitansi (Opsional)</label>
                        <input type="file" name="file_bukti" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="text-muted">Format: PDF, Word, JPG, PNG (Maks 10 MB)</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.infak.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas px-4 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Catatan Infak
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
