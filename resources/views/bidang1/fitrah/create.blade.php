@extends('layouts.app')

@section('title', 'Input Arsip Zakat Fitrah')
@section('page_title', 'Input Arsip Penerimaan Zakat Fitrah')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Formulir Arsip Zakat Fitrah</h5>
                    <p class="text-muted small mb-0">Catat penerimaan pengumpulan zakat fitrah per UPZ masjid atau kelompok masyarakat.</p>
                </div>
                <a href="{{ route('bidang1.fitrah.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang1.fitrah.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Penerimaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Tahun Masehi <span class="text-danger">*</span></label>
                        <select name="tahun_masehi" class="form-select" required>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ old('tahun_masehi', date('Y')) == $y ? 'selected' : '' }}>{{ $y }} M</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Tahun Hijriah</label>
                        <input type="text" name="tahun_hijriah" class="form-control" value="{{ old('tahun_hijriah', '1448 H') }}" placeholder="Contoh: 1448 H">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Nama UPZ / Masjid / Muzaki <span class="text-danger">*</span></label>
                        <input type="text" name="nama_upz_muzaki" class="form-control" value="{{ old('nama_upz_muzaki') }}" required placeholder="Contoh: UPZ Masjid Agung Baiturrahim">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jenis Sumber <span class="text-danger">*</span></label>
                        <select name="jenis_sumber" class="form-select" required>
                            <option value="perorangan" {{ old('jenis_sumber', 'perorangan') == 'perorangan' ? 'selected' : '' }}>👤 Perorangan</option>
                            <option value="kelurahan" {{ old('jenis_sumber') == 'kelurahan' ? 'selected' : '' }}>🏘️ Kelurahan</option>
                            <option value="opd" {{ old('jenis_sumber') == 'opd' ? 'selected' : '' }}>🏢 OPD / Instansi</option>
                        </select>
                        <div class="form-text"><i class="bi bi-info-circle me-1"></i>Pilih asal sumber muzaki</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Lokasi / Kelurahan</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Contoh: Kel. Limba B, Kec. Kota Selatan">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jumlah Jiwa Muzaki <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_jiwa" class="form-control" value="{{ old('jumlah_jiwa', 1) }}" required min="1">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Bentuk Penerimaan Zakat <span class="text-danger">*</span></label>
                        <select name="bentuk_zakat" class="form-select" required>
                            <option value="uang" {{ old('bentuk_zakat') == 'uang' ? 'selected' : '' }}>Uang Tunai</option>
                            <option value="beras" {{ old('bentuk_zakat') == 'beras' ? 'selected' : '' }}>Beras (Kg)</option>
                            <option value="keduanya" {{ old('bentuk_zakat') == 'keduanya' ? 'selected' : '' }}>Keduanya (Uang & Beras)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-success">Total Nominal Uang (Rp)</label>
                        <input type="number" step="0.01" name="nominal_uang" class="form-control" value="{{ old('nominal_uang', 0) }}" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-primary">Total Beras (Kg)</label>
                        <input type="number" step="0.01" name="jumlah_beras_kg" class="form-control" value="{{ old('jumlah_beras_kg', 0) }}" min="0">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Unggah Berkas Pendukung / Berita Acara Rekapitulasi</label>
                        <input type="file" name="file_bukti" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan / Catatan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan zakat fitrah...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.fitrah.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Simpan Arsip Fitrah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
