<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIAPZ — Sistem Informasi Arsip Penerima dan Penyaluran Zakat Badan Amil Zakat Nasional (BAZNAS) Kota Gorontalo.">
    <meta name="theme-color" content="#164D3A">
    <title>SIAPZ — BAZNAS Kota Gorontalo</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-baznas-gorontalo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green-900: #0E3527;
            --green-800: #164D3A;
            --green-700: #1E6B52;
            --green-50:  #EEF5F1;

            --gold-700:  #966A17;
            --gold-500:  #C49232;

            --paper:     #F7F6F2;
            --surface:   #FFFFFF;
            --ink-900:   #151A17;
            --ink-700:   #2F3733;
            --ink-500:   #58615C;
            --rule:      #DFDDD5;
            --rule-soft: #ECEAE3;

            --font-serif: 'Source Serif 4', Georgia, 'Times New Roman', serif;
            --font-sans:  'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --max-w: 1120px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.65;
            color: var(--ink-700);
            background-color: var(--paper);
            border-top: 4px solid var(--green-800);
            -webkit-font-smoothing: antialiased;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a {
            color: inherit;
        }

        h1, h2, h3 {
            margin: 0;
            color: var(--ink-900);
        }

        p {
            margin: 0;
        }

        section[id] {
            scroll-margin-top: 84px;
        }

        :focus-visible {
            outline: 3px solid var(--gold-500);
            outline-offset: 2px;
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 16px;
            z-index: 200;
            background: var(--green-800);
            color: #FFFFFF;
            padding: 10px 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 4px;
        }

        .skip-link:focus {
            top: 16px;
        }

        .container {
            width: 100%;
            max-width: var(--max-w);
            margin-inline: auto;
            padding-inline: 24px;
        }

        /* Header / Masthead */
        .masthead {
            background: var(--surface);
            border-bottom: 1px solid var(--rule);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .masthead-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-title {
            display: block;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .brand-sub {
            display: block;
            font-size: 0.8rem;
            color: var(--ink-500);
            line-height: 1.3;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink-700);
            text-decoration: none;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-link:hover {
            color: var(--green-800);
            border-bottom-color: var(--green-800);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 22px;
            border-radius: 6px;
            font-size: 0.93rem;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--green-800);
            border-color: var(--green-800);
            color: #FFFFFF;
        }

        .btn-primary:hover {
            background: var(--green-900);
            border-color: var(--green-900);
        }

        .btn-outline {
            background: transparent;
            border-color: var(--rule);
            color: var(--ink-900);
        }

        .btn-outline:hover {
            border-color: var(--green-800);
            color: var(--green-800);
            background: var(--surface);
        }

        .btn-lg {
            min-height: 50px;
            padding: 0 26px;
            font-size: 0.96rem;
        }

        /* Opening / Hero */
        .intro {
            padding: 64px 0 72px;
            border-bottom: 1px solid var(--rule);
        }

        .intro-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(300px, 0.9fr);
            gap: 56px;
            align-items: start;
        }

        .org-label {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--green-800);
            margin-bottom: 16px;
        }

        .intro-heading {
            font-family: var(--font-serif);
            font-size: clamp(2.1rem, 3.8vw, 3.15rem);
            font-weight: 700;
            line-height: 1.14;
            letter-spacing: -0.02em;
            color: var(--ink-900);
            margin-bottom: 20px;
        }

        .intro-lead {
            font-size: 1.04rem;
            line-height: 1.75;
            color: var(--ink-500);
            max-width: 56ch;
            margin-bottom: 28px;
        }

        .session-note {
            display: inline-block;
            padding: 10px 14px;
            background: var(--green-50);
            border-left: 3px solid var(--green-800);
            font-size: 0.9rem;
            color: var(--green-900);
            margin-bottom: 24px;
        }

        .intro-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }

        /* Official Information Card (Dossier Style) */
        .dossier {
            background: var(--surface);
            border: 1px solid var(--rule);
            border-top: 3px solid var(--green-800);
            border-radius: 6px;
            padding: 28px;
        }

        .dossier-head {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--rule-soft);
        }

        .dossier-head img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .dossier-title {
            font-family: var(--font-serif);
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.25;
        }

        .dossier-sub {
            font-size: 0.84rem;
            color: var(--ink-500);
            margin-top: 2px;
        }

        .spec-list {
            margin: 0;
            padding: 0;
        }

        .spec-row {
            display: grid;
            grid-template-columns: 132px minmax(0, 1fr);
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--rule-soft);
            font-size: 0.9rem;
        }

        .spec-row:last-child {
            border-bottom: 0;
        }

        .spec-row dt {
            color: var(--ink-500);
            font-weight: 500;
        }

        .spec-row dd {
            margin: 0;
            color: var(--ink-900);
            font-weight: 600;
        }

        .dossier-foot {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--rule-soft);
            font-size: 0.84rem;
            color: var(--ink-500);
            line-height: 1.55;
        }

        /* Sections */
        .section {
            padding: 72px 0;
        }

        .section-white {
            background: var(--surface);
            border-bottom: 1px solid var(--rule);
        }

        .section-header {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 32px;
            align-items: end;
            padding-bottom: 28px;
            border-bottom: 2px solid var(--ink-900);
            margin-bottom: 8px;
        }

        .section-kicker {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gold-700);
            margin-bottom: 8px;
        }

        .section-title {
            font-family: var(--font-serif);
            font-size: clamp(1.6rem, 2.6vw, 2.15rem);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.015em;
        }

        .section-note {
            font-size: 0.96rem;
            color: var(--ink-500);
            line-height: 1.65;
        }

        /* Editorial Directory for 4 Bidang */
        .directory-row {
            display: grid;
            grid-template-columns: 160px minmax(0, 1fr) minmax(0, 1.15fr);
            gap: 32px;
            padding: 28px 0;
            border-bottom: 1px solid var(--rule);
            align-items: start;
        }

        .directory-row:last-child {
            border-bottom: 0;
        }

        .dir-code {
            font-family: var(--font-serif);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--green-800);
        }

        .dir-tag {
            display: block;
            font-family: var(--font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink-500);
            margin-top: 2px;
        }

        .dir-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ink-900);
            margin-bottom: 6px;
        }

        .dir-desc {
            font-size: 0.93rem;
            color: var(--ink-500);
            line-height: 1.65;
        }

        .dir-modules {
            margin: 0;
            padding-left: 18px;
            display: grid;
            gap: 6px;
            font-size: 0.93rem;
            color: var(--ink-700);
        }

        .dir-modules li::marker {
            color: var(--gold-700);
        }

        /* Governance & Role Authority Table */
        .gov-layout {
            display: grid;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.35fr);
            gap: 56px;
            align-items: start;
        }

        .gov-list {
            margin: 24px 0 0;
            padding: 0;
            list-style: none;
        }

        .gov-list li {
            padding: 16px 0;
            border-top: 1px solid var(--rule);
        }

        .gov-list li:last-child {
            border-bottom: 1px solid var(--rule);
        }

        .gov-list strong {
            display: block;
            font-size: 0.96rem;
            color: var(--ink-900);
            margin-bottom: 4px;
        }

        .gov-list span {
            font-size: 0.92rem;
            color: var(--ink-500);
            line-height: 1.6;
        }

        .table-card {
            background: var(--surface);
            border: 1px solid var(--rule);
            border-radius: 6px;
            overflow-x: auto;
        }

        .role-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        .role-table caption {
            text-align: left;
            padding: 18px 20px 14px;
            font-family: var(--font-serif);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--ink-900);
            border-bottom: 1px solid var(--rule);
        }

        .role-table th {
            padding: 12px 20px;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ink-500);
            background: #FAFAF8;
            border-bottom: 1px solid var(--rule);
        }

        .role-table td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--rule-soft);
            vertical-align: top;
            line-height: 1.55;
        }

        .role-table tr:last-child td {
            border-bottom: 0;
        }

        .role-unit {
            font-weight: 700;
            color: var(--green-800);
            white-space: nowrap;
        }

        .role-names {
            color: var(--ink-900);
            font-weight: 600;
        }

        .role-scope {
            color: var(--ink-500);
        }

        /* Footer */
        .footer {
            background: var(--green-800);
            color: #DCE9E2;
            padding: 36px 0;
            border-top: 3px solid var(--gold-500);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .footer-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            background: #FFFFFF;
            border-radius: 50%;
            padding: 3px;
        }

        .footer-org {
            font-weight: 700;
            color: #FFFFFF;
            font-size: 0.96rem;
        }

        .footer-sub {
            font-size: 0.84rem;
            color: #C5DBD0;
        }

        .footer-right {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 0.88rem;
        }

        .footer-right a {
            color: #FFFFFF;
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-color: rgba(255, 255, 255, 0.45);
        }

        .footer-right a:hover {
            text-decoration-color: var(--gold-500);
        }

        /* Responsive */
        @media (max-width: 960px) {
            .intro-grid,
            .section-header,
            .directory-row,
            .gov-layout {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .directory-row {
                gap: 12px;
            }
            .intro {
                padding: 44px 0 52px;
            }
            .section {
                padding: 52px 0;
            }
        }

        @media (max-width: 680px) {
            .nav-link {
                display: none;
            }
            .brand-sub {
                display: none;
            }
            .container {
                padding-inline: 18px;
            }
            .dossier {
                padding: 22px 20px;
            }
            .spec-row {
                grid-template-columns: 1fr;
                gap: 2px;
            }
            .intro-actions .btn {
                width: 100%;
            }
            .role-table th,
            .role-table td {
                padding: 12px 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            * {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

    <header class="masthead">
        <div class="container masthead-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo-baznas-gorontalo.png') }}"
                     alt="Logo BAZNAS Kota Gorontalo"
                     width="44"
                     height="44"
                     onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                <span>
                    <span class="brand-title">SIAPZ &mdash; BAZNAS Kota Gorontalo</span>
                    <span class="brand-sub">Sistem Informasi Arsip Penerima dan Penyaluran Zakat</span>
                </span>
            </a>

            <nav class="nav" aria-label="Navigasi Utama">
                <a href="#bidang" class="nav-link">Ruang Lingkup</a>
                <a href="#kewenangan" class="nav-link">Hak Akses</a>
                @if($workspaceUrl && $activeUser)
                    <a href="{{ $workspaceUrl }}" class="btn btn-primary">Buka Ruang Kerja</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                @endif
            </nav>
        </div>
    </header>

    <main id="konten-utama">
        <section class="intro" aria-labelledby="judul-utama">
            <div class="container">
                <div class="intro-grid">
                    <div>
                        <p class="org-label">Badan Amil Zakat Nasional Kota Gorontalo</p>
                        <h1 id="judul-utama" class="intro-heading">
                            Sistem Informasi Arsip Penerima dan Penyaluran Zakat
                        </h1>
                        <p class="intro-lead">
                            {{ $heroDescription }}
                        </p>

                        @if($workspaceUrl && $activeUser)
                            <div class="session-note">
                                Anda sedang masuk sebagai <strong>{{ $activeUser->name }}</strong> ({{ $activeUser->role?->display_name ?? 'Amil' }}).
                            </div>
                        @endif

                        <div class="intro-actions">
                            @if($workspaceUrl && $activeUser)
                                <a href="{{ $workspaceUrl }}" class="btn btn-primary btn-lg">Lanjut ke Ruang Kerja</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Masuk ke SIAPZ</a>
                            @endif
                            <a href="#bidang" class="btn btn-outline btn-lg">Daftar Bidang Arsip</a>
                        </div>
                    </div>

                    <aside class="dossier" aria-label="Informasi Ringkas Portal SIAPZ">
                        <div class="dossier-head">
                            <img src="{{ asset('images/logo-baznas-gorontalo.png') }}"
                                 alt="Lambang BAZNAS Kota Gorontalo"
                                 width="58"
                                 height="58"
                                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                            <div>
                                <div class="dossier-title">Portal Arsip Internal</div>
                                <div class="dossier-sub">baznaskotagto.my.id</div>
                            </div>
                        </div>

                        <dl class="spec-list">
                            <div class="spec-row">
                                <dt>Cakupan</dt>
                                <dd>Bidang I, II, III, dan IV</dd>
                            </div>
                            <div class="spec-row">
                                <dt>Standar Laporan</dt>
                                <dd>PSAK 109 (8 Asnaf &amp; 5 Program)</dd>
                            </div>
                            <div class="spec-row">
                                <dt>Keluaran Berkas</dt>
                                <dd>Excel (.xlsx), SPJ Word (.docx), PDF</dd>
                            </div>
                            <div class="spec-row">
                                <dt>Otorisasi</dt>
                                <dd>12 Peran Jabatan BAZNAS</dd>
                            </div>
                            <div class="spec-row">
                                <dt>Zona Waktu</dt>
                                <dd>WITA (UTC+8)</dd>
                            </div>
                        </dl>

                        <p class="dossier-foot">
                            Akses dibatasi bagi pimpinan, wakil ketua, pelaksana bidang, dan administrator resmi BAZNAS Kota Gorontalo.
                        </p>
                    </aside>
                </div>
            </div>
        </section>

        <section id="bidang" class="section section-white" aria-labelledby="judul-bidang">
            <div class="container">
                <div class="section-header">
                    <div>
                        <p class="section-kicker">Ruang Lingkup Pengarsipan</p>
                        <h2 id="judul-bidang" class="section-title">Empat Bidang Layanan BAZNAS Kota Gorontalo</h2>
                    </div>
                    <p class="section-note">
                        Seluruh pencatatan difokuskan pada arsip penerimaan, penyaluran mustahik yang telah selesai terlaksana, pelaporan keuangan, serta tata usaha persuratan.
                    </p>
                </div>

                <div>
                    <article class="directory-row">
                        <div>
                            <div class="dir-code">Bidang I</div>
                            <span class="dir-tag">Pengumpulan</span>
                        </div>
                        <div>
                            <h3 class="dir-name">Penerimaan ZIS &amp; Basis Data Muzaki</h3>
                            <p class="dir-desc">Dokumentasi penerimaan dana zakat, infak, dan sedekah beserta bukti setor, kuitansi, serta rencana target pengumpulan.</p>
                        </div>
                        <ul class="dir-modules">
                            <li>Penerimaan Zakat Maal, Infak/Sedekah, dan Infak Terikat</li>
                            <li>Rekap Potongan Gaji OPD &amp; Zakat Fitrah (uang dan beras)</li>
                            <li>Basis Data Muzaki, Konfirmasi Kuitansi &amp; Pelaporan Pengumpulan</li>
                        </ul>
                    </article>

                    <article class="directory-row">
                        <div>
                            <div class="dir-code">Bidang II</div>
                            <span class="dir-tag">Penyaluran</span>
                        </div>
                        <div>
                            <h3 class="dir-name">Pendistribusian, Pendayagunaan &amp; SPJ</h3>
                            <p class="dir-desc">Pengarsipan bantuan konsumtif dan program pemberdayaan produktif mustahik lengkap dengan foto dokumentasi dan SPJ.</p>
                        </div>
                        <ul class="dir-modules">
                            <li>Pendistribusian: Bencana, Paket Logistik, RLHB, Dakwah &amp; Kesehatan</li>
                            <li>Pendayagunaan: Z-Mart, Z-Chicken, ZCD, Santripreneur, Beasiswa &amp; Stunting</li>
                            <li>Basis Data Mustahik, Berkas Program &amp; Pembuatan Arsip SPJ (.docx)</li>
                        </ul>
                    </article>

                    <article class="directory-row">
                        <div>
                            <div class="dir-code">Bidang III</div>
                            <span class="dir-tag">Keuangan</span>
                        </div>
                        <div>
                            <h3 class="dir-name">RKAT, Kas Amil &amp; Pelaporan PSAK 109</h3>
                            <p class="dir-desc">Konsolidasi realisasi pengumpulan dan penyaluran terhadap target RKAT tahunan serta penyusunan laporan keuangan resmi.</p>
                        </div>
                        <ul class="dir-modules">
                            <li>Target &amp; Realisasi RKAT serta Buku Pembantu Infak Terikat</li>
                            <li>Rekap 8 Asnaf &amp; 5 Program (Gorontalo Peduli, Sehat, Cerdas, Makmur, Taqwa)</li>
                            <li>Pengelolaan Kas &amp; Bank Amil serta Laporan Komprehensif PSAK 109</li>
                        </ul>
                    </article>

                    <article class="directory-row">
                        <div>
                            <div class="dir-code">Bidang IV</div>
                            <span class="dir-tag">Administrasi</span>
                        </div>
                        <div>
                            <h3 class="dir-name">Persuratan Dinas, Disposisi &amp; Dokumen Umum</h3>
                            <p class="dir-desc">Penatausahaan agenda surat menyurat, tindak lanjut disposisi pimpinan, dan penyimpanan dokumen resmi lembaga.</p>
                        </div>
                        <ul class="dir-modules">
                            <li>Agenda Surat Masuk dan Surat Keluar beserta pindaian berkas</li>
                            <li>Lembar Disposisi Pimpinan terhubung ke bidang pelaksana</li>
                            <li>Arsip Dokumen Administrasi Umum, SK, SOP, dan Berita Acara</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section id="kewenangan" class="section" aria-labelledby="judul-kewenangan">
            <div class="container">
                <div class="gov-layout">
                    <div>
                        <p class="section-kicker">Tata Kelola &amp; Keamanan</p>
                        <h2 id="judul-kewenangan" class="section-title">Prinsip Pengelolaan Arsip</h2>
                        <ul class="gov-list">
                            <li>
                                <strong>Penyimpanan Berkas Privat</strong>
                                <span>Bukti kuitansi, foto penyaluran, SPJ, dan pindaian surat disimpan terpisah dari direktori publik dan hanya dapat diunduh melalui sesi terautentikasi.</span>
                            </li>
                            <li>
                                <strong>Keterhubungan Data Antar Bidang</strong>
                                <span>Data pengumpulan Bidang I dan penyaluran selesai Bidang II langsung terbaca pada rekapitulasi keuangan Bidang III tanpa pencatatan ulang.</span>
                            </li>
                            <li>
                                <strong>Pencatatan Log Aktivitas</strong>
                                <span>Setiap penambahan, perubahan, penghapusan, dan ekspor data tercatat otomatis beserta identitas pengguna dan waktu kejadian.</span>
                            </li>
                            <li>
                                <strong>Pendaftaran Akun Tertutup</strong>
                                <span>Portal ini tidak menyediakan registrasi publik. Penerbitan akun amil dan pengaturan ulang kata sandi dilakukan oleh Administrator SIAPZ.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="table-card">
                        <table class="role-table">
                            <caption>Matriks Jabatan dan Hak Akses (12 Peran)</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Unit</th>
                                    <th scope="col">Jabatan</th>
                                    <th scope="col">Kewenangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="role-unit">Pimpinan &amp; Admin</td>
                                    <td class="role-names">Admin Sistem, Ketua BAZNAS</td>
                                    <td class="role-scope">Ketua memantau seluruh bidang (I&ndash;IV) dan laporan; Admin mengelola pengguna, kategori master, serta pengaturan sistem.</td>
                                </tr>
                                <tr>
                                    <td class="role-unit">Bidang I</td>
                                    <td class="role-names">Wakil Ketua I, Pelaksana Pengumpulan, Pelaksana Pelaporan &amp; Perencanaan</td>
                                    <td class="role-scope">Pelaksana mengelola penerimaan ZIS, OPD, fitrah, muzaki, dan perencanaan; Wakil Ketua I memantau arsip Bidang I.</td>
                                </tr>
                                <tr>
                                    <td class="role-unit">Bidang II</td>
                                    <td class="role-names">Wakil Ketua II, Pelaksana Pendistribusian, Pelaksana Pendayagunaan</td>
                                    <td class="role-scope">Pelaksana mengelola penyaluran mustahik, berkas program, dan SPJ Word; Wakil Ketua II memantau penyaluran dan disposisi terkait.</td>
                                </tr>
                                <tr>
                                    <td class="role-unit">Bidang III</td>
                                    <td class="role-names">Wakil Ketua III, Pelaksana Keuangan, Pelaksana Pelaporan Keuangan</td>
                                    <td class="role-scope">Mengelola RKAT, kas/bank amil, dan laporan PSAK 109 dengan akses baca lintas Bidang I, Bidang II, dan Arsip SPJ.</td>
                                </tr>
                                <tr>
                                    <td class="role-unit">Bidang IV</td>
                                    <td class="role-names">Pelaksana Administrasi Bidang 4</td>
                                    <td class="role-scope">Mengelola agenda surat masuk, surat keluar, lembar disposisi pimpinan, dan arsip dokumen administrasi lembaga.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <img src="{{ asset('images/logo-baznas-gorontalo.png') }}"
                     alt="Logo BAZNAS Kota Gorontalo"
                     width="40"
                     height="40"
                     onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                <div>
                    <div class="footer-org">Badan Amil Zakat Nasional (BAZNAS) Kota Gorontalo</div>
                    <div class="footer-sub">Sistem Informasi Arsip Penerima dan Penyaluran Zakat (SIAPZ)</div>
                </div>
            </div>

            <div class="footer-right">
                <a href="{{ ($workspaceUrl && $activeUser) ? $workspaceUrl : route('login') }}">
                    {{ ($workspaceUrl && $activeUser) ? 'Buka Ruang Kerja' : 'Masuk Sistem' }}
                </a>
                <span>&copy; {{ date('Y') }} BAZNAS Kota Gorontalo</span>
            </div>
        </div>
    </footer>
</body>
</html>
