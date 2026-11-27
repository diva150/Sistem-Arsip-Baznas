@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard - ' . ($user->role?->display_name ?? 'Amil'))

@section('content')
<div class="container-fluid p-0">
    <!-- Header Welcome Banner (Solid Hijau BAZNAS, Tanpa Gradient) -->
    <div class="card page-header-card border-0 mb-4 text-white">
        <div class="card-body p-3 p-md-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" 
                         style="background-color: #0E3628; border: 1.5px solid var(--baznas-gold);">
                        <i class="bi bi-shield-check text-warning"></i>
                        <span style="font-size: 0.85rem; font-weight: 700; color: #FFFFFF;">Hak Akses: {{ $user->role?->display_name }}</span>
                    </div>
                    <h3 class="fw-bold mb-2 text-white" style="letter-spacing: -0.5px;">
                        {{ $beranda['judul'] ?? "Assalamu'alaikum, {$user->name}" }}
                    </h3>
                    <p class="mb-0 text-white-50" style="font-size: 0.98rem; max-width: 720px; line-height: 1.6;">
                        {{ isset($beranda['deskripsi']) ? str_replace(['SIMBAZ (Sistem Informasi Manajemen Arsip BAZNAS Kota Gorontalo)', 'SIMBAZ'], ['SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo', 'SIAPZ'], $beranda['deskripsi']) : 'Selamat datang di SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo. Sistem ini difokuskan khusus untuk pengarsipan digital kegiatan dan bantuan yang telah selesai terlaksana.' }}
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <form method="GET" action="{{ route('dashboard') }}" class="d-inline-flex flex-wrap gap-2 bg-white p-2 px-3 rounded-3 shadow-sm text-dark align-items-center">
                        <span class="small fw-bold text-dark d-flex align-items-center gap-1">
                            <i class="bi bi-funnel-fill text-success"></i> Periode:
                        </span>
                        <select name="bulan" class="form-select form-select-sm bg-light" style="width: 130px; min-height: 38px;" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-select form-select-sm bg-light" style="width: 95px; min-height: 38px;" onchange="this.form.submit()">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Petunjuk Singkat Penggunaan (Hint Card untuk Kenyamanan Usia 40+) -->
    <div class="hint-box mb-4">
        <i class="bi bi-lightbulb-fill"></i>
        <div>
            <strong class="d-block mb-1 text-dark" style="font-size: 0.96rem;">Petunjuk Navigasi & Informasi Cepat:</strong>
            <span style="font-size: 0.92rem; color: #52637A;">
                Gunakan menu di sebelah kiri untuk mengelola atau melihat arsip sesuai bidang wewenang Anda. Angka pada ringkasan di bawah ini otomatis terhitung berdasarkan data arsip kegiatan yang telah selesai pada periode tahun <strong>{{ $tahun }}</strong>{{ $bulan ? ' bulan ' . \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') : '' }}.
            </span>
        </div>
    </div>

    {{-- ==================== BIDANG 1 WIDGETS ==================== --}}
    @if($user->canAccessBidang('1') || $user->isKetua() || $user->isAdmin())
        <div class="d-flex align-items-center justify-content-between mb-3 mt-4">
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-wallet2 text-success"></i>
                <span>Ringkasan Bidang 1: Pengumpulan ZIS</span>
            </h5>
            @if($user->canEditBidang('1'))
                <a href="{{ route('bidang1.penerimaan.create') }}" class="btn btn-sm btn-baznas">
                    <i class="bi bi-plus-circle-fill me-1"></i>Input Arsip Penerimaan
                </a>
            @endif
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Zakat Maal / Profesi</span>
                            <h4 class="fw-bold mb-0 mt-1" style="color: var(--baznas-dark-green); font-size: 1.45rem;">
                                Rp {{ number_format($totalZakatMaal, 0, ',', '.') }}
                            </h4>
                            <small class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Arsip Tuntas Terverifikasi</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: var(--baznas-green-light); color: var(--baznas-dark-green); font-size: 1.4rem;">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid var(--baznas-green) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Infak & Sedekah</span>
                            <h4 class="fw-bold mb-0 mt-1" style="color: var(--baznas-green); font-size: 1.45rem;">
                                Rp {{ number_format($totalInfak, 0, ',', '.') }}
                            </h4>
                            <small class="text-muted">Infak Terikat: Rp {{ number_format($totalInfakTerikat, 0, ',', '.') }}</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: #FEF8EC; color: var(--baznas-gold-dark); font-size: 1.4rem;">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid #2563EB !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Zakat Fitrah</span>
                            <h4 class="fw-bold mb-0 mt-1 text-dark" style="font-size: 1.45rem;">
                                Rp {{ number_format($totalZakatFitrahUang, 0, ',', '.') }}
                            </h4>
                            <small class="text-muted">{{ number_format($totalZakatFitrahBeras, 1, ',', '.') }} Kg ({{ $totalJiwaFitrah }} Jiwa)</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: #EFF6FF; color: #2563EB; font-size: 1.4rem;">
                            <i class="bi bi-moon-stars-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid #7C3AED !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Muzaki Terdaftar</span>
                            <h4 class="fw-bold mb-0 mt-1" style="color: var(--baznas-dark-green); font-size: 1.45rem;">
                                {{ number_format($totalMuzaki, 0, ',', '.') }}
                            </h4>
                            <small class="text-muted">Individu, OPD & Korporasi</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: #F5F3FF; color: #7C3AED; font-size: 1.4rem;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== BIDANG 2 WIDGETS ==================== --}}
    @if($user->canAccessBidang('2') || $user->isKetua() || $user->isAdmin())
        <div class="d-flex align-items-center justify-content-between mb-3 mt-4">
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-box2-heart-fill text-danger"></i>
                <span>Ringkasan Bidang 2: Penyaluran & Pendayagunaan</span>
            </h5>
            @if($user->canEditBidang('2'))
                <div class="d-flex gap-2">
                    @if(!$user->hasRole('pelaksana_pendayagunaan'))
                    <a href="{{ route('bidang2.pendistribusian.create') }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-plus-circle me-1"></i>Input Distribusi
                    </a>
                    @endif
                    @if(!$user->hasRole('pelaksana_pendistribusian'))
                    <a href="{{ route('bidang2.pendayagunaan.create') }}" class="btn btn-sm btn-baznas">
                        <i class="bi bi-plus-circle me-1"></i>Input Dayaguna
                    </a>
                    @endif
                </div>
            @endif
        </div>

        @if($user->hasRole(['waka_2', 'pelaksana_pendistribusian', 'pelaksana_pendayagunaan', 'admin', 'ketua']))
            <div class="row g-3 mb-4">
                @foreach(['pendistribusian' => ['Pendistribusian', $countsDistribusi, $totalAnggaranDistribusi], 'pendayagunaan' => ['Pendayagunaan', $countsDayaguna, $totalAnggaranDayaguna]] as $module => [$label, $counts, $spent])
                    @if($user->hasRole(['waka_2', 'admin', 'ketua']) || ($module === 'pendistribusian' && $user->hasRole('pelaksana_pendistribusian')) || ($module === 'pendayagunaan' && $user->hasRole('pelaksana_pendayagunaan')))
                        <div class="col-lg-6">
                            <div class="card card-custom p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0 text-dark">
                                        <i class="bi bi-folder2-open text-success me-1"></i>Proposal & Arsip {{ $label }}
                                    </h6>
                                    <span class="badge bg-light text-muted border">Tahun {{ $tahun }}</span>
                                </div>
                                <div class="row g-2">
                                    @php
                                        $statusBadges = [
                                            'masuk' => ['Masuk', 'bg-info-subtle text-info border-info'],
                                            'disetujui' => ['Disetujui', 'bg-primary-subtle text-primary border-primary'],
                                            'proses' => ['Proses', 'bg-warning-subtle text-warning border-warning'],
                                            'selesai' => ['Selesai', 'bg-success-subtle text-success border-success'],
                                        ];
                                    @endphp
                                    @foreach($statusBadges as $status => [$title, $badgeStyle])
                                        <div class="col-6 col-sm-3">
                                            <a class="d-block p-2 rounded text-decoration-none border text-center transition" 
                                               style="background-color: #F8FAF9;"
                                               href="{{ route('bidang2.' . $module . '.index', array_filter(['tahun' => $tahun, 'bulan' => $bulan, 'status_proposal' => $status])) }}">
                                                <small class="text-muted d-block fw-semibold mb-1" style="font-size: 0.8rem;">{{ $title }}</small>
                                                <strong class="d-block text-dark fs-5">{{ $counts[$status] ?? 0 }}</strong>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Total Anggaran Terealisasi:</span>
                                    <span class="fw-bold text-success" style="font-size: 1.05rem;">Rp {{ number_format($spent, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        @if($user->hasRole(['pelaksana_pendistribusian', 'pelaksana_pendayagunaan']))
            @php
                $isDistribusi = $user->hasRole('pelaksana_pendistribusian');
                $proposalBaru = $isDistribusi ? $proposalMasukDistribusi : $proposalMasukDayaguna;
                $detailRoute = $isDistribusi ? 'bidang2.pendistribusian.show' : 'bidang2.pendayagunaan.show';
            @endphp
            <div class="card card-custom p-3 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-inbox-fill text-warning me-2"></i>Daftar Proposal Masuk {{ $isDistribusi ? 'Pendistribusian' : 'Pendayagunaan' }}
                    </h6>
                    <span class="badge bg-warning-subtle text-warning border">Menunggu Verifikasi & SPJ</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nomor Arsip</th>
                                <th>Nama Proposal / Kegiatan</th>
                                <th>Pemohon / Mustahik</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($proposalBaru as $proposal)
                                <tr>
                                    <td>{{ $proposal->tanggal_kegiatan->format('d/m/Y') }}</td>
                                    <td><span class="badge bg-light text-dark font-monospace border">{{ $proposal->nomor_arsip }}</span></td>
                                    <td class="fw-semibold text-dark">{{ $isDistribusi ? $proposal->nama_kegiatan : $proposal->nama_program }}</td>
                                    <td>{{ $isDistribusi ? $proposal->nama_penerima_kelompok : $proposal->nama_mustahik_lembaga }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-outline-success" href="{{ route($detailRoute, $proposal) }}">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-check2-circle text-success fs-4 d-block mb-1"></i>
                                        Tidak ada proposal baru yang menunggu pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-4">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid #DC2626 !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Total Realisasi Penyaluran</span>
                            <h4 class="fw-bold mb-0 mt-1 text-danger" style="font-size: 1.45rem;">
                                Rp {{ number_format($totalPenyaluranB2, 0, ',', '.') }}
                            </h4>
                            <small class="text-muted">Total kegiatan tuntas (B2)</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: #FEF2F2; color: #DC2626; font-size: 1.4rem;">
                            <i class="bi bi-box2-heart"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid var(--baznas-dark-green) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Mustahik Penerima Manfaat</span>
                            <h4 class="fw-bold mb-0 mt-1" style="color: var(--baznas-dark-green); font-size: 1.45rem;">
                                {{ number_format($totalMustahikB2, 0, ',', '.') }} Penerima
                            </h4>
                            <small class="text-muted">Jiwa / KK / Lembaga</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: var(--baznas-green-light); color: var(--baznas-dark-green); font-size: 1.4rem;">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="card card-custom h-100 p-3" style="border-left: 4px solid var(--baznas-gold) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-semibold" style="font-size: 0.88rem;">Rincian Penyaluran</span>
                            <div class="small mt-1">
                                <span class="badge bg-light text-dark border">Distribusi: Rp {{ number_format($totalAnggaranDistribusi, 0, ',', '.') }}</span>
                            </div>
                            <div class="small mt-1">
                                <span class="badge bg-light text-dark border">Dayaguna: Rp {{ number_format($totalAnggaranDayaguna, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" 
                             style="width: 52px; height: 52px; background-color: #FEF8EC; color: var(--baznas-gold-dark); font-size: 1.4rem;">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ==================== BIDANG 3 & 4 METRICS ==================== --}}
    <div class="row g-3 mb-4">
        @if($user->canAccessBidang('3') || $user->isKetua() || $user->isAdmin())
            <div class="col-lg-6">
                <div class="card card-custom h-100 p-3" style="border-top: 4px solid var(--baznas-dark-green) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-bank2 text-success"></i>
                            <span>Bidang 3: Keuangan RKAT & Saldo Amil</span>
                        </h6>
                        <a href="{{ route('bidang3.rkat.index') }}" class="btn btn-sm btn-outline-success">
                            Buka RKAT &raquo;
                        </a>
                    </div>
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-3 rounded border text-center" style="background-color: var(--baznas-green-light);">
                                <div class="text-muted fw-semibold small mb-1">Saldo Kas & Bank Amil</div>
                                <div class="fw-bold fs-5 text-success">Rp {{ number_format($saldoKasAmil, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded border text-center" style="background-color: #F8FAF9;">
                                <div class="text-muted fw-semibold small mb-1">Target RKAT ZIS {{ $tahun }}</div>
                                <div class="fw-bold fs-5 text-dark">Rp {{ number_format($targetZis, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill text-primary"></i>
                        <span>Data keuangan terintegrasi otomatis dari arsip Bidang 1 & Bidang 2 tanpa entri ulang.</span>
                    </div>
                </div>
            </div>
        @endif

        @if($user->canAccessBidang('4') || $user->isKetua() || $user->isAdmin())
            <div class="col-lg-6">
                <div class="card card-custom h-100 p-3" style="border-top: 4px solid var(--baznas-gold) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-folder-fill text-warning"></i>
                            <span>Bidang 4: Administrasi & Tata Kelola Surat</span>
                        </h6>
                        <a href="{{ route('bidang4.surat-masuk.index') }}" class="btn btn-sm btn-outline-warning text-dark fw-semibold">
                            Buka Surat Masuk &raquo;
                        </a>
                    </div>
                    <div class="row g-2 text-center">
                        <div class="col-3">
                            <div class="p-2 rounded border bg-light">
                                <div class="text-muted fw-semibold" style="font-size: 0.78rem;">Surat Masuk</div>
                                <div class="fw-bold fs-5 text-dark">{{ $totalSuratMasuk }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded border bg-light">
                                <div class="text-muted fw-semibold" style="font-size: 0.78rem;">Surat Keluar</div>
                                <div class="fw-bold fs-5 text-dark">{{ $totalSuratKeluar }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded border bg-light">
                                <div class="text-muted fw-semibold" style="font-size: 0.78rem;">Disposisi</div>
                                <div class="fw-bold fs-5 text-dark">{{ $totalDisposisi }}</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded border bg-light">
                                <div class="text-muted fw-semibold" style="font-size: 0.78rem;">Dokumen/SK</div>
                                <div class="fw-bold fs-5 text-dark">{{ $totalDokumen }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill text-warning"></i>
                        <span>Disposisi diarsipkan dari lembar fisik bertanda tangan pimpinan untuk rekam jejak audit.</span>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ==================== AUDIT TRAIL / LOG AKTIVITAS (ADMIN & KETUA) ==================== --}}
    @if($user->isAdmin() || $user->isKetua())
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i>
                        <span>Catatan Log Aktivitas Pengguna (Audit Trail)</span>
                    </h5>
                    <small class="text-muted">Rekam jejak setiap perubahan data di sistem untuk akuntabilitas dan keamanan</small>
                </div>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-list-ul me-1"></i>Lihat Semua Log
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 150px;">Waktu</th>
                            <th>Pengguna</th>
                            <th>Jabatan</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Keterangan Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                            <tr>
                                <td class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>{{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="fw-bold text-dark">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $log->user?->role?->display_name ?? '-' }}</span>
                                </td>
                                <td>
                                    @php
                                        $actionBadge = match($log->action) {
                                            'login' => 'bg-success text-white',
                                            'logout' => 'bg-secondary text-white',
                                            'create' => 'bg-primary text-white',
                                            'update' => 'bg-warning text-dark',
                                            'delete' => 'bg-danger text-white',
                                            default => 'bg-info text-white'
                                        };
                                    @endphp
                                    <span class="badge {{ $actionBadge }}">
                                        {{ strtoupper($log->action) }}
                                    </span>
                                </td>
                                <td><span class="font-monospace small fw-semibold text-muted">{{ $log->module }}</span></td>
                                <td class="text-dark">{{ $log->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada catatan aktivitas pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
