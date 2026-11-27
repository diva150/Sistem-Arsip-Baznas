@extends('layouts.app')

@section('title', 'Edit Data Muzaki - SIAPZ')
@section('page_title', 'Edit Muzaki: ' . $muzaki->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom p-4 shadow-sm border-0">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">
                        <i class="bi bi-pencil-square me-2"></i>Edit Profil & Data Muzaki
                    </h5>
                    <p class="text-muted small mb-0">Perbarui identitas, kontak, instansi, atau preferensi setoran muzaki.</p>
                </div>
                <a href="{{ route('bidang1.muzaki.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang1.muzaki.update', $muzaki) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- BAGIAN 1: IDENTITAS MUZAKI -->
                <div class="mb-4">
                    <h6 class="fw-bold text-dark pb-2 border-bottom d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle">1</span>
                        Identitas Profil Muzaki
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold text-dark">Nama Lengkap Muzaki / Lembaga <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $muzaki->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Kategori Muzaki <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="individu" {{ old('type', $muzaki->type) == 'individu' ? 'selected' : '' }}>Perorangan / Individu</option>
                                <option value="opd" {{ old('type', $muzaki->type) == 'opd' ? 'selected' : '' }}>ASN / Pegawai OPD</option>
                                <option value="korporasi" {{ old('type', $muzaki->type) == 'korporasi' ? 'selected' : '' }}>Badan Usaha / Korporasi</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Pokok Wajib Zakat (NPWZ)</label>
                            <input type="text" name="npwz" class="form-control" value="{{ old('npwz', $muzaki->npwz) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" name="nik" class="form-control" value="{{ old('nik', $muzaki->nik) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $muzaki->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-dark">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $muzaki->email) }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-semibold text-dark">Instansi OPD Terkait (Khusus ASN / Pegawai Daerah)</label>
                            <select name="opd_id" class="form-select">
                                <option value="">-- Tidak Terikat OPD / Muzaki Umum --</option>
                                @foreach($opds as $o)
                                    <option value="{{ $o->id }}" {{ old('opd_id', $muzaki->opd_id) == $o->id ? 'selected' : '' }}>
                                        {{ $o->name }} ({{ $o->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-semibold text-dark">Alamat Domisili Lengkap</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $muzaki->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- BAGIAN 2: KLASIFIKASI SETORAN & RKAT -->
                <div class="mb-4 p-3 bg-light rounded border">
                    <h6 class="fw-bold text-dark pb-2 border-bottom d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark">2</span>
                        Klasifikasi Kegiatan RKAT & Via Asal Setoran
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Kegiatan RKAT</label>
                            <select name="kegiatan_rkat" class="form-select">
                                <option value="">-- Belum Ditentukan --</option>
                                <option value="zakat_fitrah" {{ old('kegiatan_rkat', $muzaki->kegiatan_rkat) == 'zakat_fitrah' ? 'selected' : '' }}>Zakat Fitrah</option>
                                <option value="maal_perorangan" {{ old('kegiatan_rkat', $muzaki->kegiatan_rkat) == 'maal_perorangan' ? 'selected' : '' }}>Maal Perorangan</option>
                                <option value="maal_badan_usaha" {{ old('kegiatan_rkat', $muzaki->kegiatan_rkat) == 'maal_badan_usaha' ? 'selected' : '' }}>Maal Badan Usaha</option>
                                <option value="opd" {{ old('kegiatan_rkat', $muzaki->kegiatan_rkat) == 'opd' ? 'selected' : '' }}>Potongan ZIS OPD</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Via (Asal Setoran)</label>
                            <select name="via" class="form-select">
                                <option value="tunai" {{ old('via', $muzaki->via) == 'tunai' ? 'selected' : '' }}>Uang Tunai / Kasir BAZNAS</option>
                                <option value="bank_bsi" {{ old('via', $muzaki->via) == 'bank_bsi' ? 'selected' : '' }}>Bank BSI (Bank Syariah Indonesia)</option>
                                <option value="bank_sulutgo" {{ old('via', $muzaki->via) == 'bank_sulutgo' ? 'selected' : '' }}>Bank SulutGo</option>
                                <option value="bank_bri" {{ old('via', $muzaki->via) == 'bank_bri' ? 'selected' : '' }}>Bank BRI</option>
                                <option value="bank_mandiri" {{ old('via', $muzaki->via) == 'bank_mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                                <option value="bank_bca" {{ old('via', $muzaki->via) == 'bank_bca' ? 'selected' : '' }}>Bank BCA</option>
                                <option value="bank_btn" {{ old('via', $muzaki->via) == 'bank_btn' ? 'selected' : '' }}>Bank BTN</option>
                                <option value="bank_muamalat" {{ old('via', $muzaki->via) == 'bank_muamalat' ? 'selected' : '' }}>Bank Muamalat</option>
                                <option value="bank_lainnya" {{ old('via', $muzaki->via) == 'bank_lainnya' ? 'selected' : '' }}>Bank Lainnya / Transfer</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-dark">Nominal Terakhir (Rp)</label>
                            <input type="text" inputmode="numeric" name="nominal_terakhir" class="form-control fw-bold input-rupiah-format" value="{{ old('nominal_terakhir', number_format((float)$muzaki->nominal_terakhir, 0, ',', '.')) }}">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-semibold text-dark">Keterangan / Catatan</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $muzaki->keterangan) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.muzaki.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas px-4 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Perbarui Data Muzaki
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
