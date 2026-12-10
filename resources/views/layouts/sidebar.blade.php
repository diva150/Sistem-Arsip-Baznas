@php
    $u = Auth::user();
    $role = $u->role?->name ?? '';
@endphp

<div id="sidebar-wrapper">
    <!-- Brand Header -->
    <div class="sidebar-heading">
        <div class="d-flex align-items-center gap-3 mb-2">
            <span class="brand-logo-circle">
                <img src="{{ asset('images/logo-baznas-gorontalo.png') }}" alt="Logo BAZNAS Kota Gorontalo" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
            </span>
            <div class="text-start">
                <div class="sidebar-brand-title">SIAPZ</div>
                <div class="sidebar-brand-subtitle">Sistem Informasi Arsip Penerima dan Penyaluran Zakat</div>
            </div>
        </div>
        <div class="sidebar-role-badge mt-2">
            <i class="bi bi-person-badge-fill text-warning"></i>
            <span class="text-truncate">{{ $u->role?->display_name ?? 'Amil BAZNAS' }}</span>
        </div>

        <!-- Kontrol Navigasi Sidebar (Icon Only, Tanpa Kata-Kata) -->
        <div class="d-flex align-items-center justify-content-center gap-2 mt-2.5 pt-2 border-top" style="border-color: rgba(255, 255, 255, 0.14) !important;">
            <!-- Simbol Arah Panah Kembali -->
            <button type="button" 
                    onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ route('dashboard') }}'; }" 
                    class="btn btn-sm sidebar-icon-btn"
                    title="Kembali ke halaman sebelumnya">
                <i class="bi bi-arrow-left fs-5 text-warning"></i>
            </button>

            <!-- Simbol Ciutkan Sidebar (Layar Penuh) -->
            <button type="button" id="btnCollapseSidebar" 
                    class="btn btn-sm sidebar-icon-btn d-none d-lg-inline-flex" 
                    title="Ciutkan Sidebar (Tampilan Penuh)">
                <i class="bi bi-chevron-bar-left fs-5 text-white"></i>
            </button>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="flex-grow-1 overflow-auto py-2" style="scrollbar-width: thin;">
        
        <!-- Menu Beranda -->
        <div class="sidebar-section-title">
            <i class="bi bi-compass-fill"></i> Navigasi Utama
        </div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard Arsip</span>
        </a>

        {{-- ========================================================
             BIDANG 1: PENGUMPULAN
             ======================================================== --}}
        @if($u->canAccessBidang('1'))
            <div class="sidebar-section-title">
                <i class="bi bi-cash-stack"></i> Bidang 1: Pengumpulan
            </div>
            
            @if($role !== 'pelaksana_pelaporan_perencanaan')
                <a href="{{ route('bidang1.penerimaan.index') }}" class="nav-link {{ request()->routeIs('bidang1.penerimaan.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Penerimaan ZIS Bulanan</span>
                </a>
                <a href="{{ route('bidang1.opd.index') }}" class="nav-link {{ request()->routeIs('bidang1.opd.*') ? 'active' : '' }}">
                    <i class="bi bi-building-check"></i>
                    <span>Potongan ZIS OPD</span>
                </a>
                <a href="{{ route('bidang1.fitrah.index') }}" class="nav-link {{ request()->routeIs('bidang1.fitrah.*') ? 'active' : '' }}">
                    <i class="bi bi-moon-stars-fill"></i>
                    <span>Zakat Fitrah</span>
                </a>
                <a href="{{ route('bidang1.infak.index') }}" class="nav-link {{ request()->routeIs('bidang1.infak.*') ? 'active' : '' }}">
                    <i class="bi bi-gift-fill"></i>
                    <span>Infak Terikat & Bebas</span>
                </a>
            @endif

            {{-- Data Master Muzaki: dapat diakses oleh pelaksana_pengumpulan dan pelaksana_pelaporan_perencanaan --}}
            <a href="{{ route('bidang1.muzaki.index') }}" class="nav-link {{ request()->routeIs('bidang1.muzaki.*') ? 'active' : '' }}">
                <i class="bi bi-person-vcard-fill"></i>
                <span>Data Master Muzaki</span>
            </a>

            @if($role !== 'pelaksana_pengumpulan')
                <a href="{{ route('bidang1.perencanaan.index') }}" class="nav-link {{ request()->routeIs('bidang1.perencanaan.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    <span>Rencana & Laporan B1</span>
                </a>
            @endif

            @if($u->hasRole('pelaksana_pelaporan_perencanaan'))
                <a href="{{ route('bidang1.pelaporan-pengumpulan.index') }}" class="nav-link {{ request()->routeIs('bidang1.pelaporan-pengumpulan.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check-fill"></i>
                    <span>Data & Konfirmasi ZIS</span>
                </a>
            @endif
        @endif

        {{-- ========================================================
             BIDANG 2: PENDISTRIBUSIAN & PENDAYAGUNAAN
             ======================================================== --}}
        @if($u->canAccessBidang('2'))
            <div class="sidebar-section-title">
                <i class="bi bi-box2-heart-fill"></i> Bidang 2: Distribusi & Dayaguna
            </div>

            {{-- 1. Arsip Data Mustahik Distribusi --}}
            @if(in_array($role, ['pelaksana_pendistribusian', 'waka_2', 'ketua', 'admin', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']))
                <a href="{{ route('bidang2.data-master.index', ['modul' => 'pendistribusian']) }}" 
                   class="nav-link {{ ((request()->routeIs('bidang2.data-master.*') && request('modul', 'pendistribusian') === 'pendistribusian') || request()->routeIs('bidang2.pendistribusian.*')) ? 'active' : '' }}">
                    <i class="bi bi-box2-heart-fill"></i>
                    <span>Arsip Data Mustahik Distribusi</span>
                </a>

                {{-- 1b. File Pendukung Program Pendistribusian (dropdown) --}}
                @if(in_array($role, ['pelaksana_pendistribusian', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']))
                    @php
                        $isDistBerkasActive = request()->routeIs('bidang2.berkas-program.*');
                        $distProg = request('program', '');
                        $isKemActive = $isDistBerkasActive && in_array($distProg, ['bantuan_bencana', 'bantuan_paket_logistik', 'rlhb', ''], true);
                    @endphp
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="{{ route('bidang2.berkas-program.index', ['program' => 'bantuan_bencana']) }}"
                           class="nav-link flex-grow-1 {{ $isDistBerkasActive ? 'active' : '' }}" title="File Pendukung Program Pendistribusian">
                            <i class="bi bi-folder2-open text-warning"></i>
                            <span>File Pendukung Program</span>
                        </a>
                        <button class="btn btn-sm text-white-50 border-0 me-2 px-1" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseBerkasDistribusi" aria-expanded="{{ $isDistBerkasActive ? 'true' : 'false' }}" title="Tampilkan daftar program">
                            <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
                        </button>
                    </div>
                    <div class="collapse {{ $isDistBerkasActive ? 'show' : '' }}" id="collapseBerkasDistribusi">
                        <div class="ms-3 ps-2 my-1 border-start" style="border-color: rgba(217, 164, 65, 0.35) !important;">
                            {{-- Kemanusiaan (dropdown 2 jenis bantuan) --}}
                            <div class="d-flex align-items-center justify-content-between">
                                <a href="{{ route('bidang2.berkas-program.index', ['program' => 'bantuan_bencana']) }}"
                                   class="nav-link py-1.5 px-2 my-0.5 flex-grow-1" style="font-size: 0.82rem;">
                                    <i class="bi bi-heart-fill text-warning me-1"></i><span>Kemanusiaan</span>
                                </a>
                                <button class="btn btn-sm text-white-50 border-0 me-2 px-1" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseKemanusiaanDist" aria-expanded="{{ $isKemActive ? 'true' : 'false' }}">
                                    <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i>
                                </button>
                            </div>
                            <div class="collapse {{ $isKemActive ? 'show' : '' }}" id="collapseKemanusiaanDist">
                                <div class="ms-3 ps-2 border-start" style="border-color: rgba(217, 164, 65, 0.25) !important;">
                                    <a href="{{ route('bidang2.berkas-program.index', ['program' => 'bantuan_bencana']) }}"
                                       class="nav-link py-1 px-2 my-0.5 {{ $isDistBerkasActive && in_array($distProg, ['bantuan_bencana', ''], true) ? 'active' : '' }}" style="font-size: 0.8rem;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i><span>Bantuan Bencana</span>
                                    </a>
                                    <a href="{{ route('bidang2.berkas-program.index', ['program' => 'bantuan_paket_logistik']) }}"
                                       class="nav-link py-1 px-2 my-0.5 {{ $isDistBerkasActive && $distProg === 'bantuan_paket_logistik' ? 'active' : '' }}" style="font-size: 0.8rem;">
                                        <i class="bi bi-box-seam-fill me-1"></i><span>Bantuan Paket Logistik</span>
                                    </a>
                                    <a href="{{ route('bidang2.berkas-program.index', ['program' => 'rlhb']) }}"
                                       class="nav-link py-1 px-2 my-0.5 {{ $isDistBerkasActive && $distProg === 'rlhb' ? 'active' : '' }}" style="font-size: 0.8rem;">
                                        <i class="bi bi-house-heart-fill me-1"></i><span>RLHB (Rumah Layak Huni)</span>
                                    </a>
                                </div>
                            </div>
                            <a href="{{ route('bidang2.berkas-program.index', ['program' => 'dakwah_advokasi']) }}"
                               class="nav-link py-1.5 px-2 my-0.5 {{ $isDistBerkasActive && $distProg === 'dakwah_advokasi' ? 'active' : '' }}" style="font-size: 0.82rem;">
                                <i class="bi bi-megaphone-fill text-warning me-1"></i><span>Dakwah dan Advokasi</span>
                            </a>
                            <a href="{{ route('bidang2.berkas-program.index', ['program' => 'kesehatan_distribusi']) }}"
                               class="nav-link py-1.5 px-2 my-0.5 {{ $isDistBerkasActive && $distProg === 'kesehatan_distribusi' ? 'active' : '' }}" style="font-size: 0.82rem;">
                                <i class="bi bi-heart-pulse-fill text-warning me-1"></i><span>Kesehatan</span>
                            </a>
                        </div>
                    </div>
                @endif
            @endif

            {{-- 2. Arsip Data Mustahik Dayaguna --}}
            @if(in_array($role, ['pelaksana_pendayagunaan', 'waka_2', 'ketua', 'admin', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']))
                <a href="{{ route('bidang2.data-master.index', ['modul' => 'pendayagunaan']) }}" 
                   class="nav-link {{ ((request()->routeIs('bidang2.data-master.*') && request('modul') === 'pendayagunaan') || request()->routeIs('bidang2.pendayagunaan.*')) ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Arsip Data Mustahik Dayaguna</span>
                </a>

                {{-- 2b. File & Tabel Pendukung Program Pendayagunaan (Ekonomi, Kesehatan, Pendidikan) --}}
                @php
                    $isBerkasProgramActive = request()->routeIs('bidang2.berkas-program.*');
                    $activeBidangParam = request('bidang', 'ekonomi');
                    $activeProgramParam = request('program', '');
                @endphp
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('bidang2.berkas-program.index') }}" 
                       class="nav-link flex-grow-1 {{ $isBerkasProgramActive ? 'active' : '' }}"
                       title="File Pendukung & Tabel Fleksibel Program Dayaguna">
                        <i class="bi bi-folder2-open text-warning"></i>
                        <span>File Pendukung Program</span>
                    </a>
                    <button class="btn btn-sm text-white-50 border-0 me-2 px-1.5 py-0" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapseBerkasProgramDayaguna" 
                            aria-expanded="{{ $isBerkasProgramActive ? 'true' : 'false' }}"
                            title="Tampilkan Daftar Program Dayaguna">
                        <i class="bi bi-chevron-down" style="font-size: 0.75rem;"></i>
                    </button>
                </div>

                <div class="collapse {{ $isBerkasProgramActive || $role === 'pelaksana_pendayagunaan' ? 'show' : '' }}" id="collapseBerkasProgramDayaguna">
                    <div class="ms-3 ps-2 my-1 border-start" style="border-color: rgba(217, 164, 65, 0.35) !important;">
                        {{-- Bidang Ekonomi --}}
                        <div class="text-warning fw-bold px-2 pt-1 pb-0.5" style="font-size: 0.7rem; letter-spacing: 0.4px; text-transform: uppercase;">
                            <i class="bi bi-shop-window me-1"></i>Bidang Ekonomi
                        </div>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'z_mart']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && ($activeProgramParam === 'z_mart' || ($activeProgramParam === '' && $activeBidangParam === 'ekonomi')) ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">1</span>
                            <span class="text-truncate">Pemberdayaan Z-Mart</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'z_chicken']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'z_chicken' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">2</span>
                            <span class="text-truncate">Retail Pangan (Z-Chicken)</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'peternakan']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'peternakan' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">3</span>
                            <span class="text-truncate">Pemberdayaan Peternakan</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'santripreneur']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'santripreneur' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">4</span>
                            <span class="text-truncate">Program Santripreneur</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'zcd']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'zcd' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">5</span>
                            <span class="text-truncate">Zakat Community Dev (ZCD)</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'z_coffee']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'z_coffee' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">8</span>
                            <span class="text-truncate">Program Z-Coffee</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'ekonomi', 'program' => 'z_auto']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'z_auto' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">9</span>
                            <span class="text-truncate">Program Z-Auto</span>
                        </a>

                        {{-- Bidang Kesehatan --}}
                        <div class="text-warning fw-bold px-2 pt-2 pb-0.5" style="font-size: 0.7rem; letter-spacing: 0.4px; text-transform: uppercase;">
                            <i class="bi bi-heart-pulse-fill me-1"></i>Bidang Kesehatan
                        </div>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'kesehatan', 'program' => 'stunting']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'stunting' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">1</span>
                            <span class="text-truncate">Penanggulangan Stunting</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'kesehatan', 'program' => 'fasilitas_kesehatan']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'fasilitas_kesehatan' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">2</span>
                            <span class="text-truncate">Operasional Faskes</span>
                        </a>

                        {{-- Bidang Pendidikan --}}
                        <div class="text-warning fw-bold px-2 pt-2 pb-0.5" style="font-size: 0.7rem; letter-spacing: 0.4px; text-transform: uppercase;">
                            <i class="bi bi-mortarboard-fill me-1"></i>Bidang Pendidikan
                        </div>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'pendidikan', 'program' => 'beasiswa_pt']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'beasiswa_pt' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">1</span>
                            <span class="text-truncate">Beasiswa PT Dalam Negeri</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'pendidikan', 'program' => 'pembinaan_karakter']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'pembinaan_karakter' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">2</span>
                            <span class="text-truncate">Pembinaan Karakter & Komp.</span>
                        </a>
                        <a href="{{ route('bidang2.berkas-program.index', ['bidang' => 'pendidikan', 'program' => 'infrastruktur_pendidikan']) }}" 
                           class="nav-link py-1.5 px-2 my-0.5 {{ $isBerkasProgramActive && $activeProgramParam === 'infrastruktur_pendidikan' ? 'active' : '' }}" style="font-size: 0.82rem;">
                            <span class="badge bg-dark bg-opacity-50 text-warning border border-warning border-opacity-25 me-1" style="font-size: 0.65rem;">3</span>
                            <span class="text-truncate">Infrastruktur Pendidikan</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 3. Data Master Mustahik (bisa di filter, menampilkan seluruh data Pendistribusian & Pendayagunaan) --}}
            @if(in_array($role, ['pelaksana_pendistribusian', 'pelaksana_pendayagunaan', 'waka_2', 'ketua', 'admin', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']))
                <a href="{{ route('bidang2.mustahik.index') }}" class="nav-link {{ request()->routeIs('bidang2.mustahik.*') || request()->routeIs('waka2.mustahik.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Master Mustahik</span>
                </a>
            @endif

            {{-- 4. Arsip SPJ Penyaluran --}}
            @if(in_array($role, ['ketua','admin','waka_2','waka_3','pelaksana_pendistribusian','pelaksana_pendayagunaan','pelaksana_keuangan','pelaksana_pelaporan_keuangan']))
                <a href="{{ route('bidang2.spj.index') }}" class="nav-link {{ request()->routeIs('bidang2.spj.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-check-fill"></i>
                    <span>Arsip SPJ Penyaluran</span>
                </a>
            @endif

            {{-- 5. Disposisi khusus Waka 2 --}}
            @if($role === 'waka_2')
                <a href="{{ route('waka2.disposisi.index') }}" class="nav-link {{ request()->routeIs('waka2.disposisi.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-ruled-fill"></i>
                    <span>Arsip Disposisi Waka II</span>
                </a>
            @endif
        @endif

        {{-- ========================================================
             BIDANG 3: KEUANGAN & PELAPORAN
             ======================================================== --}}
        @if($u->canAccessBidang('3'))
            <div class="sidebar-section-title">
                <i class="bi bi-bar-chart-line-fill"></i> Bidang 3: Keuangan & RKAT
            </div>

            @if($role !== 'pelaksana_keuangan')
                <a href="{{ route('bidang3.laporan.index') }}" class="nav-link {{ request()->routeIs('bidang3.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    <span>Laporan Keuangan Resmi</span>
                </a>
            @endif

            <a href="{{ route('bidang3.rkat.index') }}" class="nav-link {{ request()->routeIs('bidang3.rkat.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-data-fill"></i>
                <span>Realisasi Target RKAT</span>
            </a>
            <a href="{{ route('bidang3.asnaf.index') }}" class="nav-link {{ request()->routeIs('bidang3.asnaf.*') ? 'active' : '' }}">
                <i class="bi bi-pie-chart-fill"></i>
                <span>Penyaluran ZIS</span>
            </a>
            <a href="{{ route('bidang3.program.index') }}" class="nav-link {{ request()->routeIs('bidang3.program.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>Realisasi 5 Program</span>
            </a>
            <a href="{{ route('bidang3.infak-terikat.index') }}" class="nav-link {{ request()->routeIs('bidang3.infak-terikat.*') ? 'active' : '' }}">
                <i class="bi bi-safe2-fill"></i>
                <span>Buku Infak Terikat</span>
            </a>

            @if($role !== 'pelaksana_keuangan')
                <a href="{{ route('bidang3.amil.index') }}" class="nav-link {{ request()->routeIs('bidang3.amil.*') ? 'active' : '' }}">
                    <i class="bi bi-bank2"></i>
                    <span>Buku Kas & Bank Amil</span>
                </a>
            @endif
        @endif

        {{-- ========================================================
             BIDANG 4: ADMINISTRASI & PERSURATAN
             ======================================================== --}}
        @if($u->canAccessBidang('4'))
            <div class="sidebar-section-title">
                <i class="bi bi-folder-fill"></i> Bidang 4: Administrasi
            </div>
            <a href="{{ route('bidang4.surat-masuk.index') }}" class="nav-link {{ request()->routeIs('bidang4.surat-masuk.*') ? 'active' : '' }}">
                <i class="bi bi-inbox-fill"></i>
                <span>Arsip Surat Masuk</span>
            </a>
            <a href="{{ route('bidang4.surat-keluar.index') }}" class="nav-link {{ request()->routeIs('bidang4.surat-keluar.*') ? 'active' : '' }}">
                <i class="bi bi-send-check-fill"></i>
                <span>Arsip Surat Keluar</span>
            </a>
            <a href="{{ route('bidang4.disposisi.index') }}" class="nav-link {{ request()->routeIs('bidang4.disposisi.*') ? 'active' : '' }}">
                <i class="bi bi-journal-check"></i>
                <span>Lembar Disposisi Fisik</span>
            </a>
            <a href="{{ route('bidang4.dokumen.index') }}" class="nav-link {{ request()->routeIs('bidang4.dokumen.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Dokumen SK & SOP</span>
            </a>
        @endif

        {{-- ========================================================
             PENGATURAN SISTEM (KHUSUS ADMIN)
             ======================================================== --}}
        @if($u->isAdmin())
            <div class="sidebar-section-title">
                <i class="bi bi-gear-fill"></i> Pengaturan Sistem
            </div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i>
                <span>Kategori & Master</span>
            </a>
            <a href="{{ route('admin.beranda.edit') }}" class="nav-link {{ request()->routeIs('admin.beranda.*') ? 'active' : '' }}">
                <i class="bi bi-palette-fill"></i>
                <span>Tampilan Sambutan</span>
            </a>
            <a href="{{ route('admin.logs.index') }}" class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                <i class="bi bi-shield-shaded"></i>
                <span>Log Aktivitas Sistem</span>
            </a>
        @endif
    </div>

    <!-- User Profile & Direct Logout Button at Bottom -->
    <div class="sidebar-user-footer">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" 
                     style="width: 36px; height: 36px; background-color: var(--baznas-green); font-size: 0.95rem; border: 1.5px solid var(--baznas-gold); flex-shrink: 0;">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div class="text-truncate">
                    <div class="text-white fw-bold small text-truncate" title="{{ $u->name }}">{{ $u->name }}</div>
                    <div class="text-white-50" style="font-size: 0.75rem;">{{ $u->username }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1 px-2 text-white" 
                        title="Keluar dari akun Anda" style="background-color: #7F1D1D; border-radius: 6px;">
                    <i class="bi bi-box-arrow-right fs-6"></i>
                </button>
            </form>
        </div>
    </div>
</div>

