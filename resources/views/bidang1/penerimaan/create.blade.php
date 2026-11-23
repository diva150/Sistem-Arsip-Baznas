@extends('layouts.app')

@section('title', 'Tambah Arsip Penerimaan ZIS')
@section('page_title', 'Input Arsip Penerimaan ZIS')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Formulir Arsip Penerimaan ZIS</h5>
                    <p class="text-muted small mb-0">Catat transaksi penerimaan riil yang telah sah masuk kas/rekening BAZNAS.</p>
                </div>
                <a href="{{ route('bidang1.penerimaan.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang1.penerimaan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Penerimaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_penerimaan" class="form-control" value="{{ old('tanggal_penerimaan', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Bukti Penerimaan (SKP / Kuitansi) <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_bukti" class="form-control" value="{{ old('nomor_bukti', 'B1/' . date('Y/m') . '/' . rand(100, 999)) }}" required placeholder="Contoh: B1/2026/10/012">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / Uraian Penerimaan <span class="text-danger">*</span></label>
                        <textarea name="keterangan" class="form-control" rows="2" required placeholder="Contoh: Penerimaan Zakat Maal & Infak Kas Tunai / Setoran Bank...">{{ old('keterangan') }}</textarea>
                    </div>

                    <!-- Nominal Fields -->
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-success">Zakat Maal (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="jumlah_zakat" id="jumlah_zakat" class="form-control calc-input" value="{{ old('jumlah_zakat', 0) }}" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-primary">Infak / Sedekah (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="jumlah_infak" id="jumlah_infak" class="form-control calc-input" value="{{ old('jumlah_infak', 0) }}" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-warning">Infak Terikat (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="jumlah_infak_terikat" id="jumlah_infak_terikat" class="form-control calc-input" value="{{ old('jumlah_infak_terikat', 0) }}" required min="0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Total Penerimaan (Otomatis)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-dark fw-bold">Rp</span>
                            <input type="text" id="total_penerimaan_display" class="form-control bg-light fw-bold text-success fs-6" readonly value="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Jumlah Muzaki / Penyetor (Jiwa/Orang) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_muzaki" class="form-control" value="{{ old('jumlah_muzaki', 1) }}" required min="1">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Unggah Berkas Bukti Setor / Kuitansi Digital</label>
                        <input type="file" name="file_bukti" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <small class="text-muted">Format file didukung: PDF, Word (doc, docx), Excel (xls, xlsx), Foto (jpg, jpeg, png). Maksimal 10 MB.</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.penerimaan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Simpan Arsip Penerimaan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function calculateTotal() {
        const zakat = parseFloat(document.getElementById('jumlah_zakat').value) || 0;
        const infak = parseFloat(document.getElementById('jumlah_infak').value) || 0;
        const terikat = parseFloat(document.getElementById('jumlah_infak_terikat').value) || 0;
        const total = zakat + infak + terikat;
        document.getElementById('total_penerimaan_display').value = new Intl.NumberFormat('id-ID').format(total);
    }

    document.querySelectorAll('.calc-input').forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    calculateTotal();
</script>
@endpush
