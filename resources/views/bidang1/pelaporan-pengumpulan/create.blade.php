@extends('layouts.app')
@section('title', 'Catat Konfirmasi Pengumpulan')
@section('page_title', 'Catat Konfirmasi Pembayaran')
@section('content')
<div class="card card-custom p-4 mx-auto" style="max-width:760px"><h5 class="fw-bold">Catat Konfirmasi Pembayaran</h5><p class="text-muted">Sumber data: {{ ucfirst($source_type) }} #{{ $record->id }}. Rincian sumber tetap tersimpan pada modul asal.</p>
<form method="POST" action="{{ route('bidang1.pelaporan-pengumpulan.store', [$source_type,$record->id]) }}">@csrf<div class="row g-3">
<div class="col-md-6"><label class="form-label">Tanggal Konfirmasi *</label><input type="date" name="tanggal_konfirmasi" class="form-control" value="{{ old('tanggal_konfirmasi', date('Y-m-d')) }}" required></div>
<div class="col-md-6"><label class="form-label">Narahubung</label><input name="narahubung" class="form-control" value="{{ old('narahubung', $record->phone ?? ($record->opd?->contact_person ?? $record->opd?->phone ?? '')) }}" placeholder="Nama / nomor kontak"></div>
<div class="col-md-6"><label class="form-label">Media *</label><select name="media_konfirmasi" class="form-select" required>@foreach(['whatsapp'=>'WhatsApp','telepon'=>'Telepon','email'=>'Email','langsung'=>'Langsung','surat'=>'Surat'] as $value=>$label)<option value="{{ $value }}" @selected(old('media_konfirmasi')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Status *</label><select name="status" class="form-select" required>@foreach(['belum_dikonfirmasi'=>'Belum Dikonfirmasi','dalam_proses'=>'Dalam Proses','terkonfirmasi'=>'Terkonfirmasi','perlu_perbaikan'=>'Perlu Perbaikan'] as $value=>$label)<option value="{{ $value }}" @selected(old('status','dalam_proses')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Hasil Konfirmasi</label><textarea name="hasil_konfirmasi" class="form-control" rows="2">{{ old('hasil_konfirmasi') }}</textarea></div>
<div class="col-12"><label class="form-label">Catatan Petugas</label><textarea name="catatan_petugas" class="form-control" rows="3">{{ old('catatan_petugas') }}</textarea></div>
</div><div class="text-end mt-4"><a href="{{ route('bidang1.pelaporan-pengumpulan.index') }}" class="btn btn-light border">Batal</a> <button class="btn btn-baznas">Simpan Riwayat</button></div></form></div>
@endsection
