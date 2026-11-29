<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\PenerimaanPengumpulan;
use App\Models\PenerimaanOpd;
use App\Models\PenerimaanZakatFitrah;
use App\Models\Muzaki;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipPendayagunaan;
use App\Models\TransaksiAmil;
use App\Models\MasterAkunAmil;
use App\Models\RkatTarget;
use App\Models\ArsipSuratMasuk;
use App\Models\ArsipSuratKeluar;
use App\Models\ArsipDisposisi;
use App\Models\ArsipDokumenAdministrasi;
use App\Models\ActivityLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        if (!$user || !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Akun Anda tidak aktif. Silakan hubungi Administrator.',
            ]);
        }
        $role = $user->role?->name ?? 'user';

        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan') ? (int) $request->get('bulan') : null;

        // Metrik Bidang 1
        $qPenerimaan = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        if ($bulan) {
            $qPenerimaan->whereMonth('tanggal_penerimaan', $bulan);
        }
        $totalZakatMaal = (float) (clone $qPenerimaan)->sum('jumlah_zakat');
        $totalInfak = (float) (clone $qPenerimaan)->sum('jumlah_infak');
        $totalInfakTerikat = (float) (clone $qPenerimaan)->sum('jumlah_infak_terikat');
        $totalPengumpulan = (float) (clone $qPenerimaan)->sum('total_penerimaan');

        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qFitrah->whereMonth('tanggal', $bulan);
        }
        $totalZakatFitrahUang = (float) (clone $qFitrah)->sum('nominal_uang');
        $totalZakatFitrahBeras = (float) (clone $qFitrah)->sum('jumlah_beras_kg');
        $totalJiwaFitrah = (int) (clone $qFitrah)->sum('jumlah_jiwa');
        $totalMuzaki = Muzaki::count();
        $recentPenerimaan = PenerimaanPengumpulan::latest('tanggal_penerimaan')->take(5)->get();

        // Metrik Bidang 2 (Selaras dengan Laporan Bidang 3: selesai + RLHB)
        $qDistribusi = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDayaguna = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDayaguna->whereMonth('tanggal_penyerahan', $bulan);
        }
        $totalAnggaranDistribusi = (float) (clone $qDistribusi)->sum('total_anggaran');
        $totalAnggaranDayaguna = (float) (clone $qDayaguna)->sum('nominal_bantuan');
        $totalPenyaluranB2 = $totalAnggaranDistribusi + $totalAnggaranDayaguna;

        $proposalDistribusi = ArsipPendistribusian::whereYear('tanggal_kegiatan', $tahun);
        $proposalDayaguna = ArsipPendayagunaan::whereYear('tanggal_kegiatan', $tahun);
        if ($bulan) {
            $proposalDistribusi->whereMonth('tanggal_kegiatan', $bulan);
            $proposalDayaguna->whereMonth('tanggal_kegiatan', $bulan);
        }
        $countsDistribusi = $proposalDistribusi->selectRaw('status_proposal, COUNT(*) as jumlah')->groupBy('status_proposal')->pluck('jumlah', 'status_proposal');
        $countsDayaguna = $proposalDayaguna->selectRaw('status_proposal, COUNT(*) as jumlah')->groupBy('status_proposal')->pluck('jumlah', 'status_proposal');
        $proposalMasukDistribusi = ArsipPendistribusian::where('status_proposal', 'masuk')->whereYear('tanggal_kegiatan', $tahun)->when($bulan, fn ($q) => $q->whereMonth('tanggal_kegiatan', $bulan))->latest('tanggal_kegiatan')->take(5)->get();
        $proposalMasukDayaguna = ArsipPendayagunaan::where('status_proposal', 'masuk')->whereYear('tanggal_kegiatan', $tahun)->when($bulan, fn ($q) => $q->whereMonth('tanggal_kegiatan', $bulan))->latest('tanggal_kegiatan')->take(5)->get();

        $totalMustahikDistribusi = (int) (clone $qDistribusi)->sum('jumlah_kk_jiwa');
        $totalMustahikDayaguna = (int) (clone $qDayaguna)->sum('jumlah_penerima');
        $totalMustahikB2 = $totalMustahikDistribusi + $totalMustahikDayaguna;

        $recentDistribusi = ArsipPendistribusian::where('status_proposal', 'selesai')->latest('tanggal_penyaluran')->take(5)->get();
        $recentDayaguna = ArsipPendayagunaan::where('status_proposal', 'selesai')->latest('tanggal_penyerahan')->take(5)->get();

        // Metrik Bidang 3 (Keuangan & RKAT)
        $rkat = RkatTarget::where('tahun', $tahun)->first();
        $targetZis = $rkat ? ($rkat->target_zakat_maal + $rkat->target_infak_sedekah + $rkat->target_infak_terikat) : 0;
        $targetPenyaluran = $rkat ? ($rkat->target_kemanusiaan + $rkat->target_pendidikan + $rkat->target_kesehatan + $rkat->target_ekonomi + $rkat->target_dakwah) : 0;

        $qAmil = TransaksiAmil::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qAmil->whereMonth('tanggal', $bulan);
        }
        $totalDebitAmil = (float) (clone $qAmil)->where('jenis_transaksi', 'debit')->sum('nominal');
        $totalKreditAmil = (float) (clone $qAmil)->where('jenis_transaksi', 'kredit')->sum('nominal');

        // Saldo kas amil kumulatif aktif (selaras dengan AmilController)
        $activeAkunIds = MasterAkunAmil::where('is_active', true)->pluck('id');
        $allDebitAmil = (float) TransaksiAmil::whereIn('master_akun_amil_id', $activeAkunIds)->where('jenis_transaksi', 'debit')->sum('nominal');
        $allKreditAmil = (float) TransaksiAmil::whereIn('master_akun_amil_id', $activeAkunIds)->where('jenis_transaksi', 'kredit')->sum('nominal');
        $saldoKasAmil = (float) MasterAkunAmil::where('is_active', true)->sum('saldo_awal') + $allDebitAmil - $allKreditAmil;

        // Metrik Bidang 4 (Administrasi & Surat)
        $totalSuratMasuk = ArsipSuratMasuk::whereYear('tanggal_surat', $tahun)->count();
        $totalSuratKeluar = ArsipSuratKeluar::whereYear('tanggal_surat', $tahun)->count();
        $totalDisposisi = ArsipDisposisi::whereYear('tanggal_disposisi', $tahun)->count();
        $totalDokumen = ArsipDokumenAdministrasi::where('tahun', $tahun)->count();

        // Metrik Admin
        $totalUsers = User::count();
        $recentLogs = ActivityLog::with('user.role')->latest('created_at')->take(8)->get();
        $beranda = DB::table('pengaturan_beranda')->pluck('value', 'key');

        return view('dashboard', compact(
            'user',
            'role',
            'tahun',
            'bulan',
            'totalZakatMaal',
            'totalInfak',
            'totalInfakTerikat',
            'totalPengumpulan',
            'totalZakatFitrahUang',
            'totalZakatFitrahBeras',
            'totalJiwaFitrah',
            'totalMuzaki',
            'recentPenerimaan',
            'totalPenyaluranB2',
            'totalMustahikB2',
            'totalAnggaranDistribusi',
            'totalAnggaranDayaguna',
            'countsDistribusi',
            'countsDayaguna',
            'proposalMasukDistribusi',
            'proposalMasukDayaguna',
            'recentDistribusi',
            'recentDayaguna',
            'rkat',
            'targetZis',
            'targetPenyaluran',
            'totalDebitAmil',
            'totalKreditAmil',
            'saldoKasAmil',
            'totalSuratMasuk',
            'totalSuratKeluar',
            'totalDisposisi',
            'totalDokumen',
            'totalUsers',
            'recentLogs',
            'beranda'
        ));
    }
}
