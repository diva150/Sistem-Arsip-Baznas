@extends('layouts.app')

@section('title', 'Atur Target RKAT - SIMBAZ')
@section('page_title', 'Pengaturan Target RKAT Tahun ' . $tahun)

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pencil-square text-success me-2"></i>Formulir Target RKAT BAZNAS Kota Gorontalo
                        </h5>
                        <small class="text-muted">Target Rencana Kerja dan Anggaran Tahunan untuk Tahun Anggaran <strong>{{ $tahun }}</strong></small>
                    </div>
                    <a href="{{ route('bidang3.rkat.index', ['tahun' => $tahun]) }}" class="btn btn-outline-secondary btn-sm">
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

                    <form action="{{ route('bidang3.rkat.update', $tahun) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Bagian A: Target Penerimaan -->
                        <div class="p-3 mb-4 rounded" style="background-color: #F8FAF9; border-left: 4px solid #164D3A;">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-box-arrow-in-down text-success me-2"></i>A. Target Penerimaan Pengumpulan ZIS (Bidang 1)
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Target Zakat Maal / Penghasilan (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_zakat_maal" class="form-control" value="{{ old('target_zakat_maal', $rkat->target_zakat_maal ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Target Infak / Sedekah Umum (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_infak_sedekah" class="form-control" value="{{ old('target_infak_sedekah', $rkat->target_infak_sedekah ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Target Infak Terikat (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_infak_terikat" class="form-control" value="{{ old('target_infak_terikat', $rkat->target_infak_terikat ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Target Zakat Fitrah (Uang Tunai) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_zakat_fitrah" class="form-control" value="{{ old('target_zakat_fitrah', $rkat->target_zakat_fitrah ?? 0) }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian B: Target Penyaluran 5 Program -->
                        <div class="p-3 mb-4 rounded" style="background-color: #F8FAF9; border-left: 4px solid #D9A441;">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-box-arrow-up text-warning me-2"></i>B. Target Penyaluran 5 Program BAZNAS (Bidang 2)
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gorontalo Peduli (Kemanusiaan & Bencana) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_kemanusiaan" class="form-control" value="{{ old('target_kemanusiaan', $rkat->target_kemanusiaan ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gorontalo Cerdas (Pendidikan & Beasiswa) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_pendidikan" class="form-control" value="{{ old('target_pendidikan', $rkat->target_pendidikan ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gorontalo Sehat (Kesehatan & Stunting) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_kesehatan" class="form-control" value="{{ old('target_kesehatan', $rkat->target_kesehatan ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gorontalo Makmur (Ekonomi UMKM & Z-Mart) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_ekonomi" class="form-control" value="{{ old('target_ekonomi', $rkat->target_ekonomi ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Gorontalo Taqwa (Dakwah & Advokasi) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_dakwah" class="form-control" value="{{ old('target_dakwah', $rkat->target_dakwah ?? 0) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Target Alokasi Hak Amil (Maksimal 1/8 Zakat) (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="1000" name="target_amil" class="form-control" value="{{ old('target_amil', $rkat->target_amil ?? 0) }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan Tambahan -->
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Catatan / Keterangan RKAT</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Misal: Berdasarkan Keputusan Pleno BAZNAS Kota Gorontalo No. ...">{{ old('keterangan', $rkat->keterangan ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bidang3.rkat.index', ['tahun' => $tahun]) }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #164D3A;">
                                <i class="bi bi-save me-1"></i> Simpan Target RKAT
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
