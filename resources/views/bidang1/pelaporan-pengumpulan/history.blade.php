@extends('layouts.app')
@section('title', 'Riwayat Konfirmasi')
@section('page_title', 'Riwayat Konfirmasi Pembayaran')
@section('content')
<div class="card card-custom p-4"><div class="d-flex justify-content-between mb-3"><h5 class="fw-bold">Riwayat {{ ucfirst($source_type) }} #{{ $source_id }}</h5><a class="btn btn-baznas" href="{{ route('bidang1.pelaporan-pengumpulan.create', [$source_type,$source_id]) }}">Tambah Konfirmasi</a></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Tanggal</th><th>Status</th><th>Media</th><th>Narahubung</th><th>Hasil</th><th>Catatan Petugas</th><th>Petugas</th></tr></thead><tbody>@forelse($history as $item)<tr><td>{{ $item->tanggal_konfirmasi->format('d/m/Y') }}</td><td>{{ str_replace('_',' ',ucfirst($item->status)) }}</td><td>{{ ucfirst($item->media_konfirmasi) }}</td><td>{{ $item->narahubung ?: '—' }}</td><td>{{ $item->hasil_konfirmasi ?: '—' }}</td><td>{{ $item->catatan_petugas ?: '—' }}</td><td>{{ $item->creator?->name ?: '—' }}</td></tr>@empty<tr><td colspan="7" class="text-center text-muted">Belum ada riwayat.</td></tr>@endforelse</tbody></table></div></div>
@endsection
