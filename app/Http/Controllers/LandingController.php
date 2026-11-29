<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LandingController extends Controller
{
    public function __invoke()
    {
        $beranda = collect();

        try {
            if (Schema::hasTable('pengaturan_beranda')) {
                $beranda = DB::table('pengaturan_beranda')->pluck('value', 'key');
            }
        } catch (\Throwable $e) {
            // Fallback ke narasi bawaan jika tabel pengaturan belum tersedia.
        }

        $activeUser = Auth::user();
        $workspaceUrl = null;

        if ($activeUser && $activeUser->is_active) {
            try {
                $workspaceUrl = route($activeUser->homeRoute());
            } catch (\Throwable $e) {
                $workspaceUrl = null;
            }
        }

        $defaultDescription = 'Portal resmi pengarsipan digital Badan Amil Zakat Nasional (BAZNAS) Kota Gorontalo untuk mendokumentasikan penerimaan zakat & infak, penyaluran mustahik, pelaporan keuangan PSAK 109, serta administrasi persuratan secara terpadu dan akuntabel.';

        $rawDescription = trim((string) ($beranda['deskripsi'] ?? ''));
        $heroDescription = $rawDescription !== ''
            ? str_replace(
                ['SIMBAZ (Sistem Informasi Manajemen Arsip BAZNAS Kota Gorontalo)', 'SIMBAZ'],
                ['SIAPZ (Sistem Informasi Arsip Penerima dan Penyaluran Zakat) BAZNAS Kota Gorontalo', 'SIAPZ'],
                $rawDescription
            )
            : $defaultDescription;

        $greeting = trim((string) ($beranda['judul'] ?? ''));

        return view('landing', [
            'greeting' => $greeting,
            'heroDescription' => $heroDescription,
            'activeUser' => $activeUser,
            'workspaceUrl' => $workspaceUrl,
        ]);
    }
}
