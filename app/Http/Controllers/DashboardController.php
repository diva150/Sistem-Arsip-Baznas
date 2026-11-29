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
        abort_unless($user && $user->is_active, 403, 'Akun Anda tidak aktif.');
        $home = $user->homeRoute();
        if ($home !== 'dashboard') {
            return redirect()->route($home);
        }
        $role = $user->role?->name ?? 'user';

        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan') ? (int) $request->get('bulan') : null;

        // Metrik Bidang 1
        $qPenerimaan = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun);
        if ($bulan) {
            $qPenerimaan->whereMonth('tanggal_penerimaan', $bulan);
        }
        $penerimaanTotals = (clone $qPenerimaan)->toBase()
            ->selectRaw('COALESCE(SUM(jumlah_zakat), 0) as zakat, COALESCE(SUM(jumlah_infak), 0) as infak, COALESCE(SUM(jumlah_infak_terikat), 0) as terikat, COALESCE(SUM(total_penerimaan), 0) as total')
            ->first();
        $totalZakatMaal = (float) ($penerimaanTotals->zakat ?? 0);
        $totalInfak = (float) ($penerimaanTotals->infak ?? 0);
        $totalInfakTerikat = (float) ($penerimaanTotals->terikat ?? 0);
        $totalPengumpulan = (float) ($penerimaanTotals->total ?? 0);

        $qFitrah = PenerimaanZakatFitrah::whereYear('tanggal', $tahun);
        if ($bulan) {
            $qFitrah->whereMonth('tanggal', $bulan);
        }
        $fitrahTotals = (clone $qFitrah)->toBase()
            ->selectRaw('COALESCE(SUM(nominal_uang), 0) as uang, COALESCE(SUM(jumlah_beras_kg), 0) as beras, COALESCE(SUM(jumlah_jiwa), 0) as jiwa')
            ->first();
        $totalZakatFitrahUang = (float) ($fitrahTotals->uang ?? 0);
        $totalZakatFitrahBeras = (float) ($fitrahTotals->beras ?? 0);
        $totalJiwaFitrah = (int) ($fitrahTotals->jiwa ?? 0);
        $totalMuzaki = Muzaki::count();
        $recentPenerimaan = PenerimaanPengumpulan::latest('tanggal_penerimaan')->take(5)->get();

        // Metrik Bidang 2 (Selaras dengan Laporan Bidang 3: selesai + RLHB)
        $qDistribusi = ArsipPendistribusian::forBidang3($tahun, $bulan);
        $qDayaguna = ArsipPendayagunaan::where('status_proposal', 'selesai')->whereYear('tanggal_penyerahan', $tahun);
        if ($bulan) {
            $qDayaguna->whereMonth('tanggal_penyerahan', $bulan);
        }
        $distTotals = (clone $qDistribusi)->toBase()
            ->selectRaw('COALESCE(SUM(total_anggaran), 0) as anggaran, COALESCE(SUM(jumlah_kk_jiwa), 0) as mustahik')
            ->first();
        $dayaTotals = (clone $qDayaguna)->toBase()
            ->selectRaw('COALESCE(SUM(nominal_bantuan), 0) as anggaran, COALESCE(SUM(jumlah_penerima), 0) as mustahik')
            ->first();
        $totalAnggaranDistribusi = (float) ($distTotals->anggaran ?? 0);
        $totalAnggaranDayaguna = (float) ($dayaTotals->anggaran ?? 0);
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

        $totalMustahikDistribusi = (int) ($distTotals->mustahik ?? 0);
        $totalMustahikDayaguna = (int) ($dayaTotals->mustahik ?? 0);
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
        $amilTotals = TransaksiAmil::sumDebitKredit($qAmil);
        $totalDebitAmil = $amilTotals['debit'];
        $totalKreditAmil = $amilTotals['kredit'];

        // Saldo kas amil kumulatif aktif (selaras dengan AmilController)
        $activeAkuns = MasterAkunAmil::where('is_active', true)->get(['id', 'saldo_awal']);
        $activeAkunIds = $activeAkuns->pluck('id');
        $allAmilTotals = $activeAkunIds->isNotEmpty()
            ? TransaksiAmil::sumDebitKredit(TransaksiAmil::whereIn('master_akun_amil_id', $activeAkunIds))
            : ['debit' => 0.0, 'kredit' => 0.0];
        $saldoKasAmil = (float) $activeAkuns->sum('saldo_awal') + $allAmilTotals['debit'] - $allAmilTotals['kredit'];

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
