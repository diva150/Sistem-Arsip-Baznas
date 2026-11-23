<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat)</title>

    <!-- Google Fonts: Plus Jakarta Sans (Sangat jelas dan nyaman dibaca untuk usia 30-60+ tahun) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom SIMBAZ Theme Variables (Warna Solid Harmonis, Tanpa Gradient) -->
    <style>
        :root {
            /* Identitas Warna Solid BAZNAS */
            --baznas-dark-green: #164D3A;   /* Hijau Tua Utama BAZNAS */
            --baznas-green: #1E6B52;        /* Hijau Medium Harmonis */
            --baznas-green-light: #EAF5F0;  /* Hijau Lembut / Background Elemen */
            --baznas-green-border: #C8E6D8; /* Border Hijau Halus */
            --baznas-gold: #D9A441;         /* Kuning Emas BAZNAS */
            --baznas-gold-dark: #B38226;    /* Emas Gelap untuk Teks/Border */
            --baznas-gold-light: #FEF8EC;   /* Emas Lembut */
            --baznas-bg: #F4F6F5;           /* Latar Belakang Bersih & Teduh */
            --baznas-card-bg: #FFFFFF;     /* Kartu Putih Bersih */
            
            /* Tipografi Berkontras Tinggi untuk Keterbacaan Optimal (Usia 40+) */
            --text-heading: #0F172A;        /* Hitam Pekat Slate 900 */
            --text-body: #1E293B;           /* Teks Utama Slate 800 */
            --text-muted: #52637A;          /* Teks Penjelas Berkontras Aman */
            --border-color: #E2E8F0;        /* Garis Batas Rapi */
            
            /* Dimensi */
            --sidebar-width: 280px;
        }

        /* Reset & Tipografi */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            background-color: var(--baznas-bg);
            color: var(--text-body);
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text-heading);
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        /* ========================================================
           LAYOUT UTAMA: Bebas Overflow & Auto-Fit Responsif
           ======================================================== */
        #wrapper {
            width: 100%;
            max-width: 100vw;
            min-height: 100vh;
            position: relative;
            box-sizing: border-box;
            display: block;
        }

        #wrapper.sidebar-collapsed #sidebar-wrapper {
            transform: translateX(-100%);
        }

        #wrapper.sidebar-collapsed #page-content-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        #page-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            max-width: calc(100% - var(--sidebar-width));
            min-width: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--baznas-bg);
            box-sizing: border-box;
            transition: margin-left 0.25s ease-in-out, width 0.25s ease-in-out, max-width 0.25s ease-in-out;
        }

        #page-content-wrapper main {
            flex: 1 1 auto;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box;
        }

        /* Netralkan negative margin Bootstrap .row pada container-fluid px-0 / p-0 agar tidak offscreen */
        .container-fluid.px-0 > .row,
        .container-fluid.p-0 > .row,
        .card-body > .row {
            margin-left: 0;
            margin-right: 0;
        }

        /* ========================================================
           SIDEBAR STABLE (Tanpa Hover Collapse, Sangat Ramah Usia 40+)
           ======================================================== */
        #sidebar-wrapper {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--baznas-dark-green);
            color: #FFFFFF;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.08);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease-in-out;
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.25rem 1.25rem 1rem;
            background-color: var(--baznas-dark-green);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-logo-circle {
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 100px;
            background-color: #FFFFFF;
            padding: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
        }

        .brand-logo-circle img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .sidebar-brand-title {
            color: #FFFFFF;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .sidebar-brand-subtitle {
            color: var(--baznas-gold);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sidebar-role-badge {
            background-color: #0E3628;
            border: 1px solid rgba(217, 164, 65, 0.35);
            color: #FEF8EC;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.45rem 0.75rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        /* Sidebar Navigation Items */
        .sidebar-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--baznas-gold);
            font-weight: 800;
            padding: 1rem 1.25rem 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        #sidebar-wrapper .nav-link {
            color: rgba(255, 255, 255, 0.88);
            padding: 0.65rem 1rem;
            font-size: 0.93rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-radius: 8px;
            margin: 0.15rem 0.75rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
            min-height: 42px;
        }

        #sidebar-wrapper .nav-link i {
            font-size: 1.15rem;
            width: 24px;
            text-align: center;
            color: rgba(255, 255, 255, 0.75);
            flex-shrink: 0;
        }

        #sidebar-wrapper .nav-link:hover {
            color: #FFFFFF;
            background-color: var(--baznas-green);
        }

        #sidebar-wrapper .nav-link:hover i {
            color: #FFFFFF;
        }

        #sidebar-wrapper .nav-link.active {
            color: #FFFFFF;
            background-color: var(--baznas-green);
            font-weight: 700;
            border-left: 4px solid var(--baznas-gold);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        #sidebar-wrapper .nav-link.active i {
            color: var(--baznas-gold);
        }

        /* Sidebar Control Buttons (Icon Only, Tanpa Teks) */
        .sidebar-icon-btn {
            flex: 1;
            max-width: 105px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            color: #FFFFFF;
            transition: all 0.2s ease;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }

        .sidebar-icon-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.35);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .sidebar-icon-btn:active {
            transform: translateY(0);
        }

        /* Sidebar Footer */
        .sidebar-user-footer {
            padding: 0.9rem 1rem;
            background-color: #0E3628;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* Topbar */
        .topbar {
            min-height: 70px;
            height: auto;
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            gap: 1rem;
        }

        /* ========================================================
           KOMPONEN KARTU, PETUNJUK (HINT), TABEL & FORMULIR
           ======================================================== */
        .card, .card-custom {
            background-color: var(--baznas-card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.25rem;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .card-body {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .card-header {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.25rem;
            font-weight: 700;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        /* Header Card Solid (Pengganti Gradient) */
        .page-header-card {
            background-color: var(--baznas-dark-green);
            color: #FFFFFF;
            border-radius: 12px;
            border: none;
            padding: 1.5rem 1.75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(22, 77, 58, 0.15);
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        .page-header-card h3, .page-header-card h4, .page-header-card h5 {
            color: #FFFFFF;
            font-weight: 800;
        }

        /* Hint Box (Petunjuk Singkat Penggunaan untuk Usia 40+) */
        .hint-box {
            background-color: #FEF8EC;
            border: 1px solid #F6D798;
            border-left: 4px solid var(--baznas-gold);
            border-radius: 8px;
            padding: 0.85rem 1.15rem;
            margin-bottom: 1.25rem;
            color: #6B4A0E;
            font-size: 0.92rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .hint-box i {
            font-size: 1.2rem;
            color: var(--baznas-gold-dark);
            margin-top: 1px;
            flex-shrink: 0;
        }

        .hint-box-green {
            background-color: var(--baznas-green-light);
            border: 1px solid var(--baznas-green-border);
            border-left: 4px solid var(--baznas-dark-green);
            color: #124030;
        }

        .hint-box-green i {
            color: var(--baznas-dark-green);
        }

        /* Form Controls Ramah Pengguna */
        .form-label {
            font-weight: 600;
            color: var(--text-heading);
            font-size: 0.93rem;
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            font-size: 0.95rem;
            min-height: 44px;
            padding: 0.55rem 0.9rem;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            color: var(--text-body);
            background-color: #FFFFFF;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--baznas-green);
            box-shadow: 0 0 0 3px rgba(30, 107, 82, 0.18);
            outline: none;
        }

        .form-text {
            color: var(--text-muted);
            font-size: 0.83rem;
            margin-top: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* ========================================================
           TABEL GLOBAL SIMBAZ - Konsisten, Rapi & Mudah Dibaca
           Header: Hijau Tua #14532D + Teks Putih | Zebra #F3F8F4
           ======================================================== */
        .table {
            color: var(--text-body);
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* Wrapper horizontal scroll untuk tabel lebar */
        .table-scroll-wrapper,
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 0 0 10px 10px;
        }

        /* Header Tabel: Hijau Tua + Teks Putih */
        .table thead th {
            background-color: #14532D !important;
            color: #FFFFFF !important;
            font-weight: 700;
            font-size: 0.83rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.9rem 1rem;
            border-bottom: 2px solid #0F3D22 !important;
            border-top: none !important;
            white-space: nowrap;
            vertical-align: middle;
        }

        /* Sticky header saat scroll vertikal */
        .table-sticky-head thead th {
            position: sticky;
            top: 0;
            z-index: 3;
        }

        /* Baris Tubuh Tabel */
        .table tbody td {
            padding: 0.82rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #E2E8F0 !important;
            font-size: 0.925rem;
            color: #1E293B;
        }

        /* Zebra Rows: baris genap lebih terang */
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: #FFFFFF;
        }
        .table-striped > tbody > tr:nth-of-type(even) > * {
            background-color: #F3F8F4 !important;
        }

        /* Hover effect */
        .table-hover > tbody > tr:hover > * {
            background-color: #E8F4EC !important;
            transition: background-color 0.1s ease;
        }

        /* Baris Total / Footer: Bold + Latar Hijau Muda */
        .table tfoot tr,
        .table tbody tr.row-total,
        .table tfoot tr td,
        .table tfoot tr th {
            background-color: #EAF5F0 !important;
            font-weight: 700 !important;
            color: #0F3D22 !important;
            border-top: 2px solid #C8E6D8 !important;
        }

        /* Angka rata kanan (tambahkan class text-end ke td) */
        .table td.text-end,
        .table th.text-end { text-align: right !important; }
        .table td.text-center,
        .table th.text-center { text-align: center !important; }

        /* ========================================================
           BADGE STATUS GLOBAL
           ======================================================== */
        .badge-selesai, .status-selesai {
            background-color: #D1FAE5 !important;
            color: #065F46 !important;
            border: 1px solid #6EE7B7 !important;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }
        .badge-menunggu, .badge-proses, .badge-masuk, .status-menunggu, .status-proses {
            background-color: #FEF3C7 !important;
            color: #92400E !important;
            border: 1px solid #FCD34D !important;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }
        .badge-ditolak, .badge-gagal, .status-ditolak {
            background-color: #FEE2E2 !important;
            color: #991B1B !important;
            border: 1px solid #FCA5A5 !important;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }
        .badge-info-custom {
            background-color: #EFF6FF !important;
            color: #1D4ED8 !important;
            border: 1px solid #93C5FD !important;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.35em 0.7em;
            border-radius: 6px;
        }

        /* Tombol-tombol Ramah Usia 40+ (Ukuran pas, mudah diklik, jelas fungsinya) */
        .btn {
            font-size: 0.92rem;
            font-weight: 600;
            border-radius: 8px;
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.5rem 1.15rem;
            transition: all 0.15s ease;
        }

        .btn-sm {
            min-height: 34px;
            font-size: 0.84rem;
            padding: 0.35rem 0.75rem;
        }

        .btn-baznas {
            background-color: var(--baznas-green);
            color: #FFFFFF !important;
            border: 1px solid var(--baznas-green);
        }

        .btn-baznas:hover {
            background-color: var(--baznas-dark-green);
            border-color: var(--baznas-dark-green);
            color: #FFFFFF !important;
        }

        .btn-baznas-dark {
            background-color: var(--baznas-dark-green);
            color: #FFFFFF !important;
            border: 1px solid var(--baznas-dark-green);
        }

        .btn-baznas-dark:hover {
            background-color: #0E3628;
            border-color: #0E3628;
            color: #FFFFFF !important;
        }

        .btn-gold {
            background-color: var(--baznas-gold);
            color: #164D3A !important;
            font-weight: 700;
            border: 1px solid var(--baznas-gold);
        }

        .btn-gold:hover {
            background-color: var(--baznas-gold-dark);
            border-color: var(--baznas-gold-dark);
            color: #FFFFFF !important;
        }

        /* Badge Status Jelas & Tegas */
        .badge {
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.4em 0.75em;
            border-radius: 6px;
            letter-spacing: 0.2px;
        }

        .badge-baznas {
            background-color: var(--baznas-green-light);
            color: var(--baznas-dark-green);
            border: 1px solid var(--baznas-green-border);
        }

        .badge-gold {
            background-color: var(--baznas-gold-light);
            color: var(--baznas-gold-dark);
            border: 1px solid #F6D798;
        }

        /* Mobile Responsive */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                transform: translateX(-100%);
            }
            #sidebar-wrapper.show {
                transform: translateX(0);
            }
            #page-content-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(15, 23, 42, 0.5);
                z-index: 1040;
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .topbar {
                padding: 0 1rem;
            }
            /* Tabel pada mobile: scroll horizontal */
            .table-responsive, .table-scroll-wrapper {
                border: 1px solid var(--border-color);
                border-radius: 8px;
            }
        }

        @media (max-width: 575.98px) {
            #page-content-wrapper main {
                padding: 0.85rem 0.65rem !important;
            }
            .page-header-card {
                padding: 1rem 0.85rem !important;
            }
            .topbar {
                padding: 0.5rem 0.75rem;
                min-height: 58px;
                height: auto;
            }
        }

        /* Responsif pada tablet & desktop kecil */
        @media (max-width: 1199.98px) {
            .page-header-card .row > div { margin-bottom: 0.75rem; }
        }

        /* Kartu statistik responsif */
        .stat-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(22, 77, 58, 0.12) !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar Backdrop on Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar Navigation -->
        @include('layouts.sidebar')

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar Navigation -->
            @include('layouts.topbar')

            <!-- Main Content Area -->
            <main class="flex-grow-1 p-3 p-md-4">
                {{-- Flash Message Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="background-color: #EAF5F0; color: #124030; border-left: 4px solid #1E6B52 !important;">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-success"></i>
                        <div class="flex-grow-1">
                            <strong>Berhasil:</strong> {{ session('success') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="background-color: #FDF2F2; color: #9B1C1C; border-left: 4px solid #E02424 !important;">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4 text-danger"></i>
                        <div class="flex-grow-1">
                            <strong>Perhatian:</strong> {{ session('error') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="background-color: #EBF5FF; color: #1E429F; border-left: 4px solid #3F83F8 !important;">
                        <i class="bi bi-info-circle-fill me-3 fs-4 text-primary"></i>
                        <div class="flex-grow-1">
                            <strong>Informasi:</strong> {{ session('info') }}
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer Resmi -->
            <footer class="bg-white border-top py-3 px-4 text-muted" style="font-size: 0.88rem;">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <div>
                        &copy; {{ date('Y') }} <strong>SIAPZ</strong> &bull; Sistem Informasi Arsip Penerima dan Penyaluran Zakat
                    </div>
                    <div>
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-shield-check text-success me-1"></i>Sistem Pengarsipan Kegiatan Tuntas
                        </span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/table-bulk.js') }}"></script>
    <script>
        const wrapper = document.getElementById('wrapper');
        const sidebarWrapper = document.getElementById('sidebar-wrapper');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const desktopSidebarToggle = document.getElementById('desktopSidebarToggle');
        const btnCollapseSidebar = document.getElementById('btnCollapseSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        // Mobile drawer toggle
        function toggleMobileSidebar() {
            sidebarWrapper?.classList.toggle('show');
            sidebarBackdrop?.classList.toggle('show');
        }

        sidebarToggle?.addEventListener('click', toggleMobileSidebar);
        sidebarBackdrop?.addEventListener('click', toggleMobileSidebar);

        // Desktop collapse toggle function (Icon Only, Tanpa Kata-Kata)
        function setSidebarCollapsed(collapsed) {
            if (collapsed) {
                wrapper?.classList.add('sidebar-collapsed');
                localStorage.setItem('siapz_sidebar_collapsed', 'true');
                if (desktopSidebarToggle) {
                    desktopSidebarToggle.innerHTML = '<i class="bi bi-layout-sidebar text-success fs-5"></i>';
                    desktopSidebarToggle.setAttribute('title', 'Tampilkan Menu Sidebar');
                }
            } else {
                wrapper?.classList.remove('sidebar-collapsed');
                localStorage.setItem('siapz_sidebar_collapsed', 'false');
                if (desktopSidebarToggle) {
                    desktopSidebarToggle.innerHTML = '<i class="bi bi-layout-sidebar-inset text-success fs-5"></i>';
                    desktopSidebarToggle.setAttribute('title', 'Ciutkan Menu Sidebar agar Halaman Penuh');
                }
            }
        }

        // Restore saved sidebar collapsed state on desktop
        if (window.innerWidth >= 992 && localStorage.getItem('siapz_sidebar_collapsed') === 'true') {
            setSidebarCollapsed(true);
        }

        desktopSidebarToggle?.addEventListener('click', function() {
            const isCurrentlyCollapsed = wrapper?.classList.contains('sidebar-collapsed');
            setSidebarCollapsed(!isCurrentlyCollapsed);
        });

        btnCollapseSidebar?.addEventListener('click', function() {
            setSidebarCollapsed(true);
        });
    </script>
    @stack('scripts')
</body>
</html>


