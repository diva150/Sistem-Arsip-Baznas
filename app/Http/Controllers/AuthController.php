<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        $roles = [
            'admin' => 'Admin Sistem',
            'ketua' => 'Ketua BAZNAS',
            'waka_1' => 'Waka I (Pengumpulan)',
            'pelaksana_pengumpulan' => 'Pelaksana Pengumpulan',
            'pelaksana_pelaporan_perencanaan' => 'Pelaksana Perencanaan & Pelaporan',
            'waka_2' => 'Waka II (Distribusi & Pendayagunaan)',
            'pelaksana_pendistribusian' => 'Pelaksana Pendistribusian',
            'pelaksana_pendayagunaan' => 'Pelaksana Pendayagunaan',
            'waka_3' => 'Waka III (Keuangan & Pelaporan)',
            'pelaksana_keuangan' => 'Pelaksana Keuangan',
            'pelaksana_pelaporan_keuangan' => 'Pelaksana Pelaporan Keuangan',
            'pelaksana_administrasi' => 'Pelaksana Administrasi Bidang 4',
        ];

        return view('auth.login', compact('roles'));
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

        $loginField = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attempt = Auth::attempt([
            $loginField => $loginInput,
            'password' => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'));

        if ($attempt) {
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

            return redirect()->route($user->homeRoute())
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . ($user->role?->display_name ?? 'Amil') . ')');
        }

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
}
