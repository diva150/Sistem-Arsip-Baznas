@php
    $u = Auth::user();
@endphp

<header class="topbar">
    <div class="d-flex align-items-center gap-2 gap-md-3" style="min-width: 0; flex: 1 1 auto;">
        <!-- Mobile Sidebar Toggle -->
        <button class="btn btn-light d-lg-none border shadow-sm p-2 flex-shrink-0" id="sidebarToggle" type="button" aria-label="Buka Menu Navigasi">
            <i class="bi bi-list fs-4 text-dark"></i>
        </button>

        <!-- Desktop Sidebar Collapse Toggle (Simbol Ciutkan, Tanpa Kata-Kata) -->
        <button type="button" id="desktopSidebarToggle" 
                class="btn btn-sm btn-light border shadow-xs d-none d-lg-inline-flex align-items-center justify-content-center p-0 text-dark flex-shrink-0" 
                title="Ciutkan / Buka Menu Sidebar"
                style="width: 36px; height: 36px; border-radius: 8px; background-color: #FFFFFF;">
            <i class="bi bi-layout-sidebar-inset text-success fs-5"></i>
        </button>

        <!-- Tombol Panah Kembali (Simbol Panah, Tanpa Kata-Kata) -->
        @if(!request()->routeIs('dashboard'))
            <button type="button" 
                    onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='{{ route('dashboard') }}'; }" 
                    class="btn btn-sm btn-light border shadow-xs d-inline-flex align-items-center justify-content-center p-0 text-dark flex-shrink-0" 
                    title="Kembali ke halaman sebelumnya"
                    style="width: 36px; height: 36px; border-radius: 8px; background-color: #FFFFFF;">
                <i class="bi bi-arrow-left text-success fs-5"></i>
            </button>
        @endif

        <!-- Page Title & Date -->
        <div class="d-none d-sm-block text-truncate" style="min-width: 0;">
            <h5 class="mb-0 fw-bold text-truncate" style="color: #164D3A; font-size: 1.15rem; line-height: 1.25; letter-spacing: -0.2px;">
                @yield('page_title', 'Sistem Informasi Arsip Penerima dan Penyaluran Zakat')
            </h5>
            <div class="d-flex align-items-center gap-2 mt-0.5 text-muted" style="font-size: 0.82rem; white-space: nowrap;">
                <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>Kota Gorontalo</span>
                <span>&bull;</span>
                <span><i class="bi bi-calendar3 me-1 text-success"></i>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
        <!-- Role Badge Solid (Sangat jelas bagi pejabat / amil) -->
        <div class="d-none d-xl-flex align-items-center px-3 py-1 rounded-pill flex-shrink-0" 
             style="background-color: #EAF5F0; border: 1.5px solid #C8E6D8; max-width: 260px;">
            <i class="bi bi-shield-fill-check me-2" style="color: #1E6B52; font-size: 0.95rem;"></i>
            <span class="text-truncate" style="font-size: 0.85rem; font-weight: 700; color: #164D3A;">
                {{ $u->role?->display_name ?? 'Amil BAZNAS' }}
            </span>
        </div>

        <!-- User Dropdown Menu -->
        <div class="dropdown flex-shrink-0">
            <button class="btn btn-light border d-flex align-items-center gap-2 p-1 px-3 rounded-pill shadow-sm" 
                    type="button" data-bs-toggle="dropdown" aria-expanded="false" 
                    style="background-color: #FFFFFF; min-height: 42px;">
                <!-- Avatar Solid Hijau BAZNAS -->
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm" 
                     style="width: 34px; height: 34px; background-color: #164D3A; border: 1.5px solid #D9A441; font-size: 0.95rem;">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div class="d-none d-lg-block text-start me-1">
                    <div class="fw-bold text-dark text-truncate" style="max-width: 150px; font-size: 0.88rem; line-height: 1.2;">
                        {{ $u->name }}
                    </div>
                    <div class="text-muted text-truncate" style="max-width: 150px; font-size: 0.76rem;">
                        {{ $u->username }}
                    </div>
                </div>
                <i class="bi bi-chevron-down text-muted small ms-1"></i>
            </button>

            <!-- Dropdown Items -->
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2" style="min-width: 240px; border-radius: 12px; border: 1px solid #E2E8F0;">
                <li class="px-3 py-2 border-bottom bg-light rounded-top mb-1">
                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $u->name }}</div>
                    <div class="text-muted small">{{ $u->email }}</div>
                    <div class="badge bg-success-subtle text-success mt-1" style="font-size: 0.74rem;">
                        {{ $u->role?->display_name }}
                    </div>
                </li>
                <li>
                    <a class="dropdown-item py-2 px-3 rounded d-flex align-items-center gap-2" href="{{ route('dashboard') }}" style="font-size: 0.9rem;">
                        <i class="bi bi-speedometer2 text-success fs-5"></i>
                        <span>Dashboard Utama</span>
                    </a>
                </li>
                @if($u->isAdmin())
                <li>
                    <a class="dropdown-item py-2 px-3 rounded d-flex align-items-center gap-2" href="{{ route('admin.logs.index') }}" style="font-size: 0.9rem;">
                        <i class="bi bi-shield-check text-primary fs-5"></i>
                        <span>Log Aktivitas Sistem</span>
                    </a>
                </li>
                @endif
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 px-3 rounded d-flex align-items-center gap-2 text-danger fw-semibold" style="font-size: 0.9rem;">
                            <i class="bi bi-box-arrow-right fs-5"></i>
                            <span>Keluar dari Aplikasi</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

