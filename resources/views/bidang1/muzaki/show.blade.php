@extends('layouts.app')

@section('title', 'Profil & Riwayat Muzaki')
@section('page_title', 'Profil Muzaki: ' . $muzaki->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4 pb-3 border-bottom">
                <div>
                    <span class="badge" style="background-color: #E8F5EE; color: #164D3A; font-weight: 700;">PROFIL MUZAKI</span>
                    <h4 class="fw-bold mb-0 mt-1" style="color: #164D3A;">{{ $muzaki->name }}</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('bidang1.muzaki.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.muzaki.edit', $muzaki) }}" class="btn btn-sm btn-baznas">
                            <i class="bi bi-pencil-square me-1"></i>Edit Profil
                        </a>
                    @endif
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" style="width: 140px;">NPWZ</td>
                            <td class="fw-bold text-success">: {{ $muzaki->npwz ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">NIK KTP</td>
                            <td class="fw-bold text-dark">: {{ $muzaki->nik ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kategori</td>
                            <td>: <span class="badge bg-light text-dark border">{{ ucfirst($muzaki->type) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Instansi OPD</td>
                            <td class="fw-semibold">: {{ $muzaki->opd?->name ?: 'Tidak Terikat OPD' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" style="width: 140px;">No. HP/WA</td>
                            <td class="fw-semibold">: {{ $muzaki->phone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email</td>
                            <td>: {{ $muzaki->email ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat</td>
                            <td class="text-muted">: {{ $muzaki->address ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terdaftar Sejak</td>
                            <td class="text-muted">: {{ $muzaki->created_at->isoFormat('D MMMM Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Konfirmasi / Kuitansi Section -->
            <div class="border-top pt-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold mb-0" style="color: #164D3A;">
                        <i class="bi bi-receipt-cutoff me-1"></i>Riwayat Konfirmasi Kuitansi & Bukti Setor
                    </h6>
                    @if(auth()->user()->canEditBidang('1'))
                        <a href="{{ route('bidang1.konfirmasi.create', ['muzaki_id' => $muzaki->id]) }}" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-send-check me-1"></i>Catat Konfirmasi Kuitansi
                        </a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.88rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>No. Bukti / Kuitansi</th>
                                <th>Media</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th class="text-center">Berkas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($muzaki->konfirmasi as $k)
                                <tr>
                                    <td>{{ $k->tanggal_konfirmasi->format('d/m/Y') }}</td>
                                    <td><code>{{ $k->nomor_bukti }}</code></td>
                                    <td><span class="badge bg-light text-dark border">{{ strtoupper($k->media_konfirmasi) }}</span></td>
                                    <td>
                                        <span class="badge {{ $k->status == 'terkirim' ? 'bg-success-subtle text-success' : ($k->status == 'tertunda' ? 'bg-warning-subtle text-dark' : 'bg-danger-subtle text-danger') }} border">
                                            {{ ucfirst($k->status) }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $k->catatan ?: '-' }}</td>
                                    <td class="text-center">
                                        @if($k->file_kuitansi)
                                            <a href="{{ route('arsip.file', ['path' => $k->file_kuitansi]) }}" target="_blank" class="btn btn-sm btn-outline-secondary p-0 px-2" title="Lihat Kuitansi">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">Belum ada riwayat konfirmasi kuitansi untuk muzaki ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
