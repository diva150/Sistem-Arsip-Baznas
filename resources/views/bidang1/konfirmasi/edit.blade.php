@extends('layouts.app')

@section('title', 'Edit Konfirmasi Kuitansi')
@section('page_title', 'Edit Konfirmasi Kuitansi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #164D3A;">Edit Catatan Konfirmasi Kuitansi</h5>
                    <p class="text-muted small mb-0">Perbarui status penyampaian atau berkas kuitansi.</p>
                </div>
                <a href="{{ route('bidang1.konfirmasi.index') }}" class="btn btn-sm btn-outline-secondary">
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

            <form action="{{ route('bidang1.konfirmasi.update', $konfirmasi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Pilih Muzaki Penerima Kuitansi <span class="text-danger">*</span></label>
                        <select name="muzaki_id" class="form-select" required>
                            @foreach($muzakis as $m)
                                <option value="{{ $m->id }}" {{ old('muzaki_id', $konfirmasi->muzaki_id) == $m->id ? 'selected' : '' }}>
                                    {{ $m->name }} (NPWZ: {{ $m->npwz ?: '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Konfirmasi <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_konfirmasi" class="form-control" value="{{ old('tanggal_konfirmasi', $konfirmasi->tanggal_konfirmasi->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nomor Bukti / Nomor Kuitansi <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_bukti" class="form-control" value="{{ old('nomor_bukti', $konfirmasi->nomor_bukti) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Media Pengiriman / Konfirmasi <span class="text-danger">*</span></label>
                        <select name="media_konfirmasi" class="form-select" required>
                            <option value="whatsapp" {{ old('media_konfirmasi', $konfirmasi->media_konfirmasi) == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                            <option value="email" {{ old('media_konfirmasi', $konfirmasi->media_konfirmasi) == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="cetak_langsung" {{ old('media_konfirmasi', $konfirmasi->media_konfirmasi) == 'cetak_langsung' ? 'selected' : '' }}>Diserahkan Langsung (Fisik)</option>
                            <option value="surat" {{ old('media_konfirmasi', $konfirmasi->media_konfirmasi) == 'surat' ? 'selected' : '' }}>Pos / Kurir</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Konfirmasi <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="terkirim" {{ old('status', $konfirmasi->status) == 'terkirim' ? 'selected' : '' }}>Terkirim / Diterima</option>
                            <option value="tertunda" {{ old('status', $konfirmasi->status) == 'tertunda' ? 'selected' : '' }}>Tertunda (Pending)</option>
                            <option value="gagal" {{ old('status', $konfirmasi->status) == 'gagal' ? 'selected' : '' }}>Gagal Terkirim</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Ganti Berkas Kuitansi / Bukti Kirim</label>
                        @if($konfirmasi->file_kuitansi)
                            <div class="mb-1">
                                <a href="{{ route('arsip.file', ['path' => $konfirmasi->file_kuitansi]) }}" target="_blank" class="small text-success">
                                    <i class="bi bi-file-earmark-check"></i> Berkas tersimpan saat ini
                                </a>
                            </div>
                        @endif
                        <input type="file" name="file_kuitansi" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $konfirmasi->catatan) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('bidang1.konfirmasi.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-baznas">Perbarui Catatan Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
