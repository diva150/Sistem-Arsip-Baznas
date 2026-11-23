@extends('layouts.app')

@section('title', 'Catat Transaksi Amil - SIMBAZ')
@section('page_title', 'Bidang 3: Catat Transaksi Amil')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil-plus text-success me-2"></i>Catat Transaksi Kas & Bank Amil
                        </h5>
                        <small class="text-muted">Pencatatan mutasi hak amil dan operasional pengelolaan zakat</small>
                    </div>
                    <a href="{{ route('bidang3.amil.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('bidang3.amil.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Rekening / Kas Amil <span class="text-danger">*</span></label>
                                <select name="master_akun_amil_id" class="form-select" required>
                                    <option value="">-- Pilih Akun Rekening --</option>
                                    @foreach($akuns as $a)
                                        <option value="{{ $a->id }}" {{ old('master_akun_amil_id') == $a->id ? 'selected' : '' }}>
                                            {{ $a->nama_akun }} ({{ $a->kode_akun }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jenis Mutasi Transaksi <span class="text-danger">*</span></label>
                                <select name="jenis_transaksi" class="form-select" required>
                                    <option value="kredit" {{ old('jenis_transaksi') === 'kredit' ? 'selected' : '' }}>
                                        Pengeluaran / Beban Operasional Amil (Kredit)
                                    </option>
                                    <option value="debit" {{ old('jenis_transaksi') === 'debit' ? 'selected' : '' }}>
                                        Penerimaan / Hak Amil (Debit)
                                    </option>
                                </select>
                                <div class="form-text small">Pilih Debit untuk hak amil masuk, atau Kredit untuk belanja operasional amil.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nominal Transaksi (Rp) <span class="text-danger">*</span></label>
                                <input type="number" step="100" name="nominal" class="form-control" placeholder="Contoh: 1500000" value="{{ old('nominal') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Uraian / Deskripsi Transaksi <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Contoh: Pembelian ATK kantor operasional triwulan I, honor transport amil lapangan, dll" required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kode RKAT / Akun Beban (Opsional)</label>
                                <input type="text" name="kode_rkat" class="form-control" placeholder="Misal: 5.1.02 - Beban ATK" value="{{ old('kode_rkat') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Upload Bukti Transaksi / Kuitansi</label>
                                <input type="file" name="file_bukti" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text small">Format: PDF, JPG, PNG (Maks. 5MB)</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang3.amil.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #164D3A;">
                                <i class="bi bi-save me-1"></i> Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
