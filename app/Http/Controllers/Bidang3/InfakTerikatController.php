<?php

namespace App\Http\Controllers\Bidang3;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PenerimaanPengumpulan;
use App\Models\ArsipPendistribusian;
use App\Models\ArsipDataMaster;
use App\Models\ActivityLog;

class InfakTerikatController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');

        // 1. Penerimaan Infak Terikat dari Bidang 1
        $queryMasuk = PenerimaanPengumpulan::whereYear('tanggal_penerimaan', $tahun)
            ->where('jumlah_infak_terikat', '>', 0);

        if ($bulan) {
            $queryMasuk->whereMonth('tanggal_penerimaan', $bulan);
        }

        $peruntukanOptions = (clone $queryMasuk)->pluck('keterangan_infak_terikat')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($request->filled('peruntukan')) {
            $queryMasuk->where('keterangan_infak_terikat', $request->peruntukan);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $queryMasuk->where(function($q) use ($s) {
                $q->where('nomor_bukti', 'like', "%{$s}%")
                  ->orWhere('keterangan_infak_terikat', 'like', "%{$s}%")
                  ->orWhere('keterangan', 'like', "%{$s}%");
            });
        }

        $mutasiMasuk = $queryMasuk->latest('tanggal_penerimaan')->paginate(15, ['*'], 'page_masuk')->withQueryString();
        $totalMasuk = (float) (clone $queryMasuk)->sum('jumlah_infak_terikat');

        // 2. Penyaluran Dana Terikat dari Bidang 2
        $queryKeluar = ArsipPendistribusian::where('status_proposal', 'selesai')->whereYear('tanggal_penyaluran', $tahun)
            ->where(function($q) {
                $q->where('sumber_dana', 'like', '%terikat%')
                  ->orWhere('keterangan', 'like', '%terikat%');
            });

        if ($bulan) {
            $queryKeluar->whereMonth('tanggal_penyaluran', $bulan);
        }

        if ($request->filled('search_keluar')) {
            $sk = $request->search_keluar;
            $queryKeluar->where(function($q) use ($sk) {
                $q->where('nomor_arsip', 'like', "%{$sk}%")
                  ->orWhere('nama_kegiatan', 'like', "%{$sk}%")
                  ->orWhere('nama_penerima_kelompok', 'like', "%{$sk}%");
            });
        }

        $mutasiKeluar = $queryKeluar->latest('tanggal_penyaluran')->paginate(15, ['*'], 'page_keluar')->withQueryString();
        $totalKeluar = (float) (clone $queryKeluar)->sum('total_anggaran');

        $saldoTerikat = $totalMasuk - $totalKeluar;
        $flexiTables = ArsipDataMaster::where('scope', 'bidang3_infak_terikat')->latest()->get();

        ActivityLog::record('view', 'bidang_3', null, "Melihat buku pembantu infak terikat Tahun {$tahun}");

        return view('bidang3.infak-terikat.index', compact(
            'tahun',
            'bulan',
            'peruntukanOptions',
            'mutasiMasuk',
            'totalMasuk',
            'mutasiKeluar',
            'totalKeluar',
            'saldoTerikat',
            'flexiTables'
        ));
    }
}
