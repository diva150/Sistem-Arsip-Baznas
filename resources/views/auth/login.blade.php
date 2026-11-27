<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat)</title>

    <!-- Google Fonts: Plus Jakarta Sans (Tipografi Jelas & Nyaman untuk Usia 40+) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --baznas-dark-green: #164D3A;
            --baznas-green: #1E6B52;
            --baznas-green-light: #EAF5F0;
            --baznas-gold: #D9A441;
            --baznas-gold-dark: #B38226;
            --text-heading: #0F172A;
            --text-body: #1E293B;
            --text-muted: #52637A;
            --border-color: #E2E8F0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            background-color: var(--baznas-dark-green); /* Warna Solid BAZNAS, Tanpa Gradient */
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
        }

        .login-card {
            background-color: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 1020px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .login-banner {
            background-color: var(--baznas-dark-green); /* Warna Solid, Tanpa Gradient */
            color: #FFFFFF;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-logo-circle {
            width: 90px;
            height: 90px;
            flex: 0 0 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 100px;
            background-color: #FFFFFF;
            padding: 7px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
        }

        .brand-logo-circle img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        .brand-name {
            color: #FFFFFF;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .brand-subtitle {
            color: var(--baznas-gold);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 0.4rem;
        }

        .form-control {
            font-size: 1rem;
            min-height: 48px;
            border: 1.5px solid #CBD5E1;
            border-radius: 8px;
            padding: 0.65rem 1rem;
            color: var(--text-body);
        }

        .form-control:focus {
            border-color: var(--baznas-green);
            box-shadow: 0 0 0 3px rgba(30, 107, 82, 0.2);
            outline: none;
        }

        .input-group-text {
            background-color: #F8FAF9;
            border: 1.5px solid #CBD5E1;
            color: var(--text-muted);
            font-size: 1.15rem;
            padding-inline: 1rem;
        }

        .btn-baznas {
            background-color: var(--baznas-dark-green);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1rem;
            min-height: 48px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background-color 0.15s ease;
        }

        .btn-baznas:hover {
            background-color: #0E3628;
            color: #FFFFFF;
        }

        .hint-box {
            background-color: #FEF8EC;
            border: 1px solid #F6D798;
            border-left: 4px solid var(--baznas-gold);
            border-radius: 8px;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            color: #6B4A0E;
            margin-bottom: 1.25rem;
        }

        .role-button {
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.4rem 0.65rem;
            border-radius: 6px;
            background-color: #F8FAF9;
            color: var(--text-body);
            border: 1px solid #CBD5E1;
            cursor: pointer;
            transition: all 0.15s ease;
            text-align: left;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .role-button:hover {
            background-color: var(--baznas-green-light);
            border-color: var(--baznas-green);
            color: var(--baznas-dark-green);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="row g-0">
            <!-- Left Info Panel (Solid Hijau BAZNAS) -->
            <div class="col-lg-5 login-banner d-none d-lg-flex">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="brand-logo-circle">
                            <img src="{{ asset('images/logo-baznas-gorontalo.png') }}" alt="Logo BAZNAS Kota Gorontalo" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                        </span>
                        <div>
                            <div class="brand-name">SIAPZ</div>
                            <div class="brand-subtitle">Sistem Informasi Arsip Penerima dan Penyaluran Zakat</div>
                        </div>
                    </div>

                    <h4 class="fw-bold mb-3 text-white" style="line-height: 1.35; letter-spacing: -0.3px;">
                        Sistem Informasi Manajemen Arsip Kegiatan Tuntas
                    </h4>
                    <p class="text-white-50 mb-4" style="font-size: 0.94rem; line-height: 1.6;">
                        Portal digital resmi untuk mendokumentasikan arsip penerimaan pengumpulan (Bidang 1), penyaluran bantuan mustahik (Bidang 2), laporan keuangan & RKAT (Bidang 3), serta tata kelola persuratan dinas (Bidang 4).
                    </p>

                    <div class="p-3 rounded-3" style="background-color: #0E3628; border: 1px solid rgba(217, 164, 65, 0.3);">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-shield-check text-warning fs-5"></i>
                            <span class="text-white fw-bold small">Keamanan Hak Akses Terjamin</span>
                        </div>
                        <small class="text-white-50 d-block" style="font-size: 0.82rem; line-height: 1.5;">
                            Setiap pejabat dan pelaksana memiliki akun mandiri dengan kewenangan yang disesuaikan secara otomatis.
                        </small>
                    </div>
                </div>

                <div class="border-top border-white-10 pt-3 mt-4 text-white-50 small">
                    &copy; {{ date('Y') }} Badan Amil Zakat Nasional Kota Gorontalo
                </div>
            </div>

            <!-- Right Login Form Panel -->
            <div class="col-lg-7 p-4 p-md-5">
                <div class="text-center text-lg-start mb-4">
                    <div class="d-flex d-lg-none align-items-center gap-3 mb-3 justify-content-center">
                        <span class="brand-logo-circle">
                            <img src="{{ asset('images/logo-baznas-gorontalo.png') }}" alt="Logo BAZNAS Kota Gorontalo" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                        </span>
                        <div class="text-start">
                            <div class="brand-name text-dark" style="color: var(--baznas-dark-green) !important;">SIAPZ</div>
                            <div class="brand-subtitle">Sistem Informasi Arsip Penerima dan Penyaluran Zakat</div>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: var(--baznas-dark-green); letter-spacing: -0.5px;">
                        Masuk ke Akun Anda
                    </h3>
                    <p class="text-muted" style="font-size: 0.94rem;">
                        Masukkan Nama Pengguna (Username) dan Kata Sandi untuk mengakses sistem pengarsipan.
                    </p>
                </div>

                <!-- Hint Box Penggunaan -->
                @auth
                    <div class="alert alert-success border-0 shadow-sm py-2.5 px-3 mb-3 d-flex align-items-center justify-content-between gap-2 flex-wrap" style="background-color: #EAF5F0; color: #164D3A; border-left: 4px solid #1E6B52 !important; font-size: 0.9rem;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-check-fill text-success fs-5"></i>
                            <div>
                                Saat ini masuk sebagai: <strong>{{ Auth::user()->name }}</strong> <span class="badge bg-success text-white ms-1">{{ Auth::user()->role?->display_name ?? 'Amil' }}</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1.5 mt-1 mt-sm-0">
                            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-baznas text-white px-2.5 py-1" style="font-size: 0.8rem; min-height: 32px;">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                        </div>
                    </div>
                @endauth

                <div class="hint-box">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    @if($isTrustedDevice)
                        <strong>Petunjuk:</strong> Perangkat ini telah diingat. Klik akun tersimpan di bawah untuk langsung masuk tanpa memasukkan kata sandi lagi.
                    @else
                        <strong>Petunjuk:</strong> Pastikan Anda menggunakan akun resmi BAZNAS sesuai jabatan Anda. Aktifkan <strong>Ingat Perangkat Ini</strong> saat login untuk menyimpan akses masuk cepat pada perangkat ini.
                    @endif
                </div>

                @if(session('info'))
                    <div class="alert alert-info border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" style="font-size: 0.92rem;">
                        <i class="bi bi-info-circle-fill text-info fs-5"></i>
                        <div>{{ session('info') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm py-2 px-3 mb-4 d-flex align-items-center gap-2" style="font-size: 0.92rem;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Nama Pengguna (Username) atau Email</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control border-start-0" id="login" name="login" 
                                   value="{{ old('login') }}" required autofocus 
                                   placeholder="Contoh: admin atau nama_pengguna">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi (Password)</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0" id="password" 
                                   name="password" required 
                                   placeholder="Masukkan kata sandi akun Anda">
                            <button class="btn btn-light border border-start-0 text-muted px-3" type="button" id="togglePassword" title="Lihat/Sembunyikan Kata Sandi">
                                <i class="bi bi-eye-fill fs-5" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                               {{ (old('_token') ? old('remember') : $isTrustedDevice) ? 'checked' : '' }}>
                        <label class="form-check-label text-dark fw-medium" for="remember" style="font-size: 0.9rem;">
                            Ingat Saya / Ingat Perangkat Ini
                        </label>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            Menyimpan akses masuk cepat untuk akun ini pada perangkat yang sedang digunakan.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-baznas w-100 shadow-sm mb-3">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span>Masuk ke SIAPZ</span>
                    </button>
                </form>

                @if($isTrustedDevice)
                <!-- Akun Tersimpan pada Perangkat Ini -->
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Pilih Cepat Akun Tersimpan:
                        </span>
                        <form action="{{ route('login.forget-device') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.76rem; min-height: 26px;" title="Hapus status perangkat tepercaya">
                                <i class="bi bi-x-circle me-1"></i>Lupakan Perangkat Ini
                            </button>
                        </form>
                    </div>
                    <div class="d-flex flex-wrap gap-2" style="max-height: 160px; overflow-y: auto;">
                        @foreach($savedAccounts as $savedUser)
                            <div class="d-inline-flex align-items-center gap-1">
                                <form action="{{ route('login.quick') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $savedUser->id }}">
                                    <button type="submit" class="role-button" title="Masuk langsung sebagai {{ $savedUser->name }}">
                                        <i class="bi bi-person-check-fill text-success"></i>
                                        <span>{{ $savedUser->name }}</span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.72rem;">{{ $savedUser->role?->display_name ?? $savedUser->username }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('login.forget-device') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $savedUser->id }}">
                                    <button type="submit" class="btn btn-sm btn-light border text-muted px-2 py-1" style="min-height: 30px; font-size: 0.75rem;" title="Hapus {{ $savedUser->name }} dari perangkat ini">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleBtn?.addEventListener('click', function() {
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.remove('bi-eye-fill');
                eyeIcon.classList.add('bi-eye-slash-fill');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash-fill');
                eyeIcon.classList.add('bi-eye-fill');
            }
        });
    </script>
</body>
</html>


