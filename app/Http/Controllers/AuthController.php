<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\ActivityLog;
use App\Models\TrustedDeviceToken;
use App\Models\User;

class AuthController extends Controller
{
    private const TRUSTED_DEVICE_COOKIE = 'siapz_saved_accounts';
    private const TRUSTED_DEVICE_MINUTES = 60 * 24 * 30; // 30 hari

    public function showLogin(Request $request)
    {
        $savedAccounts = $this->resolveSavedAccounts($request);
        $isTrustedDevice = $savedAccounts->isNotEmpty();

        return view('auth.login', compact('savedAccounts', 'isTrustedDevice'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        // Dukung alias username pelaporan_keu agar pengguna dapat masuk baik menggunakan 'pelaporan_keu' maupun 'laporankeuangan'
        if (in_array(strtolower($loginInput), ['pelaporan_keu', 'pelaporankeu', 'pelaporan_keuangan'])) {
            $loginInput = 'laporankeuangan';
        }

        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'login' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.",
            ])->onlyInput('login');
        }

        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $remember = $request->boolean('remember');

        $attempt = Auth::attempt([
            $loginField => $loginInput,
            'password' => $credentials['password'],
            'is_active' => true,
        ], $remember);

        if ($attempt) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();
            $user->update(['last_login_at' => now()]);

            ActivityLog::record(
                'login',
                'auth',
                (string) $user->id,
                "Pengguna {$user->name} ({$user->role?->display_name}) berhasil login ke sistem."
            );

            $request->session()->forget('url.intended');

            $response = redirect()->route($user->homeRoute())
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . ($user->role?->display_name ?? 'Amil') . ')');

            $tokenMap = $this->readSavedAccountTokens($request);
            if ($remember) {
                $cookie = $this->issueTrustedTokenForUser($request, $user, $tokenMap);
                return $response->withCookie($cookie);
            }

            if (isset($tokenMap[(string) $user->id])) {
                $this->revokeTokenValue($tokenMap[(string) $user->id]);
                unset($tokenMap[(string) $user->id]);
                return $response->withCookie($this->syncSavedAccountsCookie($request, $tokenMap));
            }

            return $response;
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'login' => 'Kombinasi Username/Email dan Password tidak cocok atau akun dinonaktifkan.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            ActivityLog::record(
                'logout',
                'auth',
                (string) $user->id,
                "Pengguna {$user->name} logout dari sistem."
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil logout.');
    }

    public function quickLogin(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer',
        ]);

        $userId = (string) $data['user_id'];
        $tokenMap = $this->readSavedAccountTokens($request);
        $rawToken = $tokenMap[$userId] ?? null;

        if (!is_string($rawToken) || $rawToken === '') {
            return redirect()->route('login')->withErrors([
                'login' => 'Akun tidak tersimpan pada perangkat ini. Silakan login menggunakan kata sandi.',
            ]);
        }

        $record = TrustedDeviceToken::with('user.role')
            ->where('user_id', (int) $userId)
            ->where('token_hash', hash('sha256', $rawToken))
            ->where('user_agent_hash', $this->userAgentHash($request))
            ->where('expires_at', '>', now())
            ->first();

        if (!$record || !$record->user || !$record->user->is_active) {
            if ($record) {
                $record->delete();
            }
            unset($tokenMap[$userId]);

            return redirect()->route('login')
                ->withErrors(['login' => 'Sesi perangkat untuk akun ini tidak valid atau sudah kedaluwarsa. Silakan login ulang dengan kata sandi.'])
                ->withCookie($this->syncSavedAccountsCookie($request, $tokenMap));
        }

        $user = $record->user;

        // Rotate token on each quick-login
        $newRawToken = bin2hex(random_bytes(32));
        $record->update([
            'token_hash' => hash('sha256', $newRawToken),
            'last_used_at' => now(),
            'expires_at' => now()->addMinutes(self::TRUSTED_DEVICE_MINUTES),
        ]);
        $tokenMap[$userId] = $newRawToken;

        Auth::login($user, true);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        ActivityLog::record(
            'login',
            'auth',
            (string) $user->id,
            "Pengguna {$user->name} ({$user->role?->display_name}) berhasil login cepat dari perangkat tepercaya."
        );

        $request->session()->forget('url.intended');

        return redirect()->route($user->homeRoute())
            ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . ($user->role?->display_name ?? 'Amil') . ')')
            ->withCookie($this->syncSavedAccountsCookie($request, $tokenMap));
    }

    public function forgetDevice(Request $request)
    {
        $tokenMap = $this->readSavedAccountTokens($request);
        $userId = $request->input('user_id');

        if ($userId !== null && $userId !== '') {
            $key = (string) (int) $userId;
            if (isset($tokenMap[$key])) {
                $this->revokeTokenValue($tokenMap[$key]);
                unset($tokenMap[$key]);
            }

            $message = 'Akun tersimpan telah dihapus dari perangkat ini.';
        } else {
            foreach ($tokenMap as $rawToken) {
                $this->revokeTokenValue($rawToken);
            }
            $tokenMap = [];
            $message = 'Status perangkat ini telah dihapus. Semua akun tersimpan disembunyikan.';
        }

        return redirect()->route('login')
            ->with('info', $message)
            ->withCookie($this->syncSavedAccountsCookie($request, $tokenMap));
    }

    private function userAgentHash(Request $request): string
    {
        return hash('sha256', Str::limit((string) $request->userAgent(), 255, ''));
    }

    private function readSavedAccountTokens(Request $request): array
    {
        $raw = $request->cookie(self::TRUSTED_DEVICE_COOKIE);
        if (!is_string($raw) || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }

        $clean = [];
        foreach ($decoded as $uid => $token) {
            if (ctype_digit((string) $uid) && is_string($token) && strlen($token) === 64 && ctype_xdigit($token)) {
                $clean[(string) (int) $uid] = $token;
            }
        }

        return $clean;
    }

    private function resolveSavedAccounts(Request $request)
    {
        $tokenMap = $this->readSavedAccountTokens($request);
        if (empty($tokenMap)) {
            return collect();
        }

        $hashes = array_map(fn (string $t) => hash('sha256', $t), array_values($tokenMap));

        return TrustedDeviceToken::with('user.role')
            ->where('user_agent_hash', $this->userAgentHash($request))
            ->where('expires_at', '>', now())
            ->whereIn('token_hash', $hashes)
            ->orderByDesc('last_used_at')
            ->get()
            ->pluck('user')
            ->filter(fn ($u) => $u && $u->is_active)
            ->unique('id')
            ->values();
    }

    private function issueTrustedTokenForUser(Request $request, User $user, array $tokenMap)
    {
        $key = (string) $user->id;
        if (isset($tokenMap[$key])) {
            $this->revokeTokenValue($tokenMap[$key]);
        }

        $rawToken = bin2hex(random_bytes(32));
        TrustedDeviceToken::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $rawToken),
            'user_agent_hash' => $this->userAgentHash($request),
            'last_used_at' => now(),
            'expires_at' => now()->addMinutes(self::TRUSTED_DEVICE_MINUTES),
        ]);

        $tokenMap[$key] = $rawToken;

        return $this->syncSavedAccountsCookie($request, $tokenMap);
    }

    private function revokeTokenValue(string $rawToken): void
    {
        TrustedDeviceToken::where('token_hash', hash('sha256', $rawToken))->delete();
    }

    private function syncSavedAccountsCookie(Request $request, array $tokenMap)
    {
        $secure = app()->environment('production') || (bool) config('session.secure') || $request->isSecure();

        if (empty($tokenMap)) {
            return cookie(
                self::TRUSTED_DEVICE_COOKIE,
                '',
                -2628000,
                '/',
                null,
                $secure,
                true,
                false,
                config('session.same_site', 'lax')
            );
        }

        return cookie(
            self::TRUSTED_DEVICE_COOKIE,
            json_encode($tokenMap),
            self::TRUSTED_DEVICE_MINUTES,
            '/',
            null,
            $secure,
            true,
            false,
            config('session.same_site', 'lax')
        );
    }
}
