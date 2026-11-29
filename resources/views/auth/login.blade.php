<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Masuk ke SIAPZ — Sistem Informasi Arsip Penerima dan Penyaluran Zakat BAZNAS Kota Gorontalo.">
    <meta name="theme-color" content="#164D3A">
    <title>Masuk — SIAPZ BAZNAS Kota Gorontalo</title>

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

            --gold-500:  #C49232;

            --danger-700: #B91C1C;
            --danger-50:  #FEF2F2;
            --danger-rule: #F5C2C2;

            --info-700: #1E40AF;
            --info-50:  #EFF6FF;
            --info-rule: #BFDBFE;

            --paper:     #F7F6F2;
            --surface:   #FFFFFF;
            --ink-900:   #151A17;
            --ink-700:   #2F3733;
            --ink-500:   #58615C;
            --rule:      #DFDDD5;
            --rule-soft: #ECEAE3;
            --input-border: #C9C6BC;

            --font-serif: 'Source Serif 4', Georgia, 'Times New Roman', serif;
            --font-sans:  'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            font-family: var(--font-sans);
            font-size: 16px;
            line-height: 1.6;
            color: var(--ink-700);
            background-color: var(--paper);
            border-top: 4px solid var(--green-800);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a {
            color: inherit;
        }

        button, input {
            font-family: inherit;
        }

        :focus-visible {
            outline: 3px solid var(--gold-500);
            outline-offset: 2px;
        }

        /* Quiet Top Bar */
        .topbar {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .back-link {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--green-800);
            text-decoration: none;
            padding: 6px 0;
        }

        .back-link:hover {
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .topbar-org {
            font-size: 0.84rem;
            color: var(--ink-500);
            font-weight: 500;
        }

        /* Centered Auth Container */
        .page-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 20px 48px;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--rule);
            border-radius: 8px;
            padding: 36px 36px 32px;
            box-shadow: 0 2px 10px rgba(21, 26, 23, 0.05);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 22px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--rule-soft);
        }

        .login-brand img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .login-heading {
            margin: 0;
            font-family: var(--font-serif);
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.2;
        }

        .login-org {
            margin: 3px 0 0;
            font-size: 0.84rem;
            color: var(--ink-500);
        }

        /* Notices */
        .notice {
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }

        .notice-error {
            background: var(--danger-50);
            border-color: var(--danger-rule);
            color: var(--danger-700);
        }

        .notice-info {
            background: var(--info-50);
            border-color: var(--info-rule);
            color: var(--info-700);
        }

        .notice-session {
            background: var(--green-50);
            border-color: #C4DCD0;
            color: var(--green-900);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .session-link {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--green-800);
            text-decoration: underline;
            text-underline-offset: 3px;
            white-space: nowrap;
        }

        /* Form */
        .field {
            margin-bottom: 18px;
        }

        .field-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
        }

        .field-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--ink-900);
        }

        .toggle-btn {
            border: 0;
            background: transparent;
            padding: 4px 2px;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--green-800);
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .toggle-btn:hover {
            color: var(--green-900);
        }

        .input {
            width: 100%;
            min-height: 48px;
            padding: 11px 14px;
            border: 1.5px solid var(--input-border);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink-900);
            font-size: 1rem;
            line-height: 1.4;
        }

        .input::placeholder {
            color: #848C87;
        }

        .input:focus {
            outline: none;
            border-color: var(--green-800);
            box-shadow: 0 0 0 3px rgba(22, 77, 58, 0.14);
        }

        .remember {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0 24px;
        }

        .remember input {
            width: 19px;
            height: 19px;
            margin: 3px 0 0;
            accent-color: var(--green-800);
            flex-shrink: 0;
            cursor: pointer;
        }

        .remember label {
            display: block;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink-900);
            cursor: pointer;
        }

        .remember-note {
            display: block;
            font-size: 0.82rem;
            color: var(--ink-500);
            margin-top: 2px;
        }

        .btn-submit {
            width: 100%;
            min-height: 50px;
            padding: 0 20px;
            border: 1.5px solid var(--green-800);
            border-radius: 6px;
            background: var(--green-800);
            color: #FFFFFF;
            font-size: 0.98rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-submit:hover {
            background: var(--green-900);
            border-color: var(--green-900);
        }

        .btn-submit:disabled {
            opacity: 0.75;
            cursor: wait;
        }

        /* Trusted Device Accounts */
        .saved-wrap {
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid var(--rule-soft);
        }

        .saved-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .saved-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--ink-900);
        }

        .link-btn {
            border: 0;
            background: transparent;
            padding: 4px 0;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink-500);
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }

        .link-btn:hover {
            color: var(--danger-700);
        }

        .saved-list {
            display: grid;
            gap: 8px;
        }

        .saved-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
            align-items: stretch;
        }

        .saved-btn {
            width: 100%;
            min-height: 48px;
            padding: 8px 12px;
            border: 1px solid var(--rule);
            border-radius: 6px;
            background: var(--paper);
            text-align: left;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .saved-btn:hover {
            border-color: var(--green-800);
            background: var(--green-50);
        }

        .saved-name {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--ink-900);
        }

        .saved-role {
            display: block;
            font-size: 0.8rem;
            color: var(--ink-500);
        }

        .saved-remove {
            min-height: 48px;
            padding: 0 12px;
            border: 1px solid var(--rule);
            border-radius: 6px;
            background: var(--surface);
            color: var(--ink-500);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
        }

        .saved-remove:hover {
            border-color: var(--danger-rule);
            color: var(--danger-700);
            background: var(--danger-50);
        }

        /* Below-card Colophon */
        .page-note {
            width: 100%;
            max-width: 440px;
            margin-top: 18px;
            text-align: center;
            font-size: 0.84rem;
            color: var(--ink-500);
            line-height: 1.6;
        }

        .page-copy {
            margin-top: 8px;
            font-size: 0.8rem;
            color: #747C77;
        }

        @media (max-width: 520px) {
            .topbar {
                padding: 16px 18px;
            }
            .topbar-org {
                display: none;
            }
            .login-box {
                padding: 26px 20px 24px;
            }
            .page-main {
                justify-content: flex-start;
                padding-top: 8px;
            }
        }
    </style>
</head>
<body>
    @php
        $activeWorkspaceUrl = null;
        if (Auth::check() && Auth::user()->is_active) {
            try {
                $activeWorkspaceUrl = route(Auth::user()->homeRoute());
            } catch (\Throwable $e) {
                $activeWorkspaceUrl = null;
            }
        }
    @endphp

    <header class="topbar">
        <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>
        <span class="topbar-org">BAZNAS Kota Gorontalo</span>
    </header>

    <main class="page-main">
        <div class="login-box">
            <div class="login-brand">
                <img src="{{ asset('images/logo-baznas-gorontalo.png') }}"
                     alt="Logo BAZNAS Kota Gorontalo"
                     width="52"
                     height="52"
                     onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/b/b3/Logo_BAZNAS_RI.svg'">
                <div>
                    <h1 class="login-heading">Masuk ke SIAPZ</h1>
                    <p class="login-org">Badan Amil Zakat Nasional Kota Gorontalo</p>
                </div>
            </div>

            @auth
                <div class="notice notice-session">
                    <span>Masuk sebagai <strong>{{ Auth::user()->name }}</strong></span>
                    @if($activeWorkspaceUrl)
                        <a href="{{ $activeWorkspaceUrl }}" class="session-link">Buka Ruang Kerja &rarr;</a>
                    @endif
                </div>
            @endauth

            @if(session('info'))
                <div class="notice notice-info" role="status">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                @csrf

                <div class="field">
                    <label for="login" class="field-label" style="margin-bottom: 6px;">Nama Pengguna atau Email</label>
                    <input type="text"
                           class="input"
                           id="login"
                           name="login"
                           value="{{ old('login') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama_pengguna">
                </div>

                <div class="field">
                    <div class="field-head">
                        <label for="password" class="field-label">Kata Sandi</label>
                        <button type="button"
                                class="toggle-btn"
                                id="togglePassword"
                                aria-pressed="false">Tampilkan</button>
                    </div>
                    <input type="password"
                           class="input"
                           id="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan kata sandi">
                </div>

                <div class="remember">
                    <input type="checkbox"
                           name="remember"
                           id="remember"
                           value="1"
                           {{ (old('_token') ? old('remember') : $isTrustedDevice) ? 'checked' : '' }}>
                    <div>
                        <label for="remember">Ingat perangkat ini</label>
                        <span class="remember-note">
                            @if($isTrustedDevice)
                                Perangkat tepercaya aktif. Anda juga bisa memilih akun tersimpan di bawah.
                            @else
                                Simpan akses masuk cepat pada perangkat pribadi ini.
                            @endif
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">Masuk</button>
            </form>

            @if($isTrustedDevice)
                <section class="saved-wrap" aria-label="Akun tersimpan pada perangkat ini">
                    <div class="saved-top">
                        <span class="saved-title">Akun tersimpan di perangkat ini</span>
                        <form action="{{ route('login.forget-device') }}" method="POST">
                            @csrf
                            <button type="submit" class="link-btn">Lupakan perangkat</button>
                        </form>
                    </div>

                    <div class="saved-list">
                        @foreach($savedAccounts as $savedUser)
                            <div class="saved-item">
                                <form action="{{ route('login.quick') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $savedUser->id }}">
                                    <button type="submit" class="saved-btn">
                                        <span class="saved-name">{{ $savedUser->name }}</span>
                                        <span class="saved-role">{{ $savedUser->role?->display_name ?? $savedUser->username }}</span>
                                    </button>
                                </form>

                                <form action="{{ route('login.forget-device') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $savedUser->id }}">
                                    <button type="submit"
                                            class="saved-remove"
                                            aria-label="Hapus {{ $savedUser->name }} dari perangkat ini">Hapus</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div class="page-note">
            <p>Khusus pimpinan dan pelaksana BAZNAS Kota Gorontalo. Kendala akun atau pemulihan kata sandi ditangani oleh Administrator SIAPZ.</p>
            <p class="page-copy">&copy; {{ date('Y') }} BAZNAS Kota Gorontalo</p>
        </div>
    </main>

    <script>
        (function () {
            var toggleBtn = document.getElementById('togglePassword');
            var passInput = document.getElementById('password');
            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function () {
                    var showing = passInput.type === 'text';
                    passInput.type = showing ? 'password' : 'text';
                    toggleBtn.textContent = showing ? 'Tampilkan' : 'Sembunyikan';
                    toggleBtn.setAttribute('aria-pressed', showing ? 'false' : 'true');
                });
            }

            var form = document.getElementById('loginForm');
            var btn = document.getElementById('submitBtn');
            if (form && btn) {
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.textContent = 'Memproses...';
                });
            }
        })();
    </script>
</body>
</html>
