@extends('layouts.app')

@section('title', 'Edit Potongan ZIS OPD')
@section('page_title', 'Edit Potongan OPD')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Edit Potongan ZIS OPD</h5>
                    <p class="text-muted small mb-0">Perbarui data pemotongan zakat dan infak instansi.</p>
                </div>
                <a href="{{ route('bidang1.opd.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang1.opd.update', $potongan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Instansi / OPD Pemkot Gorontalo <span class="text-danger">*</span></label>
                        <select name="opd_id" class="form-select" required>
                            @foreach($opds as $o)
                                <option value="{{ $o->id }}" {{ old('opd_id', $potongan->opd_id) == $o->id ? 'selected' : '' }}>
                                    {{ $o->name }} ({{ $o->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tanggal Setor <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_setor" class="form-control" value="{{ old('tanggal_setor', $potongan->tanggal_setor->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Periode Bulan <span class="text-danger">*</span></label>
                        <select name="bulan" class="form-select" required>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ old('bulan', $potongan->bulan) == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Periode Tahun <span class="text-danger">*</span></label>
                        <select name="tahun" class="form-select" required>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ old('tahun', $potongan->tahun) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Nama Pegawai (Opsional jika rekapitulasi satu dinas)</label>
                        <input type="text" name="nama_pegawai" class="form-control" value="{{ old('nama_pegawai', $potongan->nama_pegawai) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Penghasilan / Gaji (Rp)</label>
                        <input type="number" step="0.01" name="penghasilan_kotor" class="form-control" value="{{ old('penghasilan_kotor', $potongan->penghasilan_kotor) }}" min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-success">Potongan Zakat (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="potongan_zakat" id="potongan_zakat" class="form-control calc-opd" value="{{ old('potongan_zakat', $potongan->potongan_zakat) }}" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-primary">Potongan Infak (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="potongan_infak" id="potongan_infak" class="form-control calc-opd" value="{{ old('potongan_infak', $potongan->potongan_infak) }}" required min="0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Total Potongan Masuk (Otomatis)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">Rp</span>
                            <input type="text" id="total_potongan_display" class="form-control bg-light fw-bold text-success" readonly value="0">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Ganti Berkas Slip / Rekap (Opsional)</label>
                        @if($potongan->file_bukti)
                            <div class="mb-1">
                                <a href="{{ route('arsip.file', ['path' => $potongan->file_bukti]) }}" target="_blank" class="small text-success">
                                    <i class="bi bi-file-earmark-check"></i> Berkas tersimpan saat ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="file_bukti" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $potongan->keterangan) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.opd.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Perbarui Potongan OPD</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function calcOpd() {
        const zakat = parseFloat(document.getElementById('potongan_zakat').value) || 0;
        const infak = parseFloat(document.getElementById('potongan_infak').value) || 0;
        document.getElementById('total_potongan_display').value = new Intl.NumberFormat('id-ID').format(zakat + infak);
    }
    document.querySelectorAll('.calc-opd').forEach(el => el.addEventListener('input', calcOpd));
    calcOpd();
</script>
@endpush
